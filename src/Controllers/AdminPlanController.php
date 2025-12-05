<?php
//src/controllers/AdminPlanController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class AdminPlanController {
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. LISTAR PLANES
    public function index(Request $request, Response $response) {
        // Forzar vista global
        $this->view->share('negocio', null);

        // Obtener planes y contar cuántas tiendas tienen cada uno
        $sql = "SELECT p.*, COUNT(n.id) as total_tiendas 
                FROM planes p 
                LEFT JOIN negocios n ON n.plan_id = p.id 
                GROUP BY p.id 
                ORDER BY p.precio ASC";
        
        $stmt = $this->pdo->query($sql);
        $planes = $stmt->fetchAll();

        $html = $this->view->make('admin.plans.index', ['planes' => $planes])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 2. FORMULARIO DE EDICIÓN
    public function edit(Request $request, Response $response, $args) {
        $this->view->share('negocio', null);
        $planId = $args['id'];

        $stmt = $this->pdo->prepare("SELECT * FROM planes WHERE id = ?");
        $stmt->execute([$planId]);
        $plan = $stmt->fetch();

        if (!$plan) {
            $this->flash->addMessage('error', 'Plan no encontrado.');
            return $response->withHeader('Location', '/admin/planes')->withStatus(302);
        }

        $html = $this->view->make('admin.plans.edit', ['plan' => $plan])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 3. GUARDAR CAMBIOS (UPDATE)
    public function update(Request $request, Response $response, $args) {
        $planId = $args['id'];
        $data = (array)$request->getParsedBody();
        
        $nombre = $data['nombre'];
        $precio = $data['precio'];
        $maxProductos = $data['max_productos'];
        $maxImagenes = $data['max_imagenes'];

        $stmt = $this->pdo->prepare("
            UPDATE planes 
            SET nombre = ?, precio = ?, max_productos = ?, max_imagenes = ? 
            WHERE id = ?
        ");
        
        $stmt->execute([$nombre, $precio, $maxProductos, $maxImagenes, $planId]);

        $this->flash->addMessage('success', "Plan '$nombre' actualizado correctamente.");
        return $response->withHeader('Location', '/admin/planes')->withStatus(302);
    }
}