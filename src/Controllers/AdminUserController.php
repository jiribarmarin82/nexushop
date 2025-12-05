<?php
//src/controllers/AdminUserController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class AdminUserController {
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. LISTAR USUARIOS (Con Buscador)
    public function index(Request $request, Response $response) {
        // Forzamos vista global
        $this->view->share('negocio', null);

        $queryParams = $request->getQueryParams();
        $busqueda = $queryParams['q'] ?? '';

        $sql = "SELECT * FROM usuarios";
        $params = [];

        if ($busqueda) {
            $sql .= " WHERE nombre LIKE ? OR email LIKE ?";
            $params[] = "%$busqueda%";
            $params[] = "%$busqueda%";
        }

        $sql .= " ORDER BY created_at DESC LIMIT 50"; // Límite por rendimiento

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $usuarios = $stmt->fetchAll();

        $html = $this->view->make('admin.users.index', [
            'usuarios' => $usuarios,
            'busqueda' => $busqueda
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // 2. FORMULARIO EDITAR
    public function edit(Request $request, Response $response, $args) {
        $this->view->share('negocio', null);
        $userId = $args['id'];

        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$userId]);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            $this->flash->addMessage('error', 'Usuario no encontrado');
            return $response->withHeader('Location', '/admin/usuarios')->withStatus(302);
        }

        $html = $this->view->make('admin.users.edit', ['usuario' => $usuario])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 3. GUARDAR CAMBIOS
    public function update(Request $request, Response $response, $args) {
        $userId = $args['id'];
        $data = (array)$request->getParsedBody();
        
        $nombre = trim($data['nombre']);
        $email = trim($data['email']);
        $password = $data['password']; // Opcional

        // Validar que el email no esté usado por otro usuario
        $stmtCheck = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmtCheck->execute([$email, $userId]);
        if ($stmtCheck->fetch()) {
            $this->flash->addMessage('error', 'Ese correo ya está registrado por otro usuario.');
            return $response->withHeader('Location', "/admin/usuarios/$userId/editar")->withStatus(302);
        }

        // Construir Query Dinámica (solo actualiza password si se escribió uno nuevo)
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET nombre = ?, email = ?, password = ? WHERE id = ?";
            $params = [$nombre, $email, $hash, $userId];
            $mensaje = "Usuario y contraseña actualizados.";
        } else {
            $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";
            $params = [$nombre, $email, $userId];
            $mensaje = "Datos de usuario actualizados.";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $this->flash->addMessage('success', $mensaje);
        return $response->withHeader('Location', '/admin/usuarios')->withStatus(302);
    }
}