
<?php $__env->startSection('title', 'Gestión de Ubicaciones'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-map-marked-alt text-danger me-2"></i> Ubicaciones Geográficas</h2>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Agregar Nueva</h5>
            </div>
            <div class="card-body">
                <form action="/admin/ubicaciones/guardar" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre de Provincia / Estado</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Pinar del Río" required>
                        <div class="form-text">Aparecerá automáticamente en el selector de todas las tiendas.</div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus-circle me-2"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Nombre</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $provincias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-4 text-muted">#<?php echo e($prov['id']); ?></td>
                            <td class="fw-bold"><?php echo e($prov['nombre']); ?></td>
                            <td class="text-end pe-4">
                                <form action="/admin/ubicaciones/<?php echo e($prov['id']); ?>/borrar" method="POST" 
                                      onsubmit="return confirm('¿Seguro? Si borras esto, las sucursales en esta zona podrían quedar sin referencia.');">
                                    <button class="btn btn-sm btn-outline-danger border-0" title="Eliminar">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/locations/index.blade.php ENDPATH**/ ?>