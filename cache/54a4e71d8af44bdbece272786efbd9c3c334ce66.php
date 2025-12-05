
<?php $__env->startSection('title', 'Gestión de Pedidos'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <h2>Pedidos Recibidos</h2>
    <p class="text-muted">Administra las ventas de <?php echo e($negocio['nombre']); ?></p>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>#ID</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($p['id']); ?></td>
                    <td><?php echo e(date('d/m/Y H:i', strtotime($p['created_at']))); ?></td>
                    <td><?php echo e($p['cliente_nombre']); ?></td>
                    <td>
                        <?php if($p['estado'] == 'pendiente'): ?> <span class="badge bg-warning text-dark">Pendiente</span>
                        <?php elseif($p['estado'] == 'pagado'): ?> <span class="badge bg-info">Pagado</span>
                        <?php elseif($p['estado'] == 'enviado'): ?> <span class="badge bg-primary">Enviado</span>
                        <?php elseif($p['estado'] == 'entregado'): ?> <span class="badge bg-success">Entregado</span>
                        <?php else: ?> <span class="badge bg-secondary"><?php echo e($p['estado']); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-bold">$<?php echo e(number_format($p['total'], 2)); ?></td>
                    <td>
                        <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/pedidos/<?php echo e($p['id']); ?>" class="btn btn-sm btn-outline-primary">
                            Ver Detalle
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/orders/index.blade.php ENDPATH**/ ?>