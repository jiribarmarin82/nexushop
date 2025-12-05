<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Jenssegers\Blade\Blade;
use Slim\Flash\Messages;
use App\Services\NotificationService;
use PDO;

class OrderController
{
    private $pdo;
    private $view;
    private $flash;
    private $notifier;

    public function __construct(PDO $pdo, Blade $view, Messages $flash, NotificationService $notifier)
    {
        $this->pdo = $pdo;
        $this->view = $view;
        $this->flash = $flash;
        $this->notifier = $notifier;
    }

    // 1. MOSTRAR CHECKOUT
    public function checkout(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');

        // Verificar carrito vacío
        $items = $_SESSION['carrito'][$negocio['id']] ?? [];
        if (empty($items)) {
            $this->flash->addMessage('error', 'Tu carrito está vacío.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/carrito")->withStatus(302);
        }

        // Verificar Login
        if (!isset($_SESSION['user_id'])) {
            $this->flash->addMessage('error', 'Debes iniciar sesión para finalizar la compra.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/login?redirect=checkout")->withStatus(302);
        }

        // Calcular Total Productos
        $total = 0;
        foreach ($items as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        // Cargar Sucursales Activas (Para el select de recogida)
        $stmtSuc = $this->pdo->prepare("SELECT * FROM sucursales WHERE negocio_id = ? AND activo = 1 ORDER BY provincia ASC");
        $stmtSuc->execute([$negocio['id']]);
        $sucursales = $stmtSuc->fetchAll();

        // RECUPERAR CUPÓN SI EXISTE
        $cupon = $_SESSION['cupon_aplicado'] ?? null;

        $html = $this->view->make('negocio.checkout', [
            'negocio' => $negocio,
            'items' => $items,
            'total' => $total,
            'sucursales' => $sucursales,
            'user' => $_SESSION, // Para pre-llenar nombre/email si quisieras
            'cupon' => $cupon
        ])->render();

        $response->getBody()->write($html);
        return $response;
    }

    // NUEVO MÉTODO: APLICAR CUPÓN
    public function applyCoupon(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $data = (array) $request->getParsedBody();
        $codigo = strtoupper(trim($data['codigo_cupon']));

        // 1. Buscar cupón válido
        $stmt = $this->pdo->prepare("
            SELECT * FROM cupones 
            WHERE negocio_id = ? 
            AND codigo = ? 
            AND usos_restantes > 0 
            AND activo = 1
        ");
        $stmt->execute([$negocio['id'], $codigo]);
        $cupon = $stmt->fetch();

        if (!$cupon) {
            $this->flash->addMessage('error', 'El cupón no es válido o se ha agotado.');
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/checkout")->withStatus(302);
        }

        // 2. Guardar en Sesión para usarlo en el checkout
        $_SESSION['cupon_aplicado'] = [
            'id' => $cupon['id'],
            'codigo' => $cupon['codigo'],
            'tipo' => $cupon['tipo'],
            'valor' => $cupon['valor']
        ];

        $this->flash->addMessage('success', "¡Cupón {$cupon['codigo']} aplicado correctamente!");
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/checkout")->withStatus(302);
    }

    // MÉTODO AUXILIAR: QUITAR CUPÓN (Por si se arrepiente)
    public function removeCoupon(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        if (isset($_SESSION['cupon_aplicado'])) {
            unset($_SESSION['cupon_aplicado']);
            $this->flash->addMessage('success', 'Cupón eliminado.');
        }
        return $response->withHeader('Location', "/{$negocio['negocio_slug']}/checkout")->withStatus(302);
    }

    // 2. PROCESAR PEDIDO
    public function placeOrder(Request $request, Response $response)
    {
        $negocio = $request->getAttribute('negocio');
        $items = $_SESSION['carrito'][$negocio['id']] ?? [];
        $userId = $_SESSION['user_id'];
        $data = (array) $request->getParsedBody();

        if (empty($items)) {
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}")->withStatus(302);
        }

        try {
            $this->pdo->beginTransaction();

            // A. Calcular Subtotal Base
            $subtotal = 0;
            foreach ($items as $item)
                $subtotal += $item['precio'] * $item['cantidad'];

            // --- LÓGICA DE CUPÓN ---
            $descuento = 0;
            $cuponId = null;

            if (isset($_SESSION['cupon_aplicado'])) {
                $c = $_SESSION['cupon_aplicado'];
                if ($c['tipo'] == 'porcentaje') {
                    $descuento = ($subtotal * $c['valor']) / 100;
                } else {
                    $descuento = $c['valor'];
                }
                $cuponId = $c['id'];

                // VALIDAR QUE NO DE NEGATIVO
                if ($descuento > $subtotal)
                    $descuento = $subtotal;
            }
            // -----------------------

            // B. Determinar Costo de Envío y Sucursal
            $tipoEntrega = $data['tipo_entrega'] ?? 'domicilio';
            $costoEnvio = 0;
            $sucursalId = null;
            $direccionFinal = '';

            if ($tipoEntrega === 'domicilio') {
                $costoEnvio = $negocio['costo_envio'];
                $direccionFinal = $data['direccion'] ?? '';
            } else {
                $costoEnvio = 0;
                $sucursalId = $data['sucursal_id'] ?? null;
                $direccionFinal = 'Retiro en Sucursal';
            }

            $totalFinal = ($subtotal - $descuento) + $costoEnvio;

            // C. Preparar JSON de datos de envío
            $datosEnvio = json_encode([
                'tipo_entrega' => $tipoEntrega,
                'costo_envio_pagado' => $costoEnvio,
                'direccion' => $direccionFinal,
                'ciudad' => $data['ciudad'] ?? '',
                'telefono' => $data['telefono'],
                'notas' => $data['notas'] ?? ''
            ]);

            // Lógica de Afiliados (Recuperar ID si existe cookie)
            $afiliadoId = null;
            if (isset($_COOKIE['venta_ref'])) {
                $stmtRef = $this->pdo->prepare("SELECT id FROM usuarios WHERE codigo_afiliado = ?");
                $stmtRef->execute([$_COOKIE['venta_ref']]);
                $afiliado = $stmtRef->fetch();
                if ($afiliado && $afiliado['id'] != $userId) {
                    $afiliadoId = $afiliado['id'];
                }
            }

            // D. Insertar Pedido
            $stmt = $this->pdo->prepare("
                INSERT INTO pedidos (negocio_id, usuario_id, total, estado, datos_envio, sucursal_id, afiliado_id, cupon_id, descuento_aplicado) 
                VALUES (?, ?, ?, 'pendiente', ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $negocio['id'],
                $userId,
                $totalFinal,
                $datosEnvio,
                $sucursalId,
                $afiliadoId,
                $cuponId,
                $descuento
            ]);

            $pedidoId = $this->pdo->lastInsertId();

            // Si se usó cupón, restar un uso
            if ($cuponId) {
                $stmtCup = $this->pdo->prepare("UPDATE cupones SET usos_restantes = usos_restantes - 1 WHERE id = ?");
                $stmtCup->execute([$cuponId]);
                unset($_SESSION['cupon_aplicado']);
            }

            // Guardar Comisión si hubo afiliado
            // Nota: Aquí implementamos la lógica mixta. Si el producto tiene comisión, se suma.
            // Por simplicidad en este código unificado, usaremos la lógica básica del 5% global, 
            // pero si ya implementaste la lógica por producto, reemplaza este bloque.
            // --- LÓGICA DE COMISIONES REAL (POR PRODUCTO) ---
            if ($afiliadoId) {
                $montoComisionTotal = 0;
                $porcentajeRegistrado = 0;
                $itemsConComision = 0;

                // Recorremos los productos para sumar la ganancia real de cada uno
                foreach ($items as $item) {
                    // Buscamos la configuración de este producto
                    $stmtProd = $this->pdo->prepare("SELECT tiene_afiliado, porcentaje_afiliado FROM productos WHERE id = ?");
                    $stmtProd->execute([$item['id']]);
                    $config = $stmtProd->fetch();

                    if ($config && $config['tiene_afiliado'] == 1) {
                        // Calcular: (Precio * Cantidad) * % / 100
                        $subtotalItem = $item['precio'] * $item['cantidad'];
                        $gananciaItem = ($subtotalItem * $config['porcentaje_afiliado']) / 100;

                        $montoComisionTotal += $gananciaItem;

                        // Guardamos el porcentaje para referencia (si todos tienen el mismo, se verá bien)
                        $porcentajeRegistrado = $config['porcentaje_afiliado'];
                        $itemsConComision++;
                    }
                }

                // Si es un pedido mixto (varios productos con % diferentes), ponemos 0 en el % para no confundir
                // Si solo había 1 producto con comisión, dejamos su % real (ej: 3%)
                if ($itemsConComision > 1) {
                    $porcentajeRegistrado = 0; // 0 indicará "Mixto" en la vista
                }

                // SOLO GUARDAMOS SI GANÓ ALGO
                if ($montoComisionTotal > 0) {
                    $stmtCom = $this->pdo->prepare("
                        INSERT INTO comisiones (afiliado_id, pedido_id, monto, porcentaje, estado) 
                        VALUES (?, ?, ?, ?, 'pendiente')
                    ");
                    $stmtCom->execute([$afiliadoId, $pedidoId, $montoComisionTotal, $porcentajeRegistrado]);
                }
            }
            // --------------------------------------------------

            // E. INSERTAR ITEMS Y RESTAR STOCK (CORREGIDO AQUÍ)
            // -----------------------------------------------------

            // 1. Preparamos las consultas fuera del bucle para optimizar
            $stmtItem = $this->pdo->prepare("
                INSERT INTO pedido_items (pedido_id, producto_id, nombre_producto, cantidad, precio_unit) 
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmtUpdateStockProd = $this->pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmtUpdateStockVar = $this->pdo->prepare("UPDATE producto_variantes SET stock = stock - ? WHERE id = ?");

            // 2. Iniciamos el bucle
            foreach ($items as $item) {
                // Insertar Item
                $stmtItem->execute([
                    $pedidoId,
                    $item['id'], // ID del producto padre
                    $item['nombre'],
                    $item['cantidad'],
                    $item['precio']
                ]);

                // RESTAR STOCK DE ESTE ITEM ESPECÍFICO
                $cantidadComprada = $item['cantidad'];

                if (!empty($item['variante_id'])) {
                    // Si es variante (Talla/Color), restamos de la tabla variantes
                    $stmtUpdateStockVar->execute([$cantidadComprada, $item['variante_id']]);
                } else {
                    // Si es producto simple, restamos de la tabla productos
                    $stmtUpdateStockProd->execute([$cantidadComprada, $item['id']]);
                }
            }
            // -----------------------------------------------------

            // F. Notificar al Vendedor
            $stmtOwner = $this->pdo->prepare("SELECT usuario_id FROM negocio_usuario WHERE negocio_id = ? AND tipo = 'admin_tienda' LIMIT 1");
            $stmtOwner->execute([$negocio['id']]);
            $dueno = $stmtOwner->fetch();

            if ($dueno) {
                $tituloNotif = "💰 Nueva Venta: $" . number_format($totalFinal, 2);
                $mensajeNotif = "Pedido #$pedidoId recibido. Cliente: " . ($_SESSION['user_name'] ?? 'Usuario');
                $linkNotif = "/{$negocio['negocio_slug']}/admin/pedidos/$pedidoId";

                // Enviar notificación (Telegram / DB)
                $this->notifier->notifyUser($dueno['usuario_id'], $tituloNotif, $mensajeNotif, $linkNotif);
            }

            $this->pdo->commit();

            // G. Vaciar Carrito
            unset($_SESSION['carrito'][$negocio['id']]);

            // H. Vista de Éxito
            $html = $this->view->make('negocio.success', [
                'negocio' => $negocio,
                'pedido_id' => $pedidoId
            ])->render();

            $response->getBody()->write($html);
            return $response;

        } catch (\Exception $e) {
            $this->pdo->rollBack();
            $this->flash->addMessage('error', 'Error al procesar el pedido: ' . $e->getMessage());
            return $response->withHeader('Location', "/{$negocio['negocio_slug']}/checkout")->withStatus(302);
        }
    }
}