<?php
//src/controllers/CartController.php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages; // <--- 1. IMPORTAR ESTO
use PDO;

class CartController
{
    private $pdo;
    private $view;
    private $flash; // <--- 2. AGREGAR ESTA PROPIEDAD

    // 3. INYECTAR "Messages $flash" EN EL CONSTRUCTOR
    public function __construct(PDO $pdo, Blade $view, Messages $flash)
    {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash; // <--- 4. ASIGNARLO
    }

    // Agregar producto al carrito (Con soporte para Variantes)
    public function addToCart(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();
        $productoId = $data['producto_id'];
        $varianteId = $data['variante_id'] ?? null;

        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$productoId]);
        $producto = $stmt->fetch();

        if ($producto) {
            $precioFinal = $producto['precio'];
            $nombreFinal = $producto['nombre'];

            // CORRECCIÓN 1: Definir variable para la imagen final
            $imagenFinal = $producto['imagen'];

            $keyCarrito = $productoId;

            if ($varianteId) {
                $stmtVar = $this->pdo->prepare("SELECT * FROM producto_variantes WHERE id = ?");
                $stmtVar->execute([$varianteId]);
                $variante = $stmtVar->fetch();

                if ($variante) {
                    $precioFinal = $variante['precio'];
                    $nombreFinal .= " (" . $variante['nombre'] . ")";

                    // CORRECCIÓN 2: Si la variante tiene imagen, sobreescribir la del padre
                    if (!empty($variante['imagen'])) {
                        $imagenFinal = $variante['imagen'];
                    }

                    $keyCarrito = $productoId . '_' . $varianteId;
                }
            }

            if (!isset($_SESSION['carrito'][$negocio['id']])) {
                $_SESSION['carrito'][$negocio['id']] = [];
            }

            if (isset($_SESSION['carrito'][$negocio['id']][$keyCarrito])) {
                $_SESSION['carrito'][$negocio['id']][$keyCarrito]['cantidad']++;
            } else {
                $_SESSION['carrito'][$negocio['id']][$keyCarrito] = [
                    'id' => $producto['id'],
                    'variante_id' => $varianteId,
                    'nombre' => $nombreFinal,
                    'precio' => $precioFinal,
                    'imagen' => $imagenFinal, // <--- Usamos la variable corregida
                    'cantidad' => 1
                ];
            }

            $this->flash->addMessage('success', 'Producto agregado al carrito.');
        }

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/carrito")->withStatus(302);
    }

    // Ver el carrito
    public function viewCart(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $items = $_SESSION['carrito'][$negocio['id']] ?? [];

        $total = 0;
        foreach ($items as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        $html = $this->view->make('negocio.carrito', [
            'negocio' => $negocio,
            'items' => $items,
            'total' => $total
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // Eliminar item
    public function removeFromCart(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();
        // Ojo: ahora el ID puede ser "5" o "5_12" (si es variante), así que lo tratamos como string
        $productoId = $data['producto_id'];

        if (isset($_SESSION['carrito'][$negocio['id']][$productoId])) {
            unset($_SESSION['carrito'][$negocio['id']][$productoId]);
            $this->flash->addMessage('success', 'Producto eliminado.');
        }

        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/carrito")->withStatus(302);
    }
}