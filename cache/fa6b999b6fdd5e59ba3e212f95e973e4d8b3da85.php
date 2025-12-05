
<?php $__env->startSection('title', 'Editar Plan'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Editar Plan: <?php echo e($plan['nombre']); ?></h5>
            </div>
            <div class="card-body">
                <form action="/admin/planes/<?php echo e($plan['id']); ?>/actualizar" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre del Plan</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo e($plan['nombre']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Precio Mensual ($)</label>
                        <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo e($plan['precio']); ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Límite Productos</label>
                            <input type="number" name="max_productos" class="form-control" value="<?php echo e($plan['max_productos']); ?>" required>
                            <div class="form-text small">Usa un número alto (ej: 9999) para "Ilimitado".</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Imágenes por Producto</label>
                            <input type="number" name="max_imagenes" class="form-control" value="<?php echo e($plan['max_imagenes']); ?>" required>
                        </div>
                    </div>

                    <div class="alert alert-warning small">
                        <i class="fas fa-exclamation-triangle me-1"></i> 
                        <strong>Atención:</strong> Los cambios afectarán inmediatamente a todas las tiendas que tengan este plan asignado.
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/admin/planes" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-1"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/plans/edit.blade.php ENDPATH**/ ?>