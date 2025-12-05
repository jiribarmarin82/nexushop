<?php
//src/controllers/TenantDashboardController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class TenantDashboardController {
    private $pdo;
    private $view;

    public function __construct(PDO $pdo, Blade $view) {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    public function index(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');

        // 1. ESTADÍSTICAS GENERALES
        // Total Ventas (Dinero)
        $stmt = $this->pdo->prepare("SELECT SUM(total) as total FROM pedidos WHERE negocio_id = ? AND estado != 'cancelado'");
        $stmt->execute([$negocio['id']]);
        $totalIngresos = $stmt->fetch()['total'] ?? 0;

        // Total Pedidos (Cantidad)
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM pedidos WHERE negocio_id = ?");
        $stmt->execute([$negocio['id']]);
        $totalPedidos = $stmt->fetch()['total'] ?? 0;

        // 2. GRÁFICO 1: Ventas últimos 7 días
        $stmt = $this->pdo->prepare("
            SELECT DATE(created_at) as fecha, SUM(total) as venta_dia
            FROM pedidos 
            WHERE negocio_id = ? 
              AND estado != 'cancelado' 
              AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY DATE(created_at)
            ORDER BY fecha ASC
        ");
        $stmt->execute([$negocio['id']]);
        $ventasPorDia = $stmt->fetchAll();

        $labelsDias = [];
        $dataVentas = [];
        foreach ($ventasPorDia as $fila) {
            $labelsDias[] = date('d/m', strtotime($fila['fecha'])); 
            $dataVentas[] = $fila['venta_dia'];
        }

        // 3. GRÁFICO 2: Top 5 Productos Más Vendidos
        $stmt = $this->pdo->prepare("
            SELECT pi.nombre_producto, SUM(pi.cantidad) as total_vendido
            FROM pedido_items pi
            JOIN pedidos p ON pi.pedido_id = p.id
            WHERE p.negocio_id = ? AND p.estado != 'cancelado'
            GROUP BY pi.producto_id, pi.nombre_producto
            ORDER BY total_vendido DESC
            LIMIT 5
        ");
        $stmt->execute([$negocio['id']]);
        $topProductos = $stmt->fetchAll();

        $labelsProductos = [];
        $dataProductos = [];
        foreach ($topProductos as $prod) {
            $labelsProductos[] = $prod['nombre_producto'];
            $dataProductos[] = $prod['total_vendido'];
        }

        // Renderizar vista
        $html = $this->view->make('admin.tenant_dashboard', [
            'negocio' => $negocio,
            'totalIngresos' => $totalIngresos,
            'totalPedidos' => $totalPedidos,
            'labelsDias' => json_encode($labelsDias),
            'dataVentas' => json_encode($dataVentas),
            'labelsProductos' => json_encode($labelsProductos),
            'dataProductos' => json_encode($dataProductos)
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }
}