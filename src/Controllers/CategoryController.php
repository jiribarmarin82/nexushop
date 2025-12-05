<?php
//src/controllers/CategoryController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class CategoryController {
    private $pdo;
    private $view;

    public function __construct(PDO $pdo, Blade $view) {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    // LISTAR Y CREAR (Todo en una vista para hacerlo rápido)
    public function index(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        
        // Listar existentes
        $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE negocio_id = ? ORDER BY nombre ASC");
        $stmt->execute([$negocio['id']]);
        $categorias = $stmt->fetchAll();

        $html = $this->view->make('admin.categories.index', [
            'negocio' => $negocio,
            'categorias' => $categorias
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // GUARDAR NUEVA
    public function store(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $data = (array)$request->getParsedBody();
        
        $nombre = trim($data['nombre']);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nombre)));

        try {
            $stmt = $this->pdo->prepare("INSERT INTO categorias (negocio_id, nombre, slug) VALUES (?, ?, ?)");
            $stmt->execute([$negocio['id'], $nombre, $slug]);
        } catch (\PDOException $e) {
            // Ignoramos error de duplicado por simplicidad
        }

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/categorias")->withStatus(302);
    }
}