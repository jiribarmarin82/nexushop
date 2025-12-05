
<?php $__env->startSection('title', 'Gestión de Afiliados'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-hand-holding-usd text-warning me-2"></i> Comisiones de Afiliados</h2>
    
    <div class="bg-white p-2 rounded border shadow-sm">
        <span class="text-muted small text-uppercase fw-bold me-2">Deuda Pendiente:</span>
        <span class="text-danger fw-bold fs-5">$<?php echo e(number_format($totalPendiente, 2)); ?></span>
    </div>
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link <?php echo e($estadoActual == 'pendiente' ? 'active fw-bold' : ''); ?>" href="?estado=pendiente">
            <i class="fas fa-clock me-1"></i> Pendientes de Pago
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e($estadoActual == 'pagado' ? 'active fw-bold' : ''); ?>" href="?estado=pagado">
            <i class="fas fa-check-circle me-1"></i> Historial Pagado
        </a>
    </li>
</ul>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th>Fecha</th>
                    <th>Afiliado</th>
                    <th>Origen (Tienda / Pedido)</th>
                    <th>Venta</th>
                    <th>Comisión</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $comisiones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $com): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-muted small"><?php echo e(date('d/m/Y', strtotime($com['created_at']))); ?></td>
                    
                    <td>
                        <div class="fw-bold"><?php echo e($com['nombre_afiliado']); ?></div>
                        <small class="text-muted"><?php echo e($com['email_afiliado']); ?></small>
                    </td>
                    
                    <td>
                        <a href="/<?php echo e($com['negocio_slug']); ?>" target="_blank" class="text-decoration-none fw-bold text-dark">
                            <?php echo e($com['nombre_tienda']); ?> <i class="fas fa-external-link-alt small text-muted"></i>
                        </a>
                        
                        <div class="small mt-1">
                            <a href="/<?php echo e($com['negocio_slug']); ?>/admin/pedidos/<?php echo e($com['pedido_id']); ?>" class="text-primary text-decoration-none">
                                <i class="fas fa-search me-1"></i> Ver Pedido #<?php echo e($com['pedido_id']); ?>

                            </a>
                        </div>
                    </td>
                    
                    <td class="text-muted">$<?php echo e(number_format($com['total_pedido'], 2)); ?></td>
                    
                    <td class="fw-bold text-success">
                        $<?php echo e(number_format($com['monto'], 2)); ?>

                        <span class="badge bg-light text-dark border ms-1"><?php echo e($com['porcentaje']); ?>%</span>
                    </td>
                    
                    <td class="text-end">
                        <?php if($com['estado'] == 'pendiente'): ?>
                            <form action="/admin/comisiones/<?php echo e($com['id']); ?>/pagar" method="POST" onsubmit="return confirm('¿Confirmas que ya transferiste el dinero a este afiliado?');">
                                <button class="btn btn-sm btn-outline-success fw-bold" title="Marcar como Pagado">
                                    <i class="fas fa-check me-1"></i> Pagar
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="badge bg-success bg-opacity-75 p-2">
                                <i class="fas fa-check-double me-1"></i> Pagado
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-2x mb-3 opacity-50"></i><br>
                        No hay comisiones en estado: <strong><?php echo e(ucfirst($estadoActual)); ?></strong>.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/commissions/index.blade.php ENDPATH**/ ?>