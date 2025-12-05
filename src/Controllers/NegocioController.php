<?php
//src/controllers/NegocioController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use PDO;

class NegocioController
{
    private $pdo;
    private $view;

    // Inyección de dependencias
    public function __construct(PDO $pdo, Blade $view)
    {
        $this->pdo = $pdo;
        $this->view = $view;
    }

    public function home(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');

        if (!$negocio) {
            $response->getBody()->write('Tienda no encontrada');
            return $response->withStatus(404);
        }

        // 1. Cargar Categorías
        $stmtCat = $this->pdo->prepare("SELECT * FROM categorias WHERE negocio_id = ?");
        $stmtCat->execute([$negocio['id']]);
        $categorias = $stmtCat->fetchAll();

        // 2. PREPARAR FILTROS
        $queryParams = $request->getQueryParams();
        $catSlug = $queryParams['categoria'] ?? null;
        $busqueda = $queryParams['q'] ?? null; // <--- Nuevo: Capturar búsqueda

        // Query Base
        $sql = "SELECT * FROM productos WHERE negocio_id = ? AND publicado = 1";
        $params = [$negocio['id']];

        // A. Filtro por Categoría
        if ($catSlug) {
            $stmtFind = $this->pdo->prepare("SELECT id FROM categorias WHERE negocio_id = ? AND slug = ?");
            $stmtFind->execute([$negocio['id'], $catSlug]);
            $catFound = $stmtFind->fetch();

            if ($catFound) {
                $sql .= " AND categoria_id = ?";
                $params[] = $catFound['id'];
            }
        }

        // B. Filtro por Búsqueda (Texto) - ¡ESTO ES LO NUEVO!
        if ($busqueda) {
            $sql .= " AND (nombre LIKE ? OR descripcion LIKE ?)";
            $termino = "%" . $busqueda . "%"; // Los % son comodines para SQL
            $params[] = $termino;
            $params[] = $termino;
        }

        $sql .= " ORDER BY id DESC LIMIT 20";

        // 3. EJECUTAR
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $productos = $stmt->fetchAll();

        foreach ($productos as &$prod) {
            $stmtVar = $this->pdo->prepare("SELECT * FROM producto_variantes WHERE producto_id = ? AND stock > 0");
            $stmtVar->execute([$prod['id']]);
            $prod['variantes'] = $stmtVar->fetchAll();
        }

        // 4. RENDERIZAR
        $html = $this->view->make('negocio.home', [
            'negocio' => $negocio,
            'productos' => $productos,
            'categorias' => $categorias,
            'categoriaActiva' => $catSlug,
            'busquedaActiva' => $busqueda // Opcional: para mostrar "Resultados de: X"
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    public function productos(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');

        // Renderizar vista BLADE: src/Views/negocio/productos.blade.php
        $html = $this->view->make('negocio.productos', [
            'negocio' => $negocio
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // VER DETALLE DE PRODUCTO
    public function showProduct(Request $request, Response $response, $args)
    {
        $negocio = $request->getAttribute('negocio');
        $slugProducto = $args['slug_producto'];

        // 1. Buscar el producto por slug dentro de esta tienda
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE negocio_id = ? AND slug = ? AND publicado = 1");
        $stmt->execute([$negocio['id'], $slugProducto]);
        $producto = $stmt->fetch();

        if (!$producto) {
            $response->getBody()->write('Producto no encontrado');
            return $response->withStatus(404);
        }

        // 2. Cargar sus variantes
        $stmtVar = $this->pdo->prepare("SELECT * FROM producto_variantes WHERE producto_id = ? AND stock > 0");
        $stmtVar->execute([$producto['id']]);
        $producto['variantes'] = $stmtVar->fetchAll();

        // 3. Renderizar vista
        $html = $this->view->make('negocio.product_detail', [
            'negocio' => $negocio,
            'prod' => $producto // Pasamos la variable como 'prod'
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }
}