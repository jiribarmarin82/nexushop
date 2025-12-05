
<?php $__env->startSection('title', 'Sucursales'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Nueva Sucursal / Punto de Recogida</div>
                <div class="card-body">
                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/sucursales/guardar" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Identificativo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Tienda Vedado" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Provincia / Estado</label>
                            <select name="provincia" class="form-select" required>
                                <option value="">-- Seleccionar --</option>
                                <?php $__currentLoopData = $provincias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($prov['nombre']); ?>"><?php echo e($prov['nombre']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección Exacta</label>
                            <textarea name="direccion" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono de la Sede</label>
                            <input type="text" name="telefono" class="form-control" placeholder="+53...">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Agregar Sede</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">Mis Sucursales</div>
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Ubicación</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $sucursales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($suc['nombre']); ?></strong><br>
                                    <small class="text-muted"><?php echo e($suc['telefono']); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark"><?php echo e($suc['provincia']); ?></span><br>
                                    <small><?php echo e($suc['direccion']); ?></small>
                                </td>
                                <td class="text-end">
                                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/sucursales/<?php echo e($suc['id']); ?>/borrar"
                                        method="POST" onsubmit="return confirm('¿Borrar?');">
                                        <button class="btn btn-sm btn-outline-danger">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No hay sucursales registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/branches/index.blade.php ENDPATH**/ ?>