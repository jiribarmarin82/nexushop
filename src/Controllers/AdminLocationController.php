<?php

//src/controllers/AdminLocationController.php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class AdminLocationController {
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. LISTAR UBICACIONES
    public function index(Request $request, Response $response) {
        // Vista global (sin contexto de tienda)
        $this->view->share('negocio', null);

        // Obtener provincias ordenadas alfabéticamente
        $stmt = $this->pdo->query("SELECT * FROM provincias ORDER BY nombre ASC");
        $provincias = $stmt->fetchAll();

        $html = $this->view->make('admin.locations.index', ['provincias' => $provincias])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 2. GUARDAR NUEVA
    public function store(Request $request, Response $response) {
        $data = (array)$request->getParsedBody();
        $nombre = trim($data['nombre']);

        if (empty($nombre)) {
            $this->flash->addMessage('error', 'El nombre no puede estar vacío.');
            return $response->withHeader('Location', '/admin/ubicaciones')->withStatus(302);
        }

        try {
            $stmt = $this->pdo->prepare("INSERT INTO provincias (nombre) VALUES (?)");
            $stmt->execute([$nombre]);
            $this->flash->addMessage('success', "Provincia '$nombre' agregada correctamente.");
        } catch (\PDOException $e) {
            $this->flash->addMessage('error', 'Error: Quizás esa provincia ya existe.');
        }

        return $response->withHeader('Location', '/admin/ubicaciones')->withStatus(302);
    }

    // 3. ELIMINAR
    public function delete(Request $request, Response $response, $args) {
        $id = $args['id'];

        try {
            $stmt = $this->pdo->prepare("DELETE FROM provincias WHERE id = ?");
            $stmt->execute([$id]);
            $this->flash->addMessage('success', 'Ubicación eliminada.');
        } catch (\PDOException $e) {
            $this->flash->addMessage('error', 'No se puede borrar: Hay sucursales usando esta provincia.');
        }

        return $response->withHeader('Location', '/admin/ubicaciones')->withStatus(302);
    }
}