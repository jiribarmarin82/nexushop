<?php
namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface; // Interfaz para el tipo de retorno
use Slim\Psr7\Response; // <--- CLASE CONCRETA (Esta es la que permite hacer 'new Response')
use Jenssegers\Blade\Blade;
use PDO;

class TenantMiddleware
{
    private $pdo;
    private $view;

    private $reservedRoutes = ['admin', 'api', 'assets', 'login', 'logout'];

    public function __construct(PDO $pdo, Blade $view)
    {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    public function __invoke(Request $request, RequestHandler $handler): ResponseInterface
    {
        $path = $request->getUri()->getPath();
        $parts = array_values(array_filter(explode('/', $path)));

        $negocio = null;
        $userStoreRole = null;

        // 1. Detectar Tienda
        if (isset($parts[0]) && !in_array($parts[0], $this->reservedRoutes)) {
            $slug = $parts[0];

            // JOIN para traer los límites del plan
            $stmt = $this->pdo->prepare("
                SELECT n.*, p.nombre as plan_nombre, p.max_productos, p.max_imagenes 
                FROM negocios n
                LEFT JOIN planes p ON n.plan_id = p.id
                WHERE n.negocio_slug = ? 
                LIMIT 1
            ");
            $stmt->execute([$slug]);
            $negocio = $stmt->fetch();
        }

        // --- NUEVO: BLOQUEO DE TIENDA SUSPENDIDA ---
        if ($negocio) {
            if (isset($negocio['estado']) && $negocio['estado'] === 'suspendido') {
                // Aquí usamos la clase concreta Slim\Psr7\Response
                $response = new Response();
                $response->getBody()->write("
                    <div style='text-align:center; padding-top:50px; font-family:sans-serif;'>
                        <h1>🚫 Tienda Suspendida</h1>
                        <p>Esta tienda se encuentra temporalmente inactiva.</p>
                        <p>Contacte con la administración de VentaMixta para más información.</p>
                        <a href='/'>Volver al Mall</a>
                    </div>
                ");
                return $response->withStatus(403);
            }
        }
        // -------------------------------------------

        // 2. Detectar Rol del Usuario
        if ($negocio && isset($_SESSION['user_id'])) {
            $stmt = $this->pdo->prepare("SELECT tipo FROM negocio_usuario WHERE usuario_id = ? AND negocio_id = ?");
            $stmt->execute([$_SESSION['user_id'], $negocio['id']]);
            $resultado = $stmt->fetch();

            if ($resultado) {
                $userStoreRole = $resultado['tipo'];
            }
        }

        // 3. Compartir con vistas
        $this->view->share('negocio', $negocio);
        $this->view->share('userStoreRole', $userStoreRole);

        $request = $request->withAttribute('negocio', $negocio);
        $request = $request->withAttribute('userStoreRole', $userStoreRole);

        return $handler->handle($request);
    }
}