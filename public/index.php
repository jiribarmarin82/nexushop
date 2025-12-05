<?php

//public/index.php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use DI\Container;
use Jenssegers\Blade\Blade;
use Dotenv\Dotenv;
use Slim\Flash\Messages;

require __DIR__ . '/../vendor/autoload.php';

session_start();

// 1. CARGAR VARIABLES DE ENTORNO
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
}

// Crear Contenedor
$container = new Container();
AppFactory::setContainer($container);

// 2. CONFIGURAR PDO
$container->set(PDO::class, function () {
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $db = $_ENV['DB_NAME'] ?? 'ventamix82';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';

    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    return new PDO($dsn, $user, $pass, $options);
});

// 3. CONFIGURAR BLADE
$container->set(Blade::class, function () {
    $views = __DIR__ . '/../src/Views';
    $cache = __DIR__ . '/../cache';
    if (!is_dir($cache))
        mkdir($cache, 0777, true);
    return new Blade($views, $cache);
});

// 4. CONFIGURAR FLASH MESSAGES
$container->set(Messages::class, function () {
    return new Messages();
});

// ...
$container->set(\App\Services\NotificationService::class, function () use ($container) {
    return new \App\Services\NotificationService($container->get(PDO::class));
});
// ...

$app = AppFactory::create();

// MIDDLEWARES GLOBALES
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

// --- AGREGAR ESTO AQUÍ ---
$app->add(new \App\Middleware\AffiliateMiddleware());
// -------------------------

$app->add(new \App\Middleware\TenantMiddleware(
    $container->get(PDO::class),
    $container->get(Jenssegers\Blade\Blade::class)
));
$app->addErrorMiddleware(true, true, true);

// ==========================================
//                 RUTAS
// ==========================================

// --- AUTENTICACIÓN GLOBAL (Para Super Admin y Usuarios del Mall) ---
$app->get('/login', \App\Controllers\AuthController::class . ':showGlobalLogin'); // <--- NUEVA
$app->post('/login', \App\Controllers\AuthController::class . ':loginGlobal');    // <--- NUEVA

// AGREGAR ESTAS DOS LÍNEAS:
$app->get('/registrarse', \App\Controllers\AuthController::class . ':showGlobalRegister');
$app->post('/registrarse', \App\Controllers\AuthController::class . ':registerGlobal');

// 1. ADMIN GLOBAL
$app->group('/admin', function ($group) {
    $group->get('', \App\Controllers\AdminController::class . ':dashboard');
    $group->get('/tiendas/crear', \App\Controllers\AdminController::class . ':createStore');
    $group->post('/tiendas/guardar', \App\Controllers\AdminController::class . ':storeStore');

    // --- RUTAS NUEVAS PARA EDITAR TIENDA ---
    $group->get('/tiendas/{id}/editar', \App\Controllers\AdminController::class . ':editStore');
    $group->post('/tiendas/{id}/actualizar', \App\Controllers\AdminController::class . ':updateStore');

    // --- NUEVA RUTA: SUSPENDER/ACTIVAR ---
    $group->post('/tiendas/{id}/suspender', \App\Controllers\AdminController::class . ':toggleStatus');

    $group->get('/usuarios', \App\Controllers\AdminUserController::class . ':index');
    $group->get('/usuarios/{id}/editar', \App\Controllers\AdminUserController::class . ':edit');
    $group->post('/usuarios/{id}/actualizar', \App\Controllers\AdminUserController::class . ':update');

    // --- NUEVO: GESTIÓN DE PLANES ---
    $group->get('/planes', \App\Controllers\AdminPlanController::class . ':index');
    $group->get('/planes/{id}/editar', \App\Controllers\AdminPlanController::class . ':edit');
    $group->post('/planes/{id}/actualizar', \App\Controllers\AdminPlanController::class . ':update');

    // --- GESTIÓN DE PAGOS ---
    $group->get('/pagos', \App\Controllers\AdminPaymentController::class . ':index');
    $group->post('/pagos/{id}/aprobar', \App\Controllers\AdminPaymentController::class . ':approve');
    $group->post('/pagos/{id}/rechazar', \App\Controllers\AdminPaymentController::class . ':reject');

    // --- NUEVO: GESTIÓN DE UBICACIONES ---
    $group->get('/ubicaciones', \App\Controllers\AdminLocationController::class . ':index');
    $group->post('/ubicaciones/guardar', \App\Controllers\AdminLocationController::class . ':store');
    $group->post('/ubicaciones/{id}/borrar', \App\Controllers\AdminLocationController::class . ':delete');

    // --- GESTIÓN DE COMISIONES ---
    $group->get('/comisiones', \App\Controllers\AdminCommissionController::class . ':index');
    $group->post('/comisiones/{id}/pagar', \App\Controllers\AdminCommissionController::class . ':markAsPaid');

})->add(new \App\Middleware\RoleMiddleware('admin_global'));

