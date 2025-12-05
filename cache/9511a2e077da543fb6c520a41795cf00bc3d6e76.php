
<?php $__env->startSection('title', 'Crear Nueva Tienda'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Registrar Nuevo Negocio</h4>
                </div>
                <div class="card-body">
                    <form action="/admin/tiendas/guardar" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nombre del Negocio</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Zapatería El Veloz"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email del Dueño (Debe estar registrado)</label>
                            <input type="email" name="email_propietario" class="form-control"
                                placeholder="usuario@ejemplo.com" required>
                            <div class="form-text">Este usuario tendrá acceso total al panel de la tienda.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"
                                placeholder="De qué trata la tienda..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/admin" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Guardar Tienda</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/create_store.blade.php ENDPATH**/ ?>