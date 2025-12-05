<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class AdminCommissionController {
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. LISTAR COMISIONES GLOBALES
    public function index(Request $request, Response $response) {
        $this->view->share('negocio', null); // Vista Global

        // Filtro opcional por estado (pendiente/pagado)
        $estado = $request->getQueryParams()['estado'] ?? 'pendiente';

        $sql = "
            SELECT c.*, 
                   u.nombre as nombre_afiliado, u.email as email_afiliado,
                   n.nombre as nombre_tienda, n.negocio_slug,
                   p.total as total_pedido
            FROM comisiones c
            JOIN usuarios u ON c.afiliado_id = u.id
            JOIN pedidos p ON c.pedido_id = p.id
            JOIN negocios n ON p.negocio_id = n.id
            WHERE c.estado = ?
            ORDER BY c.created_at DESC
        ";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$estado]);
        $comisiones = $stmt->fetchAll();

        // Calcular totales para el resumen
        $stmtTotal = $this->pdo->query("SELECT SUM(monto) FROM comisiones WHERE estado = 'pendiente'");
        $totalPendiente = $stmtTotal->fetchColumn() ?: 0;

        $html = $this->view->make('admin.commissions.index', [
            'comisiones' => $comisiones,
            'estadoActual' => $estado,
            'totalPendiente' => $totalPendiente
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // 2. MARCAR COMO PAGADA
    public function markAsPaid(Request $request, Response $response, $args) {
        $id = $args['id'];
        
        $stmt = $this->pdo->prepare("UPDATE comisiones SET estado = 'pagado' WHERE id = ?");
        $stmt->execute([$id]);

        $this->flash->addMessage('success', 'Comisión marcada como pagada.');
        return $response->withHeader('Location', '/admin/comisiones')->withStatus(302);
    }
}