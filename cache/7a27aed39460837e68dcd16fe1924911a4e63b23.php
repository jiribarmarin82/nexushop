
<?php $__env->startSection('title', 'Pedido Recibido'); ?>

<?php $__env->startSection('content'); ?>
<div class="text-center py-5">
    <div class="mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" class="bi bi-check-circle-fill text-success" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
        </svg>
    </div>
    <h1>¡Gracias por tu compra!</h1>
    <p class="lead">Tu pedido #<?php echo e($pedido_id); ?> ha sido recibido correctamente.</p>
    <p>El vendedor se pondrá en contacto contigo pronto.</p>
    
    <div class="mt-4">
        <a href="/<?php echo e($negocio['negocio_slug']); ?>" class="btn btn-primary">Volver a la Tienda</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.website', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/negocio/success.blade.php ENDPATH**/ ?>