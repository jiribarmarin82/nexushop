<?php
//src/controllers/TeamController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class TeamController
{
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash)
    {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. LISTAR EQUIPO
    public function index(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // Obtener usuarios asociados a esta tienda
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.nombre, u.email, nu.tipo, nu.created_at as fecha_ingreso
            FROM negocio_usuario nu
            JOIN usuarios u ON nu.usuario_id = u.id
            WHERE nu.negocio_id = ?
            ORDER BY nu.tipo ASC
        ");
        $stmt->execute([$negocio['id']]);
        $miembros = $stmt->fetchAll();

        $html = $this->view->make('admin.team.index', [
            'negocio' => $negocio,
            'miembros' => $miembros
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 2. FORMULARIO AGREGAR
    public function create(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $html = $this->view->make('admin.team.create', ['negocio' => $negocio])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 3. GUARDAR MIEMBRO (Asignar Rol)
    public function store(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();
        $email = trim($data['email']);
        $rol = $data['rol']; // 'vendedor' o 'admin_tienda'

        // A. Buscar si el usuario existe en la plataforma
        $stmtUser = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmtUser->execute([$email]);
        $usuario = $stmtUser->fetch();

        if (!$usuario) {
            $this->flash->addMessage('error', 'El usuario no existe. Pídele que se registre primero en VentaMixta.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo/agregar")->withStatus(302);
        }

        // B. Insertar o Actualizar relación
        // Si ya existe, actualizamos su rol. Si no, lo creamos.
        $sql = "INSERT INTO negocio_usuario (negocio_id, usuario_id, tipo) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE tipo = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$negocio['id'], $usuario['id'], $rol, $rol]);

        $this->flash->addMessage('success', 'Miembro agregado/actualizado correctamente.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo")->withStatus(302);
    }

    // 4. ELIMINAR MIEMBRO (Despedir)
    public function delete(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $usuarioId = $args['id'];

        // Evitar que te borres a ti mismo (seguridad básica)
        if ($usuarioId == $_SESSION['user_id']) {
            $this->flash->addMessage('error', 'No puedes eliminarte a ti mismo.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo")->withStatus(302);
        }

        $stmt = $this->pdo->prepare("DELETE FROM negocio_usuario WHERE negocio_id = ? AND usuario_id = ?");
        $stmt->execute([$negocio['id'], $usuarioId]);

        $this->flash->addMessage('success', 'Miembro eliminado del equipo.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo")->withStatus(302);
    }

    // 5. FORMULARIO DE EDICIÓN
    public function edit(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $usuarioId = $args['id'];

        // Buscar datos del miembro
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.nombre, u.email, nu.tipo 
            FROM negocio_usuario nu
            JOIN usuarios u ON nu.usuario_id = u.id
            WHERE nu.negocio_id = ? AND nu.usuario_id = ?
        ");
        $stmt->execute([$negocio['id'], $usuarioId]);
        $miembro = $stmt->fetch();

        if (!$miembro) {
            $this->flash->addMessage('error', 'Miembro no encontrado.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo")->withStatus(302);
        }

        $html = $this->view->make('admin.team.edit', [
            'negocio' => $negocio,
            'miembro' => $miembro
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 6. ACTUALIZAR ROL
    public function update(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $usuarioId = $args['id'];
        $data = (array) $request->getParsedBody();
        $nuevoRol = $data['rol'];

        // Evitar cambiarse el rol a uno mismo para no bloquearse
        if ($usuarioId == $_SESSION['user_id']) {
            $this->flash->addMessage('error', 'No puedes cambiar tu propio rol.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo")->withStatus(302);
        }

        $stmt = $this->pdo->prepare("UPDATE negocio_usuario SET tipo = ? WHERE negocio_id = ? AND usuario_id = ?");
        $stmt->execute([$nuevoRol, $negocio['id'], $usuarioId]);

        $this->flash->addMessage('success', 'Rol actualizado correctamente.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/equipo")->withStatus(302);
    }
}