<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class CouponController {
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. LISTAR CUPONES
    public function index(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        
        $stmt = $this->pdo->prepare("SELECT * FROM cupones WHERE negocio_id = ? ORDER BY id DESC");
        $stmt->execute([$negocio['id']]);
        $cupones = $stmt->fetchAll();

        $html = $this->view->make('admin.coupons.index', [
            'negocio' => $negocio, 
            'cupones' => $cupones
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // 2. FORMULARIO CREAR
    public function create(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $html = $this->view->make('admin.coupons.create', ['negocio' => $negocio])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 3. GUARDAR CUPÓN
    public function store(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $data = (array)$request->getParsedBody();
        
        $codigo = strtoupper(trim($data['codigo'])); // Siempre mayúsculas
        $tipo = $data['tipo'];
        $valor = $data['valor'];
        $usos = $data['usos_restantes'];

        // Validar duplicados en la tienda
        $stmtCheck = $this->pdo->prepare("SELECT id FROM cupones WHERE negocio_id = ? AND codigo = ?");
        $stmtCheck->execute([$negocio['id'], $codigo]);
        if ($stmtCheck->fetch()) {
            $this->flash->addMessage('error', "El código '$codigo' ya existe.");
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/cupones/crear")->withStatus(302);
        }

        $stmt = $this->pdo->prepare("INSERT INTO cupones (negocio_id, codigo, tipo, valor, usos_restantes) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$negocio['id'], $codigo, $tipo, $valor, $usos]);

        $this->flash->addMessage('success', 'Cupón creado correctamente.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/cupones")->withStatus(302);
    }

    // 4. ELIMINAR
    public function delete(Request $request, Response $response, $args) {
        $negocio = $request->getAttribute('negocio');
        $id = $args['id'];
        
        $stmt = $this->pdo->prepare("DELETE FROM cupones WHERE id = ? AND negocio_id = ?");
        $stmt->execute([$id, $negocio['id']]);

        $this->flash->addMessage('success', 'Cupón eliminado.');
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/cupones")->withStatus(302);
    }
}