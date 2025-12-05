
<?php $__env->startSection('title', 'Planes y Facturación'); ?>

<?php $__env->startSection('content'); ?>
    <div class="text-center mb-5">
        <h2 class="fw-bold">Mejora tu negocio con Premium</h2>
        <p class="text-muted">Elige el plan que mejor se adapte a tu crecimiento.</p>
    </div>

    <div class="alert alert-primary d-flex align-items-center justify-content-between mb-5">
        <div>
            <strong>Plan Actual:</strong> <?php echo e($planActual['nombre']); ?>

            <span class="badge bg-primary ms-2"><?php echo e($planActual['max_productos']); ?> Productos</span>
        </div>
        <div class="text-end">
            <small class="d-block text-muted">Estado: Activo</small>
        </div>
    </div>

    <div class="row justify-content-center">
        <?php $__currentLoopData = $planes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div
                    class="card h-100 shadow-sm border-0 <?php echo e($plan['id'] == $planActual['id'] ? 'border border-primary border-3' : ''); ?>">

                    <?php if($plan['id'] == $planActual['id']): ?>
                        <div class="card-header bg-primary text-white text-center py-2">
                            TU PLAN ACTUAL
                        </div>
                    <?php endif; ?>

                    <div class="card-body text-center p-4">
                        <h4 class="card-title fw-bold"><?php echo e($plan['nombre']); ?></h4>
                        <h1 class="card-text display-5 fw-bold my-3">
                            $<?php echo e(number_format($plan['precio'], 2)); ?>

                            <small class="fs-6 text-muted">/mes</small>
                        </h1>

                        <ul class="list-unstyled my-4 text-start mx-auto" style="max-width: 200px;">
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <strong><?php echo e($plan['max_productos']); ?></strong> Productos
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <strong><?php echo e($plan['max_imagenes']); ?></strong> Fotos por producto
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                Soporte Técnico
                            </li>
                        </ul>

                        <?php if($plan['id'] == $planActual['id']): ?>
                            <button class="btn btn-secondary w-100" disabled>Plan Actual</button>
                        <?php else: ?>
                            <button type="button" class="btn btn-outline-primary w-100 fw-bold" data-bs-toggle="modal"
                                data-bs-target="#modalPago"
                                onclick="setPlanInfo('<?php echo e($plan['id']); ?>', '<?php echo e($plan['nombre']); ?>', '<?php echo e($plan['precio']); ?>')">
                                Seleccionar Plan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="modal fade" id="modalPago" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-mobile-alt me-2"></i> Pago por Transferencia</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/admin/planes/pagar" method="POST">

                        <input type="hidden" name="plan_id" id="inputPlanId">

                        <div class="alert alert-light border text-center mb-4">
                            <small class="text-muted text-uppercase">Estás pagando el plan</small>
                            <h4 class="fw-bold text-primary" id="modalPlanName"></h4>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold text-uppercase">Cuenta / Tarjeta
                                Destino</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="far fa-credit-card"></i></span>
                                <input type="text" class="form-control fw-bold" value="9205-0699-9293-3120" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold text-uppercase">Monto a Transferir
                                (CUP/USD)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">$</span>
                                <input type="text" name="monto" id="inputPlanPrice" class="form-control fw-bold" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold text-uppercase">Móvil a confirmar</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                <input type="number" name="telefono" class="form-control" placeholder="Ej: 55134705"
                                    required>
                            </div>
                            <div class="form-text">Número desde el cual realizarás la transferencia.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold text-uppercase">
                                <i class="fas fa-comment-alt me-1"></i> SMS de Confirmación (Transfermóvil)
                            </label>
                            <textarea name="mensaje_confirmacion" class="form-control" rows="3"
                                placeholder="Ej: Se ha realizado una transferencia de 500.00 CUP a la cuenta... Transacción: FT123456..."></textarea>
                            <div class="form-text">Copia y pega aquí el SMS que te envió Transfermóvil como comprobante.
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="mostrar_numero" id="chkMostrar" checked>
                            <label class="form-check-label small" for="chkMostrar">
                                El destinatario recibe mi número de móvil
                            </label>
                        </div>

                        <div class="d-grid gap-3">
                            <!--<button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                        <i class="fas fa-check-circle me-2"></i> PAGAR
                                    </button>-->
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-save me-2"></i> Reportar en Plataforma
                            </button>

                            <a href="#" id="btnWhatsapp" target="_blank" class="btn btn-success">
                                <i class="fab fa-whatsapp me-2"></i> Enviar SMS por WhatsApp
                            </a>
                        </div>
                    </form>
                </div>

                <div class="modal-footer bg-light justify-content-center">
                    <small class="text-muted text-center">
                        Al dar clic, confirmas que has realizado la transferencia real desde tu aplicación de banco.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setPlanInfo(id, nombre, precio) {
            // 1. Asignar ID al input oculto (CRÍTICO para la base de datos)
            document.getElementById('inputPlanId').value = id;

            // 2. Asignar Nombre visual
            document.getElementById('modalPlanName').innerText = nombre;

            // 3. Asignar Precio al input editable
            document.getElementById('inputPlanPrice').value = precio;
        }

        // Detectar cambios en el textarea del SMS
        document.querySelector('textarea[name="mensaje_confirmacion"]').addEventListener('input', function (e) {
            const sms = e.target.value;
            const miNumero = "5359089398"; // <--- PON TU NÚMERO DE SUPER ADMIN AQUÍ
            const texto = encodeURIComponent("Hola, envío comprobante de pago:\n\n" + sms);

            const link = "https://wa.me/" + miNumero + "?text=" + texto;
            document.getElementById('btnWhatsapp').href = link;
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/billing/index.blade.php ENDPATH**/ ?>