
<?php $__env->startSection('title', 'Nuevo Cupón'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">Nuevo Descuento</div>
            <div class="card-body">
                <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/cupones/guardar" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Código del Cupón</label>
                        <input type="text" name="codigo" class="form-control text-uppercase" placeholder="Ej: VERANO2025" required>
                        <div class="form-text">Sin espacios. Se guardará en mayúsculas.</div>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="porcentaje">Porcentaje (%)</option>
                                <option value="fijo">Monto Fijo ($)</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Valor</label>
                            <input type="number" step="0.01" name="valor" class="form-control" placeholder="Ej: 10" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Límite de Usos</label>
                        <input type="number" name="usos_restantes" class="form-control" value="100" required>
                        <div class="form-text">Cuántas veces puede ser canjeado este código.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">Guardar Cupón</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/coupons/create.blade.php ENDPATH**/ ?>