
<?php $__env->startSection('title', 'Gestión de Pagos'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-money-check-alt text-success me-2"></i> Pagos Recibidos</h2>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-dark text-white">
                <tr>
                    <th>Fecha</th>
                    <th>Tienda</th>
                    <th>Plan Solicitado</th>
                    <th>Monto</th>
                    <th>Teléfono (Confirmar)</th>
                    <th>Estado</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $pagos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pago): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(date('d/m/Y H:i', strtotime($pago['fecha_reporte']))); ?></td>
                    <td>
                        <a href="/<?php echo e($pago['negocio_slug']); ?>" target="_blank" class="text-decoration-none fw-bold">
                            <?php echo e($pago['nombre_tienda']); ?> <i class="fas fa-external-link-alt small"></i>
                        </a>
                    </td>
                    <td><span class="badge bg-primary"><?php echo e($pago['nombre_plan']); ?></span></td>
                    <td class="fw-bold text-success">$<?php echo e(number_format($pago['monto'], 2)); ?></td>
                    <td>
                        <div class="d-flex flex-column align-items-start">
                            <span class="badge bg-light text-dark border border-secondary fs-6 mb-1">
                                <i class="fas fa-mobile-alt me-1"></i> <?php echo e($pago['telefono_confirmar']); ?>

                            </span>
                            
                            <?php if(!empty($pago['mensaje_confirmacion'])): ?>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" 
                                        data-bs-toggle="popover" 
                                        data-bs-trigger="focus" 
                                        title="Comprobante SMS" 
                                        data-bs-content="<?php echo e($pago['mensaje_confirmacion']); ?>">
                                    <i class="far fa-comment-dots"></i> Leer SMS
                                </button>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <?php if($pago['estado'] == 'pendiente'): ?>
                            <span class="badge bg-warning text-dark">Pendiente</span>
                        <?php elseif($pago['estado'] == 'aprobado'): ?>
                            <span class="badge bg-success">Aprobado</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Rechazado</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if($pago['estado'] == 'pendiente'): ?>
                            <form action="/admin/pagos/<?php echo e($pago['id']); ?>/aprobar" method="POST" class="d-inline" onsubmit="return confirm('¿Confirmas que recibiste el dinero?');">
                                <button class="btn btn-sm btn-success" title="Confirmar y Activar Plan">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>

                            <form action="/admin/pagos/<?php echo e($pago['id']); ?>/rechazar" method="POST" class="d-inline" onsubmit="return confirm('¿Rechazar este pago?');">
                                <button class="btn btn-sm btn-outline-danger" title="Rechazar">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted small">Procesado</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">No hay pagos reportados aún.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Esperamos a que todo el HTML y Bootstrap estén cargados
    document.addEventListener('DOMContentLoaded', function () {
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl)
        })
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/payments/index.blade.php ENDPATH**/ ?>