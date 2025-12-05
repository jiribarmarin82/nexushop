

<?php $__env->startSection('title', 'NexuShop - Tu E-commerce en Minutos'); ?>

<?php $__env->startSection('content'); ?>

    <section class="position-relative pt-5 pb-5"
        style="background: radial-gradient(circle at 10% 20%, rgb(37, 99, 235) 0%, rgb(15, 23, 42) 90%); min-height: 85vh; display:flex; align-items:center;">
        <div class="position-absolute top-0 end-0 mt-5 me-5 opacity-25 d-none d-lg-block">
            <i class="fas fa-shopping-bag fa-10x text-white"></i>
        </div>

        <div class="container text-center text-lg-start position-relative" style="z-index: 2; margin-top: 60px;">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span
                        class="badge bg-white fs-5 bg-opacity-10 border border-light border-opacity-25 text-white px-3 py-2 rounded-pill mb-4">
                        ✨ La forma inteligente de vender online
                    </span>
                    <h1 class="display-3 fw-bold text-white mb-4 leading-tight">
                        Crea tu tienda online <br>
                        <span style="color: #60a5fa;">sin límites.</span>
                    </h1>
                    <p class="lead text-white text-opacity-75 mb-5 w-lg-75">
                        Todo lo que necesitas para vender en internet. Gestiona productos, inventario y pagos en un solo
                        lugar. Simple, rápido y seguro.
                    </p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <a href="#mall" class="btn btn-primary btn-lg shadow-lg">Explorar Tiendas</a>
                        <a href="/login" class="btn btn-outline-light-custom btn-lg">Comenzar Ahora</a>
                    </div>

                    <div class="mt-5 d-flex gap-4 justify-content-center justify-content-lg-start text-white opacity-75">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-success"></i> <span>Sin tarjeta requerida</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-success"></i> <span>Setup en 2 minutos</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="bg-white rounded-4 shadow-lg p-3 rotate-card"
                            style="transform: perspective(1000px) rotateY(-10deg) rotateX(5deg);">
                            <div class="d-flex gap-2 mb-3 border-bottom pb-2">
                                <div class="bg-danger rounded-circle" style="width:10px; height:10px;"></div>
                                <div class="bg-warning rounded-circle" style="width:10px; height:10px;"></div>
                                <div class="bg-success rounded-circle" style="width:10px; height:10px;"></div>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <small class="text-muted">Ventas Hoy</small>
                                        <h3 class="fw-bold text-dark mb-0">$1,250</h3>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                                        <small class="text-primary">Pedidos</small>
                                        <h3 class="fw-bold text-primary mb-0">15</h3>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-3 bg-light rounded-3 d-flex align-items-end justify-content-around"
                                        style="height: 150px; overflow: hidden;">
                                        <div class="bg-primary rounded-top" style="width: 10%; height: 40%; opacity: 0.3">
                                        </div>
                                        <div class="bg-primary rounded-top" style="width: 10%; height: 65%; opacity: 0.5">
                                        </div>
                                        <div class="bg-primary rounded-top" style="width: 10%; height: 50%; opacity: 0.4">
                                        </div>
                                        <div class="bg-primary rounded-top" style="width: 10%; height: 85%; opacity: 0.8">
                                        </div>
                                        <div class="bg-warning rounded-top" style="width: 10%; height: 60%; opacity: 0.9">
                                        </div>
                                        <div class="bg-primary rounded-top" style="width: 10%; height: 95%; opacity: 1">
                                        </div>
                                        <div class="bg-primary rounded-top" style="width: 10%; height: 75%; opacity: 0.6">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container stats-floating-box">
        <div class="bg-white rounded-4 shadow p-4 p-lg-5">
            <div class="row text-center divide-cols">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h2 class="fw-bold text-dark display-5"><?php echo e($stats['tiendas']); ?>+</h2>
                    <p class="text-muted mb-0">Tiendas Activas</p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0 border-start border-end">
                    <h2 class="fw-bold text-primary display-5"><?php echo e($stats['productos']); ?>+</h2>
                    <p class="text-muted mb-0">Productos Publicados</p>
                </div>
                <div class="col-md-4">
                    <h2 class="fw-bold text-success display-5">24/7</h2>
                    <p class="text-muted mb-0">Soporte Técnico</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-4">¿Qué estás buscando hoy?</h2>
                    <form action="/buscar" method="GET">
                        <div class="input-group input-group-lg shadow-sm border p-1 rounded-pill bg-white">
                            <span class="input-group-text bg-white border-0 ps-4 rounded-pill"><i
                                    class="fas fa-search text-muted"></i></span>
                            <input type="search" name="q" class="form-control border-0 py-3"
                                placeholder="Zapatos, Tecnología, Muebles..." value="<?php echo e($busqueda ?? ''); ?>"
                                style="box-shadow: none;">
                            <button class="btn btn-primary rounded-pill px-5 fw-bold m-1" type="submit">Buscar</button>
                        </div>
                    </form>

                    <div class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
                        <small class="text-muted">Populares:</small>
                        <a href="/buscar?q=ropa" class="badge bg-light text-dark text-decoration-none border">Ropa</a>
                        <a href="/buscar?q=tecnologia"
                            class="badge bg-light text-dark text-decoration-none border">Tecnología</a>
                        <a href="/buscar?q=calzado" class="badge bg-light text-dark text-decoration-none border">Calzado</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="mall" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase ls-2">El Mall</span>
                <h2 class="display-6 fw-bold mt-2">Tiendas Destacadas</h2>
                <p class="text-muted">Explora los mejores negocios de nuestra plataforma.</p>
            </div>

            <div class="row g-4">
                <?php $__empty_1 = true; $__currentLoopData = $tiendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tienda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm transition-card rounded-4 overflow-hidden">
                            <div class="card-body p-4 text-center">
                                <div class="position-relative mx-auto mb-3" style="width: 100px; height: 100px;">
                                    <?php if($tienda['logo']): ?>
                                        <img src="/uploads/logos/<?php echo e($tienda['logo']); ?>"
                                            class="rounded-circle shadow border border-4 border-white w-100 h-100"
                                            style="object-fit: cover;">
                                    <?php else: ?>
                                        <div
                                            class="rounded-circle bg-gradient bg-primary text-white d-flex align-items-center justify-content-center w-100 h-100 shadow border border-4 border-white">
                                            <i class="fas fa-store fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <h4 class="fw-bold mb-1"><?php echo e($tienda['nombre']); ?></h4>
                                <div class="text-warning mb-3 small">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                        class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>

                                <p class="text-muted small text-truncate px-3 mb-4">
                                    <?php echo e($tienda['descripcion'] ?? 'Descubre productos increíbles en nuestra tienda oficial.'); ?>

                                </p>

                                <a href="/<?php echo e($tienda['negocio_slug']); ?>"
                                    class="btn btn-outline-primary rounded-pill px-4 fw-bold w-100">
                                    Visitar Tienda <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="card-footer bg-white border-0 pb-4 pt-0 text-center">
                                <small class="text-muted"><i class="fas fa-box-open me-1"></i> Productos disponibles</small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12 text-center py-5">
                        <div class="text-muted opacity-50 mb-3">
                            <i class="fas fa-store-slash fa-4x"></i>
                        </div>
                        <h4>Aún no hay tiendas registradas.</h4>
                        <p class="text-muted">¡Sé el primero en crear la tuya!</p>
                        <a href="/login" class="btn btn-primary mt-2">Crear Tienda</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="features" class="py-5">
        <div class="container py-5">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-4">
                            <i class="fas fa-rocket fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Rápido y Fácil</h4>
                        <p class="text-muted">Crea tu tienda en minutos. Sin necesidad de programar ni diseñar.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-4">
                            <i class="fas fa-wallet fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Pagos Seguros</h4>
                        <p class="text-muted">Integración con transferencias locales y validación de pagos segura.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex p-3 mb-4">
                            <i class="fas fa-bullhorn fa-2x"></i>
                        </div>
                        <h4 class="fw-bold">Marketing de Afiliados</h4>
                        <p class="text-muted">Gana dinero recomendando productos de otras tiendas en tus redes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-dark text-white text-center">
        <div class="container py-5">
            <h2 class="display-5 fw-bold mb-4">¿Listo para vender online?</h2>
            <p class="lead mb-5 text-white-50">Únete a cientos de emprendedores que ya están creciendo con VentaMixta.</p>
            <a href="/login" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow-lg">
                Comenzar Gratis
            </a>
        </div>
    </section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.website', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/home/index.blade.php ENDPATH**/ ?>