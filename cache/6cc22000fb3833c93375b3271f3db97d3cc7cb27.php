
<?php $__env->startSection('title', 'Configuración de Tienda'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    Configuración de <?php echo e($negocio['nombre']); ?>

                </div>
                <div class="card-body">
                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/configuracion/guardar" method="POST"
                        enctype="multipart/form-data">

                        <div class="mb-4 text-center">
                            <label class="form-label d-block fw-bold">Logo de la Tienda</label>
                            <?php if($negocio['logo']): ?>
                                <img src="/uploads/logos/<?php echo e($negocio['logo']); ?>" class="img-thumbnail mb-2"
                                    style="height: 100px;">
                            <?php else: ?>
                                <div class="alert alert-secondary d-inline-block p-3">Sin Logo</div>
                            <?php endif; ?>
                            <input type="file" name="logo" class="form-control mt-2" accept="image/*">
                            <small class="text-muted">Formatos: JPG, PNG. Se recomienda fondo transparente.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre de la Tienda</label>
                            <input type="text" name="nombre" class="form-control" value="<?php echo e($negocio['nombre']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción / Eslogan</label>
                            <textarea name="descripcion" class="form-control"
                                rows="3"><?php echo e($negocio['descripcion']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Costo de Envío a Domicilio ($)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="costo_envio" class="form-control"
                                    value="<?php echo e($negocio['costo_envio']); ?>" placeholder="0.00">
                            </div>
                            <div class="form-text">Se sumará automáticamente al total si el cliente elige envío a domicilio.
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/settings/index.blade.php ENDPATH**/ ?>