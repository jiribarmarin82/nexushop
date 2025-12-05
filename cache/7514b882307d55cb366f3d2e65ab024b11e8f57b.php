
<?php $__env->startSection('title', 'Resultados para: ' . $busqueda); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h3><i class="fas fa-search text-primary me-2"></i> Resultados para: "<strong><?php echo e($busqueda); ?></strong>"</h3>
    <p class="text-muted"><?php echo e(count($resultados)); ?> productos encontrados en nuestra plataforma.</p>
</div>

<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $resultados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0 transition-card">
                
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <a href="/<?php echo e($prod['negocio_slug']); ?>" class="text-decoration-none text-muted small">
                        <i class="fas fa-store me-1"></i> <?php echo e($prod['nombre_tienda']); ?>

                    </a>
                </div>

                <div class="position-relative d-flex align-items-center justify-content-center bg-light mt-2" 
                     style="height: 180px; overflow:hidden;">
                    <a href="/<?php echo e($prod['negocio_slug']); ?>/p/<?php echo e($prod['slug']); ?>" class="d-block w-100 h-100">
                        <?php if($prod['imagen']): ?>
                            <img src="/uploads/<?php echo e($prod['imagen']); ?>" class="w-100 h-100" style="object-fit:contain;">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                <i class="fas fa-camera fa-2x"></i>
                            </div>
                        <?php endif; ?>
                    </a>
                </div>

                <div class="card-body">
                    <h6 class="card-title text-truncate">
                        <a href="/<?php echo e($prod['negocio_slug']); ?>/p/<?php echo e($prod['slug']); ?>" class="text-dark text-decoration-none">
                            <?php echo e($prod['nombre']); ?>

                        </a>
                    </h6>
                    <h5 class="text-primary fw-bold">$<?php echo e(number_format($prod['precio'], 2)); ?></h5>
                    
                    <div class="d-grid mt-3">
                        <a href="/<?php echo e($prod['negocio_slug']); ?>/p/<?php echo e($prod['slug']); ?>" class="btn btn-outline-primary btn-sm">
                            Ver Producto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="fas fa-search fa-4x mb-3 text-secondary opacity-50"></i>
                <h4>No encontramos nada globalmente.</h4>
                <p>Intenta con otra palabra o navega por las tiendas.</p>
                <a href="/" class="btn btn-primary mt-3">Ver todas las tiendas</a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/home/search.blade.php ENDPATH**/ ?>