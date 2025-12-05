<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'NexusHop'); ?></title>

    <!-- AGREGAR ESTA LÍNEA OBLIGATORIAMENTE -->
    <?php echo $__env->yieldContent('meta_tags'); ?> 
    <!-- ------------------------------------ -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #4a5568;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TRANSICIÓN SUAVE DE COLOR */
        .navbar-transition {
            transition: background-color 0.3s ease, box-shadow 0.3s ease, padding 0.3s ease;
        }

        /* REGLAS PARA MENÚ MÓVIL (OFFCANVAS) */
        /* Forzamos que el menú móvil SIEMPRE sea blanco con letras oscuras, 
           sin importar cómo esté la barra de arriba */
        @media (max-width: 991px) {
            .offcanvas { background-color: #ffffff !important; }
            .offcanvas .nav-link { 
                color: #334155 !important; 
                font-weight: 600;
                border-bottom: 1px solid #f1f5f9;
                padding: 12px 0;
            }
            .offcanvas .nav-link:hover { color: #2563eb !important; padding-left: 10px; transition: 0.3s; }
            .offcanvas .navbar-brand span { color: #333 !important; }
            .offcanvas .btn { width: 100%; margin-top: 10px; }
        }

        /* Footer */
        .footer { background-color: #0f172a; color: #94a3b8; padding: 60px 0 30px; margin-top: auto; }
        .footer a { color: #94a3b8; text-decoration: none; }
        .footer a:hover { color: white; }

        /* Botones */
        .btn-primary { background-color: #2563eb; border-color: #2563eb; font-weight: 600; border-radius: 50px; }
        
        .btn-outline-custom {
            border: 2px solid rgba(255,255,255,0.4); color: white; font-weight: 600; border-radius: 50px;
        }
        .btn-outline-custom:hover { background: white; color: #2563eb; border-color: white; }

        /* Botón registro oscuro (cuando el fondo es blanco) */
        .btn-outline-dark-custom {
            border: 2px solid #2563eb; color: #2563eb; font-weight: 600; border-radius: 50px;
        }
        .btn-outline-dark-custom:hover { background: #2563eb; color: white; }
    </style>
</head>

<body>

    <?php
        $isStoreMode = isset($negocio) && is_array($negocio);
        
        // CLASES INICIALES SEGÚN MODO
        if ($isStoreMode) {
            // MODO TIENDA: Siempre Blanco, Letras Negras, Pegajoso
            $navClasses = 'navbar-light bg-white shadow-sm sticky-top';
            $logoSrc = '/uploads/nexushoplogo2.png'; // Logo oscuro
            $btnClass = 'btn-outline-dark-custom'; // Botón borde azul
        } else {
            // MODO GLOBAL: Transparente, Letras Blancas, Fijo
            $navClasses = 'navbar-dark bg-transparent fixed-top navbar-transition';
            $logoSrc = '/uploads/nexushoplogo.png'; // Logo blanco
            $btnClass = 'btn-outline-custom'; // Botón borde blanco
        }
    ?>

    <nav class="navbar navbar-expand-lg <?php echo e($navClasses); ?> py-3" id="mainNav">
        <div class="container">
            
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e($isStoreMode ? '/' . $negocio['negocio_slug'] : '/'); ?>">
                <?php if($isStoreMode): ?>
                    <?php if(!empty($negocio['logo'])): ?>
                        <img src="/uploads/logos/<?php echo e($negocio['logo']); ?>" alt="Logo" height="40" class="rounded">
                    <?php else: ?>
                        <i class="fas fa-store text-warning fa-lg"></i>
                    <?php endif; ?>
                    <span class="fw-bold fs-4 text-dark"><?php echo e($negocio['nombre']); ?></span>
                <?php else: ?>
                    <img id="brandLogo" src="<?php echo e($logoSrc); ?>" width="50" height="50" alt="NexusHop">
                    <span id="brandText" class="fw-bold fs-2" style="color: #FF6B35; letter-spacing: -1px;">NexusHop</span>
                <?php endif; ?>
            </a>

            <?php if($isStoreMode): ?>
                <div class="d-none d-lg-block ms-3 border-start ps-3 border-secondary border-opacity-25">
                    <a href="/" class="text-decoration-none small fw-bold d-flex align-items-center gap-2" style="color: #64748b;">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                            <i class="fas fa-th text-primary"></i>
                        </div>
                        <span>Ir al Mall</span>
                    </a>
                </div>
            <?php endif; ?>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#navOffcanvas">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="navOffcanvas">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title fw-bold d-flex align-items-center text-dark">
                        <img src="/uploads/nexushoplogo2.png" width="30" height="30" class="me-2"> NexusHop
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                
                <div class="offcanvas-body">
                    
                    <?php if($isStoreMode): ?>
                        <div class="d-lg-none mb-3 pb-3 border-bottom">
                            <a href="/" class="nav-link fw-bold text-primary"><i class="fas fa-arrow-left me-2"></i> Volver al Mall</a>
                        </div>
                        <form action="/<?php echo e($negocio['negocio_slug']); ?>" method="GET" class="d-flex mx-lg-auto my-3 my-lg-0 w-100 w-lg-50">
                            <div class="input-group">
                                <input class="form-control bg-light border-0" type="search" name="q" placeholder="Buscar..." value="<?php echo e($_GET['q'] ?? ''); ?>">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    <?php else: ?>
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-4">
                            <li class="nav-item"><a class="nav-link fw-bold" href="#mall">Tiendas</a></li>
                            <li class="nav-item"><a class="nav-link fw-bold" href="#features">Características</a></li>
                            <li class="nav-item"><a class="nav-link fw-bold" href="#pricing">Planes</a></li>
                        </ul>
                    <?php endif; ?>

                    <div class="d-flex align-items-center gap-3 ms-lg-4 mt-3 mt-lg-0">
                        
                        <?php if($isStoreMode): ?>
                            <a href="/<?php echo e($negocio['negocio_slug']); ?>/carrito" class="btn btn-light position-relative rounded-circle d-flex align-items-center justify-content-center border" style="width: 45px; height: 45px;">
                                <i class="fas fa-shopping-cart text-secondary"></i>
                                <?php if(isset($_SESSION['carrito'][$negocio['id']])): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light"><?php echo e(count($_SESSION['carrito'][$negocio['id']])); ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>

                        <?php if(isset($_SESSION['user_id'])): ?>
                            <div class="dropdown w-100 w-lg-auto">
                                <a href="#" class="btn btn-primary rounded-pill px-4 dropdown-toggle fw-bold w-100" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle me-2"></i> <?php echo e(explode(' ', $_SESSION['user_name'])[0]); ?>

                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 w-100">
                                    <?php if($isStoreMode && isset($userStoreRole) && in_array($userStoreRole, ['vendedor', 'admin_tienda'])): ?>
                                        <li><a class="dropdown-item" href="/<?php echo e($negocio['negocio_slug']); ?>/admin">Dashboard Tienda</a></li>
                                    <?php endif; ?>
                                    
                                    <?php if($isStoreMode): ?>
                                        <li><a class="dropdown-item" href="/<?php echo e($negocio['negocio_slug']); ?>/mi-cuenta/pedidos">Mis Compras</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="/<?php echo e($negocio['negocio_slug']); ?>/logout">Salir</a></li>
                                    <?php else: ?>
                                        <?php if(isset($_SESSION['es_admin_global']) && $_SESSION['es_admin_global'] == 1): ?>
                                            <li><a class="dropdown-item" href="/admin">Panel Global</a></li>
                                        <?php endif; ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="/logout">Salir</a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php else: ?>
                            <div class="d-flex gap-2 w-100 w-lg-auto">
                                <a href="<?php echo e($isStoreMode ? '/' . $negocio['negocio_slug'] . '/login' : '/login'); ?>" 
                                   class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold w-100 w-lg-auto text-center">
                                   Entrar
                                </a>
                                <?php if(!$isStoreMode): ?>
                                    <a href="/registrarse" id="btnReg" class="btn <?php echo e($btnClass); ?> rounded-pill px-4 fw-bold w-100 w-lg-auto text-center d-none d-lg-block">
                                        Registrarse
                                    </a>
                                    <a href="/registrarse" class="btn btn-outline-primary rounded-pill px-4 fw-bold w-100 w-lg-auto d-lg-none">
                                        Registrarse
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <?php if($isStoreMode): ?>
        <div style="height: 20px;"></div> 
    <?php endif; ?>

    <main>
        <div class="container mt-3">
            <?php if(isset($flash_messages)): ?>
                <?php $__currentLoopData = $flash_messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="alert alert-<?php echo e($key == 'error' ? 'danger' : 'success'); ?> alert-dismissible fade show shadow-sm border-0" role="alert">
                            <?php echo e($msg); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="footer mt-auto">
        <div class="container text-center">
            <small>&copy; <?php echo e(date('Y')); ?> NexusHop Inc.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const nav = document.getElementById('mainNav');
        const logoImg = document.getElementById('brandLogo');
        const btnReg = document.getElementById('btnReg');
        const isStoreMode = <?php echo e($isStoreMode ? 'true' : 'false'); ?>;

        if (!isStoreMode) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    // BAJANDO: Fondo Blanco, Texto Oscuro
                    nav.classList.add('bg-white', 'navbar-light', 'shadow-sm', 'py-2');
                    nav.classList.remove('bg-transparent', 'navbar-dark', 'py-3');
                    
                    if(logoImg) logoImg.src = '/uploads/nexushoplogo2.png';
                    
                    if(btnReg) {
                        btnReg.classList.remove('btn-outline-custom');
                        btnReg.classList.add('btn-outline-dark-custom');
                    }
                } else {
                    // ARRIBA: Fondo Transparente, Texto Blanco
                    nav.classList.remove('bg-white', 'navbar-light', 'shadow-sm', 'py-2');
                    nav.classList.add('bg-transparent', 'navbar-dark', 'py-3');
                    
                    if(logoImg) logoImg.src = '/uploads/nexushoplogo.png';

                    if(btnReg) {
                        btnReg.classList.remove('btn-outline-dark-custom');
                        btnReg.classList.add('btn-outline-custom');
                    }
                }
            });
        }
    </script>
</body>
</html><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/layouts/website.blade.php ENDPATH**/ ?>