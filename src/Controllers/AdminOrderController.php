<?php
//src/controllers/AdminOrderController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class AdminOrderController
{
    private $pdo;
    private $view;

    public function __construct(PDO $pdo, Blade $view)
    {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    // 1. LISTAR PEDIDOS
    public function index(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // Obtenemos pedidos con el nombre del cliente
        $sql = "SELECT p.*, u.nombre as cliente_nombre 
                FROM pedidos p 
                LEFT JOIN usuarios u ON p.usuario_id = u.id 
                WHERE p.negocio_id = ? 
                ORDER BY p.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$negocio['id']]);
        $pedidos = $stmt->fetchAll();

        $html = $this->view->make('admin.orders.index', [
            'negocio' => $negocio,
            'pedidos' => $pedidos
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 2. VER DETALLE DE UN PEDIDO
    // 2. VER DETALLE DE UN PEDIDO
    public function show(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $pedidoId = $args['id'];

        // A. CONSULTA PRINCIPAL (Pedido + Cliente + Afiliado)
        // Usamos alias 'u' para el Cliente y 'a' para el Afiliado
        $sql = "
            SELECT p.*, 
                   u.nombre as cliente_nombre, 
                   u.email as cliente_email,
                   a.nombre as afiliado_nombre, 
                   a.email as afiliado_email,
                   a.codigo_afiliado
            FROM pedidos p 
            LEFT JOIN usuarios u ON p.usuario_id = u.id 
            LEFT JOIN usuarios a ON p.afiliado_id = a.id 
            WHERE p.id = ? AND p.negocio_id = ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$pedidoId, $negocio['id']]);
        $pedido = $stmt->fetch();

        if (!$pedido) {
            $this->flash->addMessage('error', 'Pedido no encontrado.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/pedidos")->withStatus(302);
        }

        // B. OBTENER LOS PRODUCTOS (Items)
        // Incluimos el nombre de la variante si fue guardado en el nombre_producto
        $stmtItems = $this->pdo->prepare("SELECT * FROM pedido_items WHERE pedido_id = ?");
        $stmtItems->execute([$pedidoId]);
        $items = $stmtItems->fetchAll();

        // C. OBTENER INFORMACIÓN DE LA SUCURSAL (Si es recogida)
        $sucursal = null;
        if ($pedido['sucursal_id']) {
            $stmtSuc = $this->pdo->prepare("SELECT * FROM sucursales WHERE id = ?");
            $stmtSuc->execute([$pedido['sucursal_id']]);
            $sucursal = $stmtSuc->fetch();
        }

        // D. DECODIFICAR DATOS DE ENVÍO (JSON)
        $envio = json_decode($pedido['datos_envio'] ?? '{}', true);

        // Renderizar la vista con todos los datos
        $html = $this->view->make('admin.orders.show', [
            'negocio' => $negocio,
            'pedido' => $pedido,
            'items' => $items,
            'envio' => $envio,
            'sucursal' => $sucursal
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 3. ACTUALIZAR ESTADO (POST)
    public function updateStatus(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $pedidoId = $args['id'];
        $data = (array) $request->getParsedBody();
        $nuevoEstado = $data['estado'];

        $stmt = $this->pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ? AND negocio_id = ?");
        $stmt->execute([$nuevoEstado, $pedidoId, $negocio['id']]);

        // Redirigir de vuelta al detalle
        return $response
            ->withHeader('Location', "/{$negocio['negocio_slug']}/admin/pedidos/{$pedidoId}")
            ->withStatus(302);
    }
}