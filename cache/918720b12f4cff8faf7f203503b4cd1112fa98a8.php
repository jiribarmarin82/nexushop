
<?php $__env->startSection('title', 'Pedido #' . $pedido['id']); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Pedido #<?php echo e($pedido['id']); ?></h3>
    <a href="/<?php echo e($negocio['negocio_slug']); ?>/mi-cuenta/pedidos" class="btn btn-outline-secondary">← Volver</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title text-success">Estado: <?php echo e(ucfirst($pedido['estado'])); ?></h5>
        <hr>
        <ul class="list-group list-group-flush">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?php echo e($item['cantidad']); ?>x <?php echo e($item['nombre_producto']); ?></span>
                <span>$<?php echo e(number_format($item['cantidad'] * $item['precio_unit'], 2)); ?></span>
            </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="list-group-item bg-light d-flex justify-content-between fw-bold">
                <span>Total Pagado</span>
                <span>$<?php echo e(number_format($pedido['total'], 2)); ?></span>
            </li>
        </ul>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/negocio/account/order_detail.blade.php ENDPATH**/ ?>