<?php
//src/controllers/CustomerController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class CustomerController {
    private $pdo;
    private $view;

    public function __construct(PDO $pdo, Blade $view) {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    // LISTAR MIS PEDIDOS
    public function myOrders(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        
        // Verificar login
        if (!isset($_SESSION['user_id'])) {
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/login")->withStatus(302);
        }

        $userId = $_SESSION['user_id'];

        // Consultar pedidos de este usuario en ESTA tienda
        $stmt = $this->pdo->prepare("
            SELECT * FROM pedidos 
            WHERE negocio_id = ? AND usuario_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$negocio['id'], $userId]);
        $pedidos = $stmt->fetchAll();

        $html = $this->view->make('negocio.account.orders', [
            'negocio' => $negocio,
            'pedidos' => $pedidos
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // VER DETALLE DE UN PEDIDO (Como cliente)
    public function showOrder(Request $request, Response $response, $args) {
        $negocio = $request->getAttribute('negocio');
        $pedidoId = $args['id'];
        $userId = $_SESSION['user_id'] ?? 0;

        // Validar que el pedido pertenezca al usuario (Seguridad)
        $stmt = $this->pdo->prepare("SELECT * FROM pedidos WHERE id = ? AND negocio_id = ? AND usuario_id = ?");
        $stmt->execute([$pedidoId, $negocio['id'], $userId]);
        $pedido = $stmt->fetch();

        if (!$pedido) {
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/mi-cuenta/pedidos")->withStatus(302);
        }

        // Items
        $stmtItems = $this->pdo->prepare("SELECT * FROM pedido_items WHERE pedido_id = ?");
        $stmtItems->execute([$pedidoId]);
        $items = $stmtItems->fetchAll();

        $html = $this->view->make('negocio.account.order_detail', [
            'negocio' => $negocio,
            'pedido' => $pedido,
            'items' => $items
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }
}