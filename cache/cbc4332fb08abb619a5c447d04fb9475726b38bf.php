
<?php $__env->startSection('title', 'Gestionar Productos'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Productos de <?php echo e($negocio['nombre']); ?></h2>
        <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/productos/crear" class="btn btn-primary">
            + Nuevo Producto
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th class="text-end pe-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-3">
                                <?php if($prod['imagen']): ?>
                                    <img src="/uploads/<?php echo e($prod['imagen']); ?>" width="50" height="50" style="object-fit:cover"
                                        class="rounded">
                                <?php else: ?>
                                    <span class="text-muted small">Sin foto</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle fw-bold"><?php echo e($prod['nombre']); ?></td>
                            <td class="align-middle text-success">$<?php echo e(number_format($prod['precio'], 2)); ?></td>
                            <td class="align-middle"><?php echo e($prod['stock']); ?></td>
                            <td class="align-middle text-end pe-3">
                                <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/productos/<?php echo e($prod['id']); ?>/editar"
                                    class="btn btn-sm btn-outline-primary">
                                    Editar
                                </a>

                                <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/productos/<?php echo e($prod['id']); ?>/borrar"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">No hay productos.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/products/index.blade.php ENDPATH**/ ?>