
<?php $__env->startSection('title', 'Cupones de Descuento'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-ticket-alt text-primary me-2"></i> Mis Cupones</h2>
    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/cupones/crear" class="btn btn-primary">
        + Crear Cupón
    </a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="bg-light">
            <tr>
                <th>Código</th>
                <th>Descuento</th>
                <th>Usos Restantes</th>
                <th>Estado</th>
                <th class="text-end">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $cupones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>
                    <span class="badge bg-dark fs-6 font-monospace"><?php echo e($c['codigo']); ?></span>
                </td>
                <td class="fw-bold text-success">
                    <?php if($c['tipo'] == 'porcentaje'): ?>
                        -<?php echo e(intval($c['valor'])); ?>%
                    <?php else: ?>
                        -$<?php echo e(number_format($c['valor'], 2)); ?>

                    <?php endif; ?>
                </td>
                <td><?php echo e($c['usos_restantes']); ?></td>
                <td>
                    <?php if($c['usos_restantes'] > 0): ?>
                        <span class="badge bg-success">Activo</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Agotado</span>
                    <?php endif; ?>
                </td>
                <td class="text-end">
                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/cupones/<?php echo e($c['id']); ?>/borrar" method="POST" onsubmit="return confirm('¿Borrar este cupón?');">
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center py-4 text-muted">No has creado cupones aún.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/coupons/index.blade.php ENDPATH**/ ?>