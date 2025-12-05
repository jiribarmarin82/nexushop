<?php
namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Response;

class RoleMiddleware
{
    private $roleRequired;

    public function __construct(string $roleRequired)
    {
        $this->roleRequired = $roleRequired;
    }

    public function __invoke(Request $request, RequestHandler $handler): ResponseInterface
    {

        // 1. Verificar si el usuario está logueado
        if (!isset($_SESSION['user_id'])) {
            $response = new Response();

            // CAMBIO: En lugar de mostrar error, redirigir al Login Global
            // (La redirección inteligente ocurrirá después)
            return $response->withHeader('Location', '/login')->withStatus(302);
        }

        // 2. Lógica específica para el SUPER ADMIN (Panel Global)
        if ($this->roleRequired === 'admin_global') {
            // Verificamos la variable de sesión específica (1 = es admin)
            if (empty($_SESSION['es_admin_global']) || $_SESSION['es_admin_global'] != 1) {
                $response = new Response();
                $response->getBody()->write('Acceso Denegado: Se requieren permisos de Administrador Global.');
                return $response->withStatus(403);
            }
        }

        // 3. Lógica para otros roles (ej: verificar rol dentro de una tienda específica)
        else {
            $userRole = $_SESSION['rol'] ?? 'cliente';
            if ($userRole !== $this->roleRequired) {
                $response = new Response();
                $response->getBody()->write('Acceso denegado. Se requiere rol: ' . $this->roleRequired);
                return $response->withStatus(403);
            }
        }

        return $handler->handle($request);
    }
}