<?php
//src/controllers/HomeController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class HomeController
{
    private $view;
    private $pdo;

    public function __construct(Blade $view, PDO $pdo)
    {
        $this->view = $view;
        $this->pdo = $pdo;
    }

    public function index(Request $request, Response $response)
    {
        // 1. Obtener las últimas 6 tiendas para el escaparate
        $stmt = $this->pdo->query("SELECT * FROM negocios ORDER BY created_at DESC LIMIT 6");
        $tiendasRecientes = $stmt->fetchAll();

        // 2. Contar estadísticas globales (para presumir en la portada)
        $totalTiendas = $this->pdo->query("SELECT COUNT(*) FROM negocios")->fetchColumn();
        $totalProductos = $this->pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();

        $html = $this->view->make('home.index', [
            'tiendas' => $tiendasRecientes,
            'stats' => [
                'tiendas' => $totalTiendas,
                'productos' => $totalProductos
            ]
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // BÚSQUEDA GLOBAL
    public function search(Request $request, Response $response)
    {
        $queryParams = $request->getQueryParams();
        $termino = trim($queryParams['q'] ?? '');

        if (empty($termino)) {
            return $response->withHeader('Location', '/')->withStatus(302);
        }

        // Buscamos productos que coincidan Y traemos datos de la tienda
        $sql = "
            SELECT p.*, n.nombre as nombre_tienda, n.negocio_slug, n.logo as logo_tienda
            FROM productos p
            JOIN negocios n ON p.negocio_id = n.id
            WHERE (p.nombre LIKE ? OR p.descripcion LIKE ?) 
              AND p.publicado = 1 
              AND n.estado = 'activo' -- Solo tiendas activas
            ORDER BY p.precio ASC 
            LIMIT 50
        ";

        $stmt = $this->pdo->prepare($sql);
        $like = "%$termino%";
        $stmt->execute([$like, $like]);
        $resultados = $stmt->fetchAll();

        // Renderizamos una vista nueva para resultados globales
        $html = $this->view->make('home.search', [
            'resultados' => $resultados,
            'busqueda' => $termino
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }


}