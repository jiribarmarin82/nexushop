
<?php $__env->startSection('title', 'Gestión de Equipo'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Equipo de Trabajo</h2>
        <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/equipo/agregar" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i> Agregar Miembro
        </a>
    </div>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha Ingreso</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $miembros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($m['nombre']); ?></td>
                        <td><?php echo e($m['email']); ?></td>
                        <td>
                            <?php if($m['tipo'] == 'admin_tienda'): ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-crown me-1"></i> Dueño/Admin</span>
                            <?php elseif($m['tipo'] == 'vendedor'): ?>
                                <span class="badge bg-info text-dark"><i class="fas fa-tag me-1"></i> Vendedor</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Cliente</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(date('d/m/Y', strtotime($m['fecha_ingreso']))); ?></td>

                        <td class="text-end">

                            <?php if($m['id'] != $_SESSION['user_id']): ?>
                                <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/equipo/<?php echo e($m['id']); ?>/editar"
                                    class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/equipo/<?php echo e($m['id']); ?>/borrar" method="POST"
                                    class="d-inline" onsubmit="return confirm('¿Quitar acceso?');">
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">Tú</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/team/index.blade.php ENDPATH**/ ?>