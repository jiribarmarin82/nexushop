<?php
//src/controllers/AuthController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages; // <--- Importamos Flash
use PDO;

class AuthController
{
    private $pdo;
    private $view;
    private $flash; // <--- Propiedad nueva

    public function __construct(PDO $pdo, Blade $view, Messages $flash)
    {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. MOSTRAR FORMULARIOS
    public function showLogin(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // Capturar parámetros de la URL (ej: ?redirect=checkout)
        $queryParams = $request->getQueryParams();
        $redirect = $queryParams['redirect'] ?? null;

        // Pasamos la variable $redirect a la vista
        $html = $this->view->make('auth.login', [
            'negocio' => $negocio,
            'redirect' => $redirect
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    public function showRegister(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $html = $this->view->make('auth.register', ['negocio' => $negocio])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 2. PROCESAR REGISTRO
    public function registroEnNegocio(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();

        $nombre = $data['nombre'];
        $email = $data['email'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        // 1. Generar Código de Afiliado Único (Ej: JUAN-582)
        // Tomamos las 4 primeras letras del nombre + número random
        $codigoAfiliado = strtoupper(substr(str_replace(' ', '', $nombre), 0, 4)) . '-' . rand(100, 999);

        // Validar si existe
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $userId = $user['id'];
            // Si el usuario ya existía pero no tenía código (de una versión vieja), se lo actualizamos luego
        } else {
            // 2. INSERTAR CON CÓDIGO AFILIADO
            $stmt = $this->pdo->prepare("INSERT INTO usuarios (nombre, email, password, codigo_afiliado) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $email, $password, $codigoAfiliado]);
            $userId = $this->pdo->lastInsertId();
        }

        $stmt = $this->pdo->prepare("INSERT IGNORE INTO negocio_usuario (negocio_id, usuario_id, tipo) VALUES (?, ?, 'cliente')");
        $stmt->execute([$negocio['id'], $userId]);

        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $nombre;
        $_SESSION['user_email'] = $email;

        // 3. GUARDAR CÓDIGO EN SESIÓN
        // Si era usuario nuevo, usamos el generado. Si era viejo, deberíamos consultarlo, 
        // pero por simplicidad en registro, asumimos el nuevo o null.
        $_SESSION['codigo_afiliado'] = $codigoAfiliado;

        $this->flash->addMessage('success', "¡Bienvenido, $nombre! Tu cuenta ha sido creada.");

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}")->withStatus(302);
    }

    // 3. PROCESAR LOGIN
    public function loginNegocio(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();
        $email = $data['email'];
        $password = $data['password'];
        $redirectDest = $data['redirect'] ?? null;

        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {

            // --- LÓGICA DE AUTO-GENERACIÓN DE CÓDIGO ---
            // Si el usuario es antiguo y no tiene código (es NULL), se lo creamos ahora mismo.
            if (empty($user['codigo_afiliado'])) {
                $nuevoCodigo = strtoupper(substr(str_replace(' ', '', $user['nombre']), 0, 4)) . '-' . rand(100, 999);

                // Guardar en DB para siempre
                $stmtUpd = $this->pdo->prepare("UPDATE usuarios SET codigo_afiliado = ? WHERE id = ?");
                $stmtUpd->execute([$nuevoCodigo, $user['id']]);

                // Asignar a la variable local para usarla ya
                $user['codigo_afiliado'] = $nuevoCodigo;
            }
            // ------------------------------------------

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['es_admin_global'] = $user['es_admin_global'];

            // 1. GUARDAR EN SESIÓN (Aquí está la clave)
            $_SESSION['codigo_afiliado'] = $user['codigo_afiliado'];

            $this->flash->addMessage('success', 'Has iniciado sesión correctamente.');

            $urlDestino = "/{$negocio['negocio_slug']}";
            if ($redirectDest === 'checkout')
                $urlDestino .= '/checkout';

            return $response->withHeader('Location', $urlDestino)->withStatus(302);
        } else {
            $this->flash->addMessage('error', 'El correo o la contraseña son incorrectos.');
            $errorUrl = "/{$negocio['negocio_slug']}/login";
            if ($redirectDest)
                $errorUrl .= "?redirect=" . $redirectDest;
            return $response->withHeader('Location', $errorUrl)->withStatus(302);
        }
    }

    // 4. LOGOUT
    // LOGOUT (Mejorado para Super Admin)
    public function logout(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // 1. Detectar si es Super Admin ANTES de borrar la sesión
        $esSuperAdmin = isset($_SESSION['es_admin_global']) && $_SESSION['es_admin_global'] == 1;

        // 2. Destruir sesión
        session_destroy();

        // Reiniciar sesión limpia para poder redirigir sin errores
        session_start();

        // 3. Decidir destino
        if ($esSuperAdmin) {
            // Si era Super Admin, SIEMPRE mandarlo a la raíz global o al login global
            $destino = "/";
            // O si prefieres que vaya directo al login: $destino = "/login";
        } else {
            // Si es usuario normal, mantenerlo en la tienda donde estaba
            $destino = isset($negocio) ? "/{$negocio['negocio_slug']}" : "/";
        }

        return $response->withHeader('Location', $destino)->withStatus(302);
    }

    // --- LOGIN GLOBAL (Super Admin) ---

    // 1. Mostrar Formulario Global
    public function showGlobalLogin(Request $request, Response $response)
    {
        // Renderizamos la misma vista, pero sin pasarle 'negocio'
        $html = $this->view->make('auth.login', [
            'negocio' => null, // Importante: es null
            'redirect' => '/admin' // Por defecto queremos ir al admin
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 2. Procesar Login Global
    public function loginGlobal(Request $request, Response $response)
    {
        $data = (array) $request->getParsedBody();
        $email = $data['email'];
        $password = $data['password'];

        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Verificar si es Super Admin
            if ($user['es_admin_global'] != 1) {
                $this->flash->addMessage('error', 'No tienes permisos de Administrador Global.');
                return $response->withHeader('Location', '/login')->withStatus(302);
            }

            // Login Exitoso
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['es_admin_global'] = $user['es_admin_global'];

            $this->flash->addMessage('success', 'Bienvenido Super Admin.');
            return $response->withHeader('Location', '/admin')->withStatus(302);
        }

        // Error
        $this->flash->addMessage('error', 'Credenciales incorrectas.');
        return $response->withHeader('Location', '/login')->withStatus(302);
    }


    // --- REGISTRO GLOBAL ---

    // 1. Mostrar Formulario
    public function showGlobalRegister(Request $request, Response $response)
    {
        $html = $this->view->make('auth.register', [
            'negocio' => null // Indicamos que es registro global
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 2. Procesar Registro Global
    public function registerGlobal(Request $request, Response $response)
    {
        $data = (array) $request->getParsedBody();

        $nombre = trim($data['nombre']);
        $email = trim($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        // Validar duplicados
        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $this->flash->addMessage('error', 'El correo ya está registrado.');
            return $response->withHeader('Location', '/registrarse')->withStatus(302);
        }

        // Generar Código Afiliado
        $codigoAfiliado = strtoupper(substr(str_replace(' ', '', $nombre), 0, 4)) . '-' . rand(100, 999);

        // Crear Usuario (Sin rol global, es un usuario normal)
        $stmt = $this->pdo->prepare("INSERT INTO usuarios (nombre, email, password, codigo_afiliado) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $password, $codigoAfiliado]);
        $userId = $this->pdo->lastInsertId();

        // Auto-Login
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $nombre;
        $_SESSION['user_email'] = $email;
        $_SESSION['codigo_afiliado'] = $codigoAfiliado;

        $this->flash->addMessage('success', '¡Cuenta creada! Bienvenido a NexusHop.');

        // Redirigir al Mall (o podrías redirigir a "Crear Tienda" si quieres)
        return $response->withHeader('Location', '/')->withStatus(302);
    }
}