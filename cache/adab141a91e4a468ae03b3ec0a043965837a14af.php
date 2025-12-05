<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'NexusHop'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Source Sans Pro', sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR (Menú Lateral) */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            background-color: #343a40;
            /* Color oscuro AdminLTE */
            transition: all 0.3s;
            overflow-y: auto;
        }

        .sidebar-brand {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #4b545c;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .sidebar-menu li {
            width: 100%;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: #c2c7d0;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            color: #fff;
            background-color: #494e53;
            border-left-color: #0d6efd;
            /* Azul primary */
        }

        .sidebar-header {
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #6c757d;
            padding: 10px 20px;
            font-weight: bold;
        }

        /* TOPBAR (Barra Superior) */
        .topbar {
            height: 60px;
            background: #fff;
            position: fixed;
            top: 0;
            left: 250px;
            /* Ancho del sidebar */
            right: 0;
            z-index: 900;
            display: flex;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, .075);
            transition: all 0.3s;
        }

        /* CONTENIDO PRINCIPAL */
        .main-content {
            margin-top: 60px;
            /* Altura topbar */
            margin-left: 250px;
            /* Ancho sidebar */
            padding: 20px;
            transition: all 0.3s;
            min-height: 100vh;
        }

        /* ESTADO COLAPSADO (Escritorio) */
        body.sidebar-collapsed .sidebar {
            margin-left: -250px;
        }

        body.sidebar-collapsed .topbar {
            left: 0;
        }

        body.sidebar-collapsed .main-content {
            margin-left: 0;
        }

        /* MÓVIL (Responsive) */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }

            /* Oculto por defecto en móvil */
            .topbar {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            /* Cuando se activa en móvil */
            body.sidebar-mobile-open .sidebar {
                margin-left: 0;
            }

            /* Overlay para cerrar al hacer clic fuera */
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            body.sidebar-mobile-open .overlay {
                display: block;
            }
        }
    </style>

    <?php echo $__env->yieldContent('meta_tags'); ?>
</head>

