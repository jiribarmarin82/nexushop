
<?php $__env->startSection('title', 'Gestión de Planes'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-gem text-warning me-2"></i> Planes de Suscripción</h2>
    </div>

<div class="row">
    <?php $__currentLoopData = $planes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0"><?php echo e($plan['nombre']); ?></h4>
            </div>
            <div class="card-body text-center">
                <h2 class="display-4 fw-bold">$<?php echo e(number_format($plan['precio'], 2)); ?></h2>
                <span class="text-muted">/ mes</span>
                
                <hr>
                
                <ul class="list-unstyled mb-4">
                    <li class="mb-2">
                        <i class="fas fa-box text-primary me-2"></i> 
                        <strong><?php echo e($plan['max_productos']); ?></strong> Productos
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-images text-info me-2"></i> 
                        <strong><?php echo e($plan['max_imagenes']); ?></strong> Img/Prod
                    </li>
                    <li class="text-muted mt-3 small">
                        Activo en <?php echo e($plan['total_tiendas']); ?> tiendas
                    </li>
                </ul>

                <a href="/admin/planes/<?php echo e($plan['id']); ?>/editar" class="btn btn-outline-primary w-100">
                    <i class="fas fa-edit me-1"></i> Editar Plan
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/plans/index.blade.php ENDPATH**/ ?>