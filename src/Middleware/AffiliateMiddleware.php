<?php
namespace App\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Message\ResponseInterface as Response;

class AffiliateMiddleware {
    
    public function __invoke(Request $request, RequestHandler $handler): Response {
        
        // 1. Obtener parámetros de la URL (GET)
        $queryParams = $request->getQueryParams();
        
        // 2. Verificar si existe el parámetro 'ref' (Ej: ?ref=JUAN-123)
        if (isset($queryParams['ref']) && !empty($queryParams['ref'])) {
            $codigo = $queryParams['ref'];
            
            // 3. Guardar en Cookie por 30 días
            // setcookie(nombre, valor, expiracion, ruta)
            // 86400 segundos = 1 día * 30 = 30 días
            setcookie('venta_ref', $codigo, time() + (86400 * 30), "/");
        }

        // 4. Continuar con la aplicación normal
        return $handler->handle($request);
    }
}