// 2. HOME PRINCIPAL
$app->get('/', \App\Controllers\HomeController::class . ':index');
// NUEVA RUTA: BÚSQUEDA GLOBAL
$app->get('/buscar', \App\Controllers\HomeController::class . ':search');



// AGREGAR ESTA LÍNEA: Ruta de Logout Global
$app->get('/logout', \App\Controllers\AuthController::class . ':logout');

// 3. RUTAS DE TIENDA (Dinámicas /{slug})
// CORRECCIÓN AQUÍ: Agregado "use ($container)" para poder usarlo adentro
$app->group('/{slug}', function ($group) use ($container) {

    // --- Vistas Públicas ---
    $group->get('', \App\Controllers\NegocioController::class . ':home');
    $group->get('/productos', \App\Controllers\NegocioController::class . ':productos');

    // --- Carrito ---
    $group->get('/carrito', \App\Controllers\CartController::class . ':viewCart');
    $group->post('/carrito/add', \App\Controllers\CartController::class . ':addToCart');
    $group->post('/carrito/remove', \App\Controllers\CartController::class . ':removeFromCart');

    // --- Autenticación ---
    $group->get('/login', \App\Controllers\AuthController::class . ':showLogin');
    $group->get('/registrarse', \App\Controllers\AuthController::class . ':showRegister');
    $group->get('/logout', \App\Controllers\AuthController::class . ':logout');
    $group->post('/registrarse', \App\Controllers\AuthController::class . ':registroEnNegocio');
    $group->post('/login', \App\Controllers\AuthController::class . ':loginNegocio');

    // NUEVA RUTA: Detalle de Producto (Usamos /p/ para identificar que es producto)
    $group->get('/p/{slug_producto}', \App\Controllers\NegocioController::class . ':showProduct');

    // --- CUPONES (CLIENTE) ---
    $group->post('/checkout/aplicar-cupon', \App\Controllers\OrderController::class . ':applyCoupon');
    $group->post('/checkout/quitar-cupon', \App\Controllers\OrderController::class . ':removeCoupon');


    // --- ADMINISTRACIÓN DE PRODUCTOS (Backend de la Tienda) ---
    $group->group('/admin', function ($adminGroup) {

        // --- DASHBOARD PRINCIPAL (NUEVO) ---
        $adminGroup->get('', \App\Controllers\TenantDashboardController::class . ':index');

        // --- CONFIGURACIÓN ---
        $adminGroup->get('/configuracion', \App\Controllers\TenantSettingsController::class . ':index');
        $adminGroup->post('/configuracion/guardar', \App\Controllers\TenantSettingsController::class . ':update');

        // Productos
        $adminGroup->get('/productos', \App\Controllers\ProductController::class . ':index');
        $adminGroup->get('/productos/crear', \App\Controllers\ProductController::class . ':create');
        $adminGroup->post('/productos/guardar', \App\Controllers\ProductController::class . ':store');
        $adminGroup->get('/productos/{id}/editar', \App\Controllers\ProductController::class . ':edit');
        $adminGroup->post('/productos/{id}/actualizar', \App\Controllers\ProductController::class . ':update');
        $adminGroup->post('/productos/{id}/borrar', \App\Controllers\ProductController::class . ':delete');

        // Pedidos
        $adminGroup->get('/pedidos', \App\Controllers\AdminOrderController::class . ':index');
        $adminGroup->get('/pedidos/{id}', \App\Controllers\AdminOrderController::class . ':show');
        $adminGroup->post('/pedidos/{id}/estado', \App\Controllers\AdminOrderController::class . ':updateStatus');

        // Categorías
        $adminGroup->get('/categorias', \App\Controllers\CategoryController::class . ':index');
        $adminGroup->post('/categorias/guardar', \App\Controllers\CategoryController::class . ':store');

        // --- EQUIPO / ROLES ---
        $adminGroup->get('/equipo', \App\Controllers\TeamController::class . ':index');
        $adminGroup->get('/equipo/agregar', \App\Controllers\TeamController::class . ':create');
        $adminGroup->post('/equipo/guardar', \App\Controllers\TeamController::class . ':store');
        $adminGroup->post('/equipo/{id}/borrar', \App\Controllers\TeamController::class . ':delete');

        // --- RUTAS NUEVAS PARA EDITAR ---
        $adminGroup->get('/equipo/{id}/editar', \App\Controllers\TeamController::class . ':edit');
        $adminGroup->post('/equipo/{id}/actualizar', \App\Controllers\TeamController::class . ':update');

        // --- FACTURACIÓN ---
        $adminGroup->get('/planes', \App\Controllers\TenantPlanController::class . ':index');

        // RUTA NUEVA PARA EL FORMULARIO DE PAGO
        $adminGroup->post('/planes/pagar', \App\Controllers\TenantPlanController::class . ':reportPayment');

        // --- PERFIL Y NOTIFICACIONES ---
        $adminGroup->get('/perfil', \App\Controllers\ProfileController::class . ':index');
        $adminGroup->post('/perfil/actualizar', \App\Controllers\ProfileController::class . ':update');

        // --- SUCURSALES ---
        $adminGroup->get('/sucursales', \App\Controllers\BranchController::class . ':index');
        $adminGroup->post('/sucursales/guardar', \App\Controllers\BranchController::class . ':store');
        $adminGroup->post('/sucursales/{id}/borrar', \App\Controllers\BranchController::class . ':delete');

        // NUEVA RUTA
        //$adminGroup->get('/billetera', \App\Controllers\ProfileController::class . ':wallet');

        // --- CUPONES ---
        $adminGroup->get('/cupones', \App\Controllers\CouponController::class . ':index');
        $adminGroup->get('/cupones/crear', \App\Controllers\CouponController::class . ':create');
        $adminGroup->post('/cupones/guardar', \App\Controllers\CouponController::class . ':store');
        $adminGroup->post('/cupones/{id}/borrar', \App\Controllers\CouponController::class . ':delete');

    })->add(new \App\Middleware\TenantRoleMiddleware($container->get(PDO::class), 'vendedor'));
    // ^^^ CORRECCIÓN: Eliminado el doble punto y coma (;;)

    // --- CHECKOUT ---
    $group->get('/checkout', \App\Controllers\OrderController::class . ':checkout');
    $group->post('/checkout/procesar', \App\Controllers\OrderController::class . ':placeOrder');

    // --- AREA DE CLIENTE ---
    $group->get('/mi-cuenta/pedidos', \App\Controllers\CustomerController::class . ':myOrders');
    $group->get('/mi-cuenta/pedidos/{id}', \App\Controllers\CustomerController::class . ':showOrder');

    // BILLETERA (Accesible para todos los registrados)
    $group->get('/mi-cuenta/billetera', \App\Controllers\ProfileController::class . ':wallet');

});

// MIDDLEWARE FLASH
$app->add(function ($request, $handler) use ($container) {
    $flash = $container->get(Messages::class);
    $messages = $flash->getMessages();
    $view = $container->get(Blade::class);
    $view->share('flash_messages', $messages);
    return $handler->handle($request);
});

$app->run();