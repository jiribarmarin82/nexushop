

<?php $__env->startSection('title', 'Resultados de búsqueda'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h3>Resultados para "<?php echo e($termino); ?>"</h3>
    <div class="row mt-4">
        <?php $__empty_1 = true; $__currentLoopData = $resultados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php if(is_array($producto)): ?> 
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm transition-card">
                        <?php
                            // Ruta segura de imagen
                            $imagen = !empty($producto['imagen']) 
                                     ? '/uploads/' . $producto['imagen'] 
                                     : '/uploads/placeholder.png';
                        ?>

                        <img src="<?php echo e($imagen); ?>" class="card-img-top" style="object-fit: cover; height:200px;">

                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($producto['nombre'] ?? 'Sin nombre'); ?></h5>
                            <p class="card-text text-truncate"><?php echo e($producto['descripcion'] ?? ''); ?></p>
                            <p class="text-muted small">Tienda: <?php echo e($producto['tienda'] ?? 'Sin tienda'); ?></p>
                            <a href="/<?php echo e($producto['negocio_slug'] ?? '#'); ?>/p/<?php echo e($producto['slug'] ?? ''); ?>" 
                               class="btn btn-primary w-100">
                                Ver Producto
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No se encontraron productos.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/home/buscar.blade.php ENDPATH**/ ?>