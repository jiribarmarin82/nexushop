<?php
namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Response;
use PDO;

class TenantRoleMiddleware {
    private $pdo;
    private $roleRequired;

    // Recibimos PDO para consultar la DB y el rol requerido (ej: 'admin_tienda')
    public function __construct(PDO $pdo, string $roleRequired = 'vendedor') {
        $this->pdo = $pdo;
        $this->roleRequired = $roleRequired;
    }

    public function __invoke(Request $request, RequestHandler $handler): ResponseInterface {
        // 1. Verificar Login General
        if (!isset($_SESSION['user_id'])) {
            $negocio = $request->getAttribute('negocio');
            $slug = $negocio['negocio_slug'] ?? '';
            
            // Redirigir al login si no está logueado
            $response = new Response();
            return $response->withHeader('Location', "/$slug/login")->withStatus(302);
        }

        // 2. Obtener datos del contexto
        $userId = $_SESSION['user_id'];
        $negocio = $request->getAttribute('negocio');

        if (!$negocio) {
            // Si por alguna razón no hay negocio (error raro), bloquear
            return (new Response())->withStatus(404);
        }

        // 3. CONSULTAR ROL EN LA BASE DE DATOS
        // Buscamos qué rol tiene este usuario EN ESTA tienda específica
        $stmt = $this->pdo->prepare("
            SELECT tipo FROM negocio_usuario 
            WHERE usuario_id = ? AND negocio_id = ?
        ");
        $stmt->execute([$userId, $negocio['id']]);
        $relacion = $stmt->fetch();

        // 4. Validar Permisos
        // Si no tiene relación, o su rol no es suficiente
        if (!$relacion) {
            $response = new Response();
            $response->getBody()->write("No perteneces a esta tienda.");
            return $response->withStatus(403);
        }

        $rolActual = $relacion['tipo']; // 'cliente', 'vendedor', 'admin_tienda'

        // Lógica de jerarquía:
        // Si pedimos 'vendedor', también entra 'admin_tienda'.
        // Si es 'cliente', lo bloqueamos.
        $accesoPermitido = false;

        if ($this->roleRequired === 'vendedor') {
            // Vendedores y Admins pueden pasar
            if (in_array($rolActual, ['vendedor', 'admin_tienda'])) {
                $accesoPermitido = true;
            }
        } elseif ($this->roleRequired === 'admin_tienda') {
            // Solo Admins pueden pasar
            if ($rolActual === 'admin_tienda') {
                $accesoPermitido = true;
            }
        }

        if (!$accesoPermitido) {
            $response = new Response();
            // Usamos Flash message si es posible, o un mensaje simple
            $response->getBody()->write("Acceso Denegado: No tienes permisos de administrador en esta tienda.");
            return $response->withStatus(403);
        }

        return $handler->handle($request);
    }
}