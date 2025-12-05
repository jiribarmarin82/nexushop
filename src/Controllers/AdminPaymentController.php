<?php
//src/controllers/AdminPaymentController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class AdminPaymentController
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

    // 1. LISTAR PAGOS PENDIENTES
    // 1. LISTAR PAGOS PENDIENTES
    public function index(Request $request, Response $response)
    {
        $this->view->share('negocio', null);

        // CORRECCIÓN: Cambiado 'pr.created_at' por 'pr.fecha_reporte'
        $sql = "
            SELECT pr.*, n.nombre as nombre_tienda, n.negocio_slug, p.nombre as nombre_plan 
            FROM pagos_reportados pr
            JOIN negocios n ON pr.negocio_id = n.id
            JOIN planes p ON pr.plan_id = p.id
            ORDER BY pr.fecha_reporte DESC
        ";

        $stmt = $this->pdo->query($sql);
        $pagos = $stmt->fetchAll();

        $html = $this->view->make('admin.payments.index', ['pagos' => $pagos])->render();
        $response->getBody()->write($html);
        return $response;
    }

    // 2. APROBAR PAGO (Y ACTIVAR PLAN)
    public function approve(Request $request, Response $response, $args)
    {
        $pagoId = $args['id'];

        try {
            $this->pdo->beginTransaction();

            // A. Obtener detalles del pago
            $stmtGet = $this->pdo->prepare("SELECT * FROM pagos_reportados WHERE id = ?");
            $stmtGet->execute([$pagoId]);
            $pago = $stmtGet->fetch();

            if (!$pago || $pago['estado'] != 'pendiente') {
                throw new \Exception("El pago no existe o ya fue procesado.");
            }

            // B. Actualizar estado del pago a 'aprobado'
            $stmtUpd = $this->pdo->prepare("UPDATE pagos_reportados SET estado = 'aprobado' WHERE id = ?");
            $stmtUpd->execute([$pagoId]);

            // C. ACTUALIZAR EL PLAN DE LA TIENDA (La parte más importante)
            $stmtShop = $this->pdo->prepare("UPDATE negocios SET plan_id = ? WHERE id = ?");
            $stmtShop->execute([$pago['plan_id'], $pago['negocio_id']]);

            $this->pdo->commit();
            $this->flash->addMessage('success', 'Pago aprobado y Plan actualizado correctamente.');

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $this->flash->addMessage('error', 'Error: ' . $e->getMessage());
        }

        return $response->withHeader('Location', '/admin/pagos')->withStatus(302);
    }

    // 3. RECHAZAR PAGO
    public function reject(Request $request, Response $response, $args)
    {
        $pagoId = $args['id'];

        $stmt = $this->pdo->prepare("UPDATE pagos_reportados SET estado = 'rechazado' WHERE id = ?");
        $stmt->execute([$pagoId]);

        $this->flash->addMessage('success', 'El pago ha sido marcado como rechazado.');
        return $response->withHeader('Location', '/admin/pagos')->withStatus(302);
    }
}