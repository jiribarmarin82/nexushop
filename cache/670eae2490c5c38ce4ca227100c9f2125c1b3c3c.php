
<?php $__env->startSection('title', 'Detalle Pedido #' . $pedido['id']); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>
        <i class="fas fa-file-invoice-dollar text-muted me-2"></i> 
        Pedido #<?php echo e($pedido['id']); ?> 
        <small class="text-muted fs-6 ms-2">(<?php echo e(date('d/m/Y H:i', strtotime($pedido['created_at']))); ?>)</small>
    </h3>
    <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/pedidos" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Volver a la lista
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-shopping-basket me-1 text-primary"></i> Productos
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-end">Precio U.</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $subtotalCalculado = 0; ?>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $subtotalCalculado += $item['precio_unit'] * $item['cantidad']; ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold"><?php echo e($item['nombre_producto']); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border"><?php echo e($item['cantidad']); ?></span>
                                </td>
                                <td class="text-end text-muted">$<?php echo e(number_format($item['precio_unit'], 2)); ?></td>
                                <td class="text-end fw-bold pe-4">
                                    $<?php echo e(number_format($item['cantidad'] * $item['precio_unit'], 2)); ?>

                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end text-muted pt-3">Subtotal:</td>
                                <td class="text-end fw-bold pt-3 pe-4">$<?php echo e(number_format($subtotalCalculado, 2)); ?></td>
                            </tr>
                            
                            <?php if($pedido['descuento_aplicado'] > 0): ?>
                            <tr>
                                <td colspan="3" class="text-end text-success">Descuento (Cupón):</td>
                                <td class="text-end text-success fw-bold pe-4">-$<?php echo e(number_format($pedido['descuento_aplicado'], 2)); ?></td>
                            </tr>
                            <?php endif; ?>

                            <tr>
                                <td colspan="3" class="text-end text-primary">
                                    <?php if(($envio['tipo_entrega'] ?? '') == 'domicilio'): ?>
                                        Costo de Envío:
                                    <?php else: ?>
                                        Recogida en Tienda:
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-primary fw-bold pe-4">
                                    +$<?php echo e(number_format($envio['costo_envio_pagado'] ?? 0, 2)); ?>

                                </td>
                            </tr>

                            <tr class="fs-5">
                                <td colspan="3" class="text-end fw-bold">TOTAL:</td>
                                <td class="text-end fw-bold text-success pe-4">$<?php echo e(number_format($pedido['total'], 2)); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-map-marker-alt me-1 text-danger"></i> Logística de Entrega
            </div>
            <div class="card-body">
                
                <?php if(isset($sucursal)): ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fas fa-store fa-2x me-3"></i>
                        <div>
                            <strong class="d-block text-uppercase">El cliente pasará a recoger</strong>
                            Sede: <strong><?php echo e($sucursal['nombre']); ?></strong> (<?php echo e($sucursal['provincia']); ?>)<br>
                            <small><?php echo e($sucursal['direccion']); ?></small>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-primary d-flex align-items-center">
                        <i class="fas fa-motorcycle fa-2x me-3"></i>
                        <div>
                            <strong class="d-block text-uppercase">Envío a Domicilio</strong>
                            El cliente pagó el envío. Despachar a la dirección indicada abajo.
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Dirección:</p>
                            <p class="fw-bold"><?php echo e($envio['direccion'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted small">Ciudad / Reparto:</p>
                            <p class="fw-bold"><?php echo e($envio['ciudad'] ?? 'N/A'); ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Teléfono de Contacto:</p>
                        <p class="fw-bold text-dark"><i class="fas fa-phone me-1"></i> <?php echo e($envio['telefono'] ?? 'N/A'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Notas del Cliente:</p>
                        <p class="fst-italic text-muted"><?php echo e($envio['notas'] ?: 'Sin notas adicionales.'); ?></p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">Estado del Pedido</div>
            <div class="card-body">
                <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/pedidos/<?php echo e($pedido['id']); ?>/estado" method="POST">
                    <label class="mb-2 text-muted small">Cambiar estado a:</label>
                    <select name="estado" class="form-select mb-3 border-secondary fw-bold">
                        <option value="pendiente" <?php echo e($pedido['estado'] == 'pendiente' ? 'selected' : ''); ?>>🟡 Pendiente</option>
                        <option value="pagado" <?php echo e($pedido['estado'] == 'pagado' ? 'selected' : ''); ?>>🔵 Pagado (Confirmado)</option>
                        <option value="enviado" <?php echo e($pedido['estado'] == 'enviado' ? 'selected' : ''); ?>>🚚 Enviado / En Camino</option>
                        <option value="entregado" <?php echo e($pedido['estado'] == 'entregado' ? 'selected' : ''); ?>>✅ Entregado (Finalizado)</option>
                        <option value="cancelado" <?php echo e($pedido['estado'] == 'cancelado' ? 'selected' : ''); ?>>❌ Cancelado</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Actualizar Estado</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h5 class="card-title text-muted mb-3"><i class="fas fa-user-circle me-2"></i> Cliente</h5>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light rounded-circle p-3 me-3 text-secondary">
                        <i class="fas fa-user fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold"><?php echo e($pedido['cliente_nombre']); ?></h6>
                        <small class="text-muted"><?php echo e($pedido['cliente_email']); ?></small>
                    </div>
                </div>
                <div class="d-grid">
                    <a href="mailto:<?php echo e($pedido['cliente_email']); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-envelope me-1"></i> Enviar Correo
                    </a>
                </div>
            </div>
        </div>

        <?php if(!empty($pedido['afiliado_nombre'])): ?>
            <div class="card shadow-sm border-warning mb-4 bg-warning bg-opacity-10">
                <div class="card-body">
                    <h6 class="card-title text-warning-dark fw-bold mb-2">
                        <i class="fas fa-bullhorn me-2"></i> Venta Referida
                    </h6>
                    <p class="small text-muted mb-2">Esta venta llegó gracias a un enlace de afiliado.</p>
                    
                    <div class="d-flex align-items-center bg-white p-2 rounded border border-warning">
                        <div class="me-2 text-warning"><i class="fas fa-user-tag fa-lg"></i></div>
                        <div>
                            <div class="fw-bold text-dark"><?php echo e($pedido['afiliado_nombre']); ?></div>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                Código: <?php echo e($pedido['codigo_afiliado'] ?? 'N/A'); ?>

                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/orders/show.blade.php ENDPATH**/ ?>