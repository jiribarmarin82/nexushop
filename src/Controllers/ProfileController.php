<?php
//src/controllers/ProfileController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use PDO;

class ProfileController {
    private $pdo;
    private $view;
    private $flash;

    public function __construct(PDO $pdo, Blade $view, Messages $flash) {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
    }

    // 1. MOSTRAR PERFIL
    public function index(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $userId = $_SESSION['user_id'];

        // Buscar datos actualizados del usuario
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$userId]);
        $usuario = $stmt->fetch();

        $html = $this->view->make('admin.profile.index', [
            'negocio' => $negocio,
            'usuario' => $usuario
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }

    // 2. GUARDAR CAMBIOS
    public function update(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $userId = $_SESSION['user_id'];
        $data = (array)$request->getParsedBody();
        
        $telegramId = trim($data['telegram_chat_id']);
        $whatsapp = trim($data['whatsapp']);

        try {
            // Actualizar solo los campos de contacto
            $stmt = $this->pdo->prepare("UPDATE usuarios SET telegram_chat_id = ?, whatsapp = ? WHERE id = ?");
            $stmt->execute([$telegramId, $whatsapp, $userId]);

            $this->flash->addMessage('success', 'Preferencias de notificaciones actualizadas.');
            
        } catch (\Exception $e) {
            $this->flash->addMessage('error', 'Error al guardar: ' . $e->getMessage());
        }

        // Volver a la misma página
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/admin/perfil")->withStatus(302);
    }

    // VER BILLETERA DE AFILIADO
    public function wallet(Request $request, Response $response) {
        $negocio = $request->getAttribute('negocio');
        $userId = $_SESSION['user_id'];

        // 1. Obtener Historial de Comisiones
        $stmt = $this->pdo->prepare("
            SELECT c.*, p.total as total_pedido, n.nombre as nombre_tienda 
            FROM comisiones c
            JOIN pedidos p ON c.pedido_id = p.id
            JOIN negocios n ON p.negocio_id = n.id
            WHERE c.afiliado_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$userId]);
        $comisiones = $stmt->fetchAll();

        // 2. Calcular Totales
        $saldoPendiente = 0;
        $saldoPagado = 0;

        foreach ($comisiones as $com) {
            if ($com['estado'] == 'pendiente') {
                $saldoPendiente += $com['monto'];
            } elseif ($com['estado'] == 'pagado') {
                $saldoPagado += $com['monto'];
            }
        }

        $html = $this->view->make('admin.profile.wallet', [
            'negocio' => $negocio,
            'comisiones' => $comisiones,
            'saldoPendiente' => $saldoPendiente,
            'saldoPagado' => $saldoPagado
        ])->render();
        
        $response->getBody()->write($html);
        return $response;
    }
}