<body>

    <div class="overlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar shadow">
        <a href="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] : '/'); ?>"
            class="sidebar-brand">
            <?php if(isset($negocio) && is_array($negocio) && !empty($negocio['logo'])): ?>
                <img src="/uploads/logos/<?php echo e($negocio['logo']); ?>" alt="Logo" height="30" class="me-2 rounded">
                <span><?php echo e(substr($negocio['nombre'], 0, 15)); ?></span>
            <?php elseif(isset($negocio) && is_array($negocio)): ?>
                <i class="fas fa-store text-warning me-2"></i> <?php echo e(substr($negocio['nombre'], 0, 15)); ?>

            <?php elseif(isset($_SESSION['es_admin_global']) && $_SESSION['es_admin_global'] == 1): ?>
                <i class="fas fa-user-shield text-danger me-2"></i> ADMIN PANEL
            <?php else: ?>
                
                <i class="fas fa-cubes text-info fa-2x"></i>
                <span class="fw-bold ms-2 fs-4">NexusHop</span>
            <?php endif; ?>
        </a>

        <ul class="sidebar-menu">

            <li class="sidebar-header">NAVEGACIÓN</li>

            <?php if(isset($negocio) && is_array($negocio)): ?>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>">
                        <i class="fas fa-home me-2"></i> Ir a la Tienda
                    </a>
                </li>
            <?php endif; ?>

            <?php if(isset($negocio) && is_array($negocio)): ?>
                <li>
                    <a href="/" class="text-warning">
                        <i class="fas fa-th me-2"></i> Volver al Mall
                    </a>
                </li>
            <?php endif; ?>

            <?php if(isset($_SESSION['user_id']) && isset($negocio) && is_array($negocio)): ?>
                <li class="sidebar-header">MI CUENTA</li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/mi-cuenta/pedidos">
                        <i class="fas fa-shopping-bag me-2"></i> Mis Compras
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/mi-cuenta/billetera">
                        <i class="fas fa-wallet me-2"></i> Mi Billetera
                    </a>
                </li>
            <?php endif; ?>

            <?php if(isset($negocio) && is_array($negocio) && isset($userStoreRole) && in_array($userStoreRole, ['vendedor', 'admin_tienda'])): ?>
                <li class="sidebar-header">ADMINISTRACIÓN TIENDA</li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/pedidos">
                        <i class="fas fa-box me-2"></i> Pedidos
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/productos">
                        <i class="fas fa-tags me-2"></i> Productos
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/categorias">
                        <i class="fas fa-list-ul me-2"></i> Categorías
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/sucursales">
                        <i class="fas fa-map-marker-alt me-2"></i> Sucursales
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/equipo">
                        <i class="fas fa-users me-2"></i> Mi Equipo
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/planes">
                        <i class="fas fa-crown me-2 text-warning"></i> Planes y Pagos
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/configuracion">
                        <i class="fas fa-cog me-2"></i> Configuración
                    </a>
                </li>
                <li>
                    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/perfil">
                        <i class="fas fa-user-cog me-2"></i> Mi Perfil (Notif.)
                    </a>
                </li>
            <?php endif; ?>

            <?php if(isset($_SESSION['es_admin_global']) && $_SESSION['es_admin_global'] == 1 && (!isset($negocio) || !is_array($negocio))): ?>
                <li class="sidebar-header">SUPER ADMIN</li>
                <li><a href="/admin"><i class="fas fa-chart-pie me-2"></i> Global Dashboard</a></li>
                <li><a href="/admin/pagos"><i class="fas fa-money-bill-wave me-2"></i> Pagos Recibidos</a></li>
                <li><a href="/admin/comisiones"><i class="fas fa-hand-holding-usd me-2"></i> Afiliados</a></li>
                <li><a href="/admin/usuarios"><i class="fas fa-users me-2"></i> Usuarios</a></li>
                <li><a href="/admin/planes"><i class="fas fa-gem me-2"></i> Planes</a></li>
                <li><a href="/admin/ubicaciones"><i class="fas fa-map me-2"></i> Ubicaciones</a></li>
            <?php endif; ?>

            <li class="sidebar-header">SISTEMA</li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li>
                    <a href="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] . '/logout' : '/logout'); ?>"
                        class="text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="/login" class="text-success">
                        <i class="fas fa-sign-in-alt me-2"></i> Iniciar Sesión
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </aside>

    <header class="topbar d-flex justify-content-between">
        <button class="btn btn-outline-secondary border-0" onclick="toggleSidebar()">
            <i class="fas fa-bars fa-lg"></i>
        </button>

        <div class="flex-grow-1 mx-4 d-none d-md-block">
            <?php if(isset($negocio) && is_array($negocio)): ?>
                <form action="/<?php echo e($negocio['negocio_slug']); ?>" method="GET" class="input-group">
                    <input type="search" name="q" class="form-control border-end-0 bg-light"
                        placeholder="Buscar en esta tienda..." value="<?php echo e($_GET['q'] ?? ''); ?>">
                    <button class="btn btn-light border border-start-0" type="submit"><i class="fas fa-search"></i></button>
                </form>
            <?php else: ?>
                <form action="/buscar" method="GET" class="input-group">
                    <input type="search" name="q" class="form-control border-end-0 bg-light"
                        placeholder="Buscar en VentaMixta..." value="<?php echo e($_GET['q'] ?? ''); ?>">
                    <button class="btn btn-light border border-start-0" type="submit"><i class="fas fa-search"></i></button>
                </form>
            <?php endif; ?>
        </div>

        <div class="d-flex align-items-center gap-3">
            <?php if(isset($negocio) && is_array($negocio)): ?>
                <a href="/<?php echo e($negocio['negocio_slug']); ?>/carrito" class="btn btn-light position-relative text-secondary">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <?php if(isset($_SESSION['carrito'][$negocio['id']])): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.6rem">
                            <?php echo e(count($_SESSION['carrito'][$negocio['id']])); ?>

                        </span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white me-2"
                            style="width: 35px; height: 35px;">
                            <?php echo e(strtoupper(substr($_SESSION['user_name'], 0, 1))); ?>

                        </div>
                        <span class="d-none d-md-inline small fw-bold"><?php echo e($_SESSION['user_name']); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="#">Mi Perfil</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger"
                                href="<?php echo e((isset($negocio) && is_array($negocio)) ? '/' . $negocio['negocio_slug'] . '/logout' : '/logout'); ?>">
                                Salir
                            </a>
                        </li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="/login" class="btn btn-primary btn-sm fw-bold">Entrar</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="main-content">
        <?php if(isset($flash_messages)): ?>
            <?php $__currentLoopData = $flash_messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="alert alert-<?php echo e($key == 'error' ? 'danger' : 'success'); ?> alert-dismissible fade show" role="alert">
                        <?php echo e($msg); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="text-center py-4 text-muted mt-5">
    <small>&copy; <?php echo e(date('Y')); ?> NexusHop System</small> </footer>

    <script>
        function toggleSidebar() {
            const body = document.body;
            // Detectar si es móvil (pantalla pequeña)
            if (window.innerWidth <= 768) {
                body.classList.toggle('sidebar-mobile-open');
            } else {
                body.classList.toggle('sidebar-collapsed');
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/layouts/app.blade.php ENDPATH**/ ?>