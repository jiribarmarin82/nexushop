
<?php $__env->startSection('title', 'Finalizar Compra'); ?>

<?php $__env->startSection('content'); ?>

<?php
    // 1. Calcular Subtotal Puro (Sin envío ni descuentos)
    $subtotalPuro = 0;
    foreach ($items as $item) {
        $subtotalPuro += $item['precio'] * $item['cantidad'];
    }

    // 2. Calcular Descuento (Si existe cupón)
    $montoDescuento = 0;
    if (isset($cupon)) {
        if ($cupon['tipo'] == 'porcentaje') {
            $montoDescuento = ($subtotalPuro * $cupon['valor']) / 100;
        } else {
            $montoDescuento = $cupon['valor'];
        }
        // Evitar negativos
        if ($montoDescuento > $subtotalPuro) $montoDescuento = $subtotalPuro;
    }

    // 3. Base para Javascript (Subtotal menos descuento)
    // El JS solo sumará o no el envío sobre esta base.
    $baseParaJS = $subtotalPuro - $montoDescuento;
?>

<script>
    const COSTO_ENVIO = <?php echo e(floatval($negocio['costo_envio'])); ?>;
    const BASE_CALCULO = <?php echo e(floatval($baseParaJS)); ?>;
</script>

<div class="row">
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0"><i class="fas fa-truck text-primary me-2"></i> Datos de Entrega</h4>
            </div>
            <div class="card-body p-4">
                <form action="/<?php echo e($negocio['negocio_slug']); ?>/checkout/procesar" method="POST" id="checkoutForm">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">¿Cómo quieres recibir tu pedido?</label>
                        <div class="card p-3 bg-light border-0">
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="tipo_entrega" id="entregaDomicilio" value="domicilio" checked onchange="calcularTotal()">
                                <label class="form-check-label fw-bold cursor-pointer" for="entregaDomicilio">
                                    <i class="fas fa-motorcycle me-2 text-primary"></i> Envío a Domicilio
                                    <?php if($negocio['costo_envio'] > 0): ?>
                                        <span class="badge bg-primary ms-2">+$<?php echo e(number_format($negocio['costo_envio'], 2)); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success ms-2">Gratis</span>
                                    <?php endif; ?>
                                </label>
                                <div class="text-muted small ms-4">Te lo llevamos a la puerta de tu casa.</div>
                            </div>
                            
                            <?php if(isset($sucursales) && count($sucursales) > 0): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo_entrega" id="entregaTienda" value="recogida" onchange="calcularTotal()">
                                    <label class="form-check-label fw-bold cursor-pointer" for="entregaTienda">
                                        <i class="fas fa-store me-2 text-success"></i> Recoger en Tienda
                                    </label>
                                    <div class="text-muted small ms-4">Pasas a buscarlo por una de nuestras sedes (Gratis).</div>
                                </div>

                                <div id="bloqueSucursal" class="mt-3 ms-4" style="display: none;">
                                    <label class="form-label small fw-bold text-success">Selecciona dónde recogerás tu pedido:</label>
                                    <select name="sucursal_id" id="inputSucursal" class="form-select border-success">
                                        <option value="">-- Elige una Sede --</option>
                                        <?php $__currentLoopData = $sucursales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($suc['id']); ?>">
                                                <?php echo e($suc['provincia']); ?> - <?php echo e($suc['nombre']); ?> (<?php echo e($suc['direccion']); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div id="bloqueDireccion">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección de Entrega <span class="text-danger">*</span></label>
                            <input type="text" name="direccion" id="inputDireccion" class="form-control" placeholder="Calle, número, entrecalles..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ciudad / Reparto <span class="text-danger">*</span></label>
                            <input type="text" name="ciudad" id="inputCiudad" class="form-control" required>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Teléfono <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="text" name="telefono" class="form-control" placeholder="Ej: 5xxxxxxx" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Notas (Opcional)</label>
                            <textarea name="notas" class="form-control" rows="1" placeholder="Ej: Llamar antes..."></textarea>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmit" class="btn btn-success w-100 btn-lg mt-2 py-3 fw-bold shadow-sm">
                        Confirmar Pedido
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <label class="form-label fw-bold text-muted small"><i class="fas fa-tag me-1"></i> CÓDIGO DE DESCUENTO</label>
                
                <?php if(isset($cupon)): ?>
                    <div class="alert alert-success d-flex justify-content-between align-items-center p-2 mb-0 border-success">
                        <div>
                            <i class="fas fa-check-circle me-1"></i> <strong><?php echo e($cupon['codigo']); ?></strong>
                            <small class="d-block text-muted">Descuento aplicado</small>
                        </div>
                        <form action="/<?php echo e($negocio['negocio_slug']); ?>/checkout/quitar-cupon" method="POST" class="m-0">
                            <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none fw-bold">✕ Quitar</button>
                        </form>
                    </div>
                <?php else: ?>
                    <form action="/<?php echo e($negocio['negocio_slug']); ?>/checkout/aplicar-cupon" method="POST" class="input-group">
                        <input type="text" name="codigo_cupon" class="form-control text-uppercase" placeholder="Ej: VERANO10" required>
                        <button class="btn btn-outline-primary" type="submit">Aplicar</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="card bg-light border-0 shadow-sm sticky-top" style="top: 20px;">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-4">Resumen del Pedido</h5>
                
                <ul class="list-group list-group-flush bg-transparent mb-3 small">
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item bg-transparent d-flex justify-content-between lh-sm px-0 border-bottom">
                        <div>
                            <span class="fw-bold"><?php echo e($item['nombre']); ?></span>
                            <div class="text-muted">Cant: <?php echo e($item['cantidad']); ?></div>
                        </div>
                        <span class="text-muted">$<?php echo e(number_format($item['precio'] * $item['cantidad'], 2)); ?></span>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Subtotal</span>
                    <span>$<?php echo e(number_format($subtotalPuro, 2)); ?></span>
                </div>

                <?php if(isset($cupon)): ?>
                    <div class="d-flex justify-content-between mb-1 text-success">
                        <span>Descuento (<?php echo e($cupon['codigo']); ?>)</span>
                        <span>-$<?php echo e(number_format($montoDescuento, 2)); ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="d-flex justify-content-between mb-3 text-primary">
                    <span>Envío</span>
                    <span id="displayEnvio">$0.00</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="h5 mb-0">Total a Pagar</span>
                    <span class="h3 text-success fw-bold mb-0" id="displayTotal">
                        ...
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function calcularTotal() {
        const esDomicilio = document.getElementById('entregaDomicilio').checked;
        
        // Elementos del DOM
        const bloqueDir = document.getElementById('bloqueDireccion');
        const bloqueSuc = document.getElementById('bloqueSucursal');
        
        const inputDir = document.getElementById('inputDireccion');
        const inputCiu = document.getElementById('inputCiudad');
        const inputSuc = document.getElementById('inputSucursal');

        const displayEnvio = document.getElementById('displayEnvio');
        const displayTotal = document.getElementById('displayTotal');
        const btnSubmit = document.getElementById('btnSubmit');

        let totalFinal = BASE_CALCULO; // (Subtotal - Descuento)

        if (esDomicilio) {
            // -- MODO DOMICILIO --
            bloqueDir.style.display = 'block';
            if(bloqueSuc) bloqueSuc.style.display = 'none';
            
            // Validaciones
            inputDir.required = true;
            inputCiu.required = true;
            if(inputSuc) inputSuc.required = false;

            // Sumar Envío
            totalFinal += COSTO_ENVIO;
            displayEnvio.innerText = "+$" + COSTO_ENVIO.toFixed(2);
            
        } else {
            // -- MODO RECOGIDA --
            bloqueDir.style.display = 'none';
            if(bloqueSuc) bloqueSuc.style.display = 'block';
            
            // Validaciones
            inputDir.required = false;
            inputCiu.required = false;
            if(inputSuc) inputSuc.required = true; // Obligatorio elegir sede

            // Envío Gratis
            displayEnvio.innerText = "$0.00";
        }

        // Actualizar Textos
        displayTotal.innerText = "$" + totalFinal.toFixed(2);
        btnSubmit.innerText = "Pagar $" + totalFinal.toFixed(2);
    }

    // Inicializar al cargar la página
    document.addEventListener('DOMContentLoaded', calcularTotal);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.website', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/negocio/checkout.blade.php ENDPATH**/ ?>