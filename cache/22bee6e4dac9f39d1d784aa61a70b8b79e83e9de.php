

<?php $__env->startSection('title', 'Carrito de Compras - ' . $negocio['nombre']); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-8 mb-4">
        <h2 class="mb-4">
            <i class="fas fa-shopping-cart text-primary me-2"></i> Tu Carrito
        </h2>
        
        <?php if(isset($items) && count($items) > 0): ?>
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 100px;" class="ps-4">Imagen</th>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cant.</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <?php if(!empty($item['imagen'])): ?>
                                            <img src="/uploads/<?php echo e($item['imagen']); ?>" 
                                                 alt="<?php echo e($item['nombre']); ?>" 
                                                 width="70" height="70" 
                                                 style="object-fit:cover" 
                                                 class="rounded border">
                                        <?php else: ?>
                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted" 
                                                 style="width: 70px; height: 70px;">
                                                <i class="fas fa-camera fa-lg"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="fw-bold"><?php echo e($item['nombre']); ?></div>
                                    </td>

                                    <td>$<?php echo e(number_format($item['precio'], 2)); ?></td>

                                    <td>
                                        <span class="badge bg-light text-dark border border-secondary px-3 py-2">
                                            <?php echo e($item['cantidad']); ?>

                                        </span>
                                    </td>

                                    <td class="fw-bold text-success">
                                        $<?php echo e(number_format($item['precio'] * $item['cantidad'], 2)); ?>

                                    </td>

                                    <td class="text-end pe-4">
                                        <form action="/<?php echo e($negocio['negocio_slug']); ?>/carrito/remove" method="POST">
                                            <input type="hidden" name="producto_id" value="<?php echo e($key); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Eliminar del carrito">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info py-5 text-center shadow-sm">
                <div class="mb-3">
                    <i class="fas fa-shopping-basket fa-4x text-info opacity-50"></i>
                </div>
                <h4>Tu carrito está vacío</h4>
                <p class="text-muted">Parece que aún no has agregado productos.</p>
                <a href="/<?php echo e($negocio['negocio_slug']); ?>" class="btn btn-primary mt-3 px-4 rounded-pill">
                    <i class="fas fa-arrow-left me-2"></i> Volver a la tienda
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 sticky-top" style="top: 20px; z-index: 1;">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0"><i class="fas fa-receipt me-2"></i> Resumen del Pedido</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <strong>$<?php echo e(number_format($total, 2)); ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Envío</span>
                    <span class="text-success">Gratis</span> </div>
                <hr>
                <div class="d-flex justify-content-between mb-4 align-items-center">
                    <span class="h5 mb-0">Total</span>
                    <span class="h4 text-primary mb-0 fw-bold">$<?php echo e(number_format($total, 2)); ?></span>
                </div>

                <?php if(isset($items) && count($items) > 0): ?>
                    <div class="d-grid gap-2">
                        <a href="/<?php echo e($negocio['negocio_slug']); ?>/checkout" class="btn btn-success btn-lg shadow-sm">
                            Proceder al Pago <i class="fas fa-credit-card ms-2"></i>
                        </a>
                        <a href="/<?php echo e($negocio['negocio_slug']); ?>" class="btn btn-outline-secondary">
                            Seguir comprando
                        </a>
                    </div>
                <?php else: ?>
                    <div class="d-grid">
                        <button class="btn btn-secondary btn-lg" disabled>Carrito vacío</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.website', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/negocio/carrito.blade.php ENDPATH**/ ?>