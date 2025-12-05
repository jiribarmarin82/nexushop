
<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Panel de Administración Global</h1>
        <a href="/admin/usuarios" class="btn btn-outline-dark me-2">
            <i class="fas fa-users"></i> Usuarios
        </a>
        <a href="/admin/tiendas/crear" class="btn btn-primary">+ Nueva Tienda</a>
        
        <a href="/admin/planes" class="btn btn-outline-warning text-dark me-2">
            <i class="fas fa-gem"></i> Planes
        </a>

        <a href="/admin/pagos" class="btn btn-success me-2">
            <i class="fas fa-money-bill-wave"></i> Pagos
        </a>

        <a href="/admin/ubicaciones" class="btn btn-outline-danger text-dark me-2">
            <i class="fas fa-map-marker-alt"></i> Ubicaciones
        </a>

        <a href="/admin/comisiones" class="btn btn-outline-primary text-dark me-2">
            <i class="fas fa-hand-holding-usd"></i> Afiliados
        </a>

    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>ID</th>
                        <th>Nombre de la Tienda</th>
                        <th>URL (Slug)</th>
                        <th>Productos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $negocios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $negocio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($negocio['id']); ?></td>
                            <td class="fw-bold">
                                <?php echo e($negocio['nombre']); ?>

                                <?php if(isset($negocio['estado']) && $negocio['estado'] == 'suspendido'): ?>
                                    <span class="badge bg-danger ms-2">SUSPENDIDO</span>
                                <?php else: ?>
                                    <span class="badge bg-success ms-2">ACTIVO</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="/<?php echo e($negocio['negocio_slug']); ?>" target="_blank">
                                    /<?php echo e($negocio['negocio_slug']); ?> <i class="fas fa-external-link-alt small"></i>
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark"><?php echo e($negocio['total_productos']); ?> Prod.</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="/admin/tiendas/<?php echo e($negocio['id']); ?>/editar" class="btn btn-sm btn-outline-primary"
                                        title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="/admin/tiendas/<?php echo e($negocio['id']); ?>/suspender" method="POST"
                                        onsubmit="return confirm('¿Estás seguro de cambiar el estado de esta tienda?');">

                                        <?php if(isset($negocio['estado']) && $negocio['estado'] == 'suspendido'): ?>
                                            <button type="submit" class="btn btn-sm btn-success" title="Reactivar Tienda">
                                                <i class="fas fa-play"></i> Activar
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-sm btn-warning" title="Suspender Tienda">
                                                <i class="fas fa-pause"></i> Suspender
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/dashboard.blade.php ENDPATH**/ ?>