
<?php $__env->startSection('title', 'Mis Pedidos'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-3">
        <div class="list-group mb-4">
            <a href="#" class="list-group-item list-group-item-action active">Mis Pedidos</a>
            <a href="#" class="list-group-item list-group-item-action">Mi Perfil</a>
            <a href="/<?php echo e($negocio['negocio_slug']); ?>/logout" class="list-group-item list-group-item-action text-danger">Cerrar Sesión</a>
        </div>
    </div>
    
    <div class="col-md-9">
        <h3>Historial de Compras</h3>
        <?php if(count($pedidos) > 0): ?>
            <div class="card shadow-sm">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th># Pedido</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>#<?php echo e($p['id']); ?></td>
                            <td><?php echo e(date('d/m/Y', strtotime($p['created_at']))); ?></td>
                            <td class="fw-bold">$<?php echo e(number_format($p['total'], 2)); ?></td>
                            <td>
                                <?php if($p['estado'] == 'pendiente'): ?> <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php elseif($p['estado'] == 'enviado'): ?> <span class="badge bg-primary">En Camino</span>
                                <?php elseif($p['estado'] == 'entregado'): ?> <span class="badge bg-success">Entregado</span>
                                <?php else: ?> <span class="badge bg-secondary"><?php echo e($p['estado']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="/<?php echo e($negocio['negocio_slug']); ?>/mi-cuenta/pedidos/<?php echo e($p['id']); ?>" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Aún no has realizado compras en esta tienda.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/negocio/account/orders.blade.php ENDPATH**/ ?>