
<?php $__env->startSection('title', 'Gestión de Usuarios'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users text-primary"></i> Usuarios Registrados</h2>
    
    <form action="/admin/usuarios" method="GET" class="d-flex">
        <input type="search" name="q" class="form-control me-2" placeholder="Nombre o Email..." value="<?php echo e($busqueda); ?>">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="bg-dark text-white">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol Global</th>
                <th>Registro</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($user['id']); ?></td>
                <td class="fw-bold"><?php echo e($user['nombre']); ?></td>
                <td><?php echo e($user['email']); ?></td>
                <td>
                    <?php if($user['es_admin_global']): ?>
                        <span class="badge bg-danger">SUPER ADMIN</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Usuario</span>
                    <?php endif; ?>
                </td>
                <td><?php echo e(date('d/m/Y', strtotime($user['created_at']))); ?></td>
                <td>
                    <a href="/admin/usuarios/<?php echo e($user['id']); ?>/editar" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/users/index.blade.php ENDPATH**/ ?>