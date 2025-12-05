<?php
//src/controllers/TenantPlanController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages; // <--- 1. IMPORTAR
use PDO;

class TenantPlanController
{
    private $pdo;
    private $view;
    private $flash; // <--- 2. PROPIEDAD NUEVA

    // 3. INYECTAR EN EL CONSTRUCTOR
    public function __construct(PDO $pdo, Blade $view, Messages $flash)
    {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    public function index(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // 1. Obtener información completa del plan ACTUAL
        $stmtCurrent = $this->pdo->prepare("
            SELECT p.* FROM planes p 
            JOIN negocios n ON n.plan_id = p.id 
            WHERE n.id = ?
        ");
        $stmtCurrent->execute([$negocio['id']]);
        $planActual = $stmtCurrent->fetch();

        // 2. Obtener TODOS los planes
        $stmtAll = $this->pdo->query("SELECT * FROM planes ORDER BY precio ASC");
        $planes = $stmtAll->fetchAll();

        // 3. Renderizar la vista
        $html = $this->view->make('admin.billing.index', [
            'negocio' => $negocio,
            'planActual' => $planActual,
            'planes' => $planes
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // 3. PROCESAR PAGO TRANSFERMÓVIL
    public function reportPayment(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();

        $planId = $data['plan_id'];
        $monto = $data['monto'];
        $telefono = $data['telefono'];
        $mensaje = $data['mensaje_confirmacion'] ?? ''; // <--- NUEVO CAMPO

        try {
            // Validación del plan... (ya la tienes)
            $stmtCheck = $this->pdo->prepare("SELECT id FROM planes WHERE id = ?");
            $stmtCheck->execute([$planId]);
            if (!$stmtCheck->fetch())
                throw new \Exception("Plan no válido.");

            // INSERT ACTUALIZADO
            $stmt = $this->pdo->prepare("
                INSERT INTO pagos_reportados (negocio_id, plan_id, monto, telefono_confirmar, mensaje_confirmacion) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$negocio['id'], $planId, $monto, $telefono, $mensaje]);

            $this->flash->addMessage('success', 'Pago y comprobante enviados correctamente.');

        } catch (\Exception $e) {
            $this->flash->addMessage('error', 'Error: ' . $e->getMessage());
        }

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/planes")->withStatus(302);
    }
}