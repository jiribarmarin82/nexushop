
<?php $__env->startSection('title', 'Agregar Miembro'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Agregar Nuevo Miembro</h5>
            </div>
            <div class="card-body">
                <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/equipo/guardar" method="POST">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> El usuario debe estar registrado previamente en VentaMixta.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email del Usuario</label>
                        <input type="email" name="email" class="form-control" placeholder="usuario@ejemplo.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Rol a Asignar</label>
                        <select name="rol" class="form-select">
                            <option value="vendedor">Vendedor (Gestionar Productos/Pedidos)</option>
                            <option value="admin_tienda">Co-Administrador (Acceso Total)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/equipo" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i> Guardar y Asignar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/team/create.blade.php ENDPATH**/ ?>