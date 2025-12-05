
<?php $__env->startSection('title', 'Dashboard - ' . $negocio['nombre']); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Panel de Control</h2>
        <div class="btn-group">
            <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/pedidos" class="btn btn-outline-primary">Ver Pedidos</a>
            <a href="/<?php echo e($negocio['negocio_slug']); ?>/admin/productos" class="btn btn-outline-success">Ver Productos</a>
        </div>
    </div>

    <div class="card mb-4 border-primary">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0 text-primary"><i class="fas fa-crown me-2"></i> Plan Actual: <?php echo e($negocio['plan_nombre']); ?>

                </h5>
                <small class="text-muted">Tienes acceso a <?php echo e($negocio['max_productos']); ?> productos.</small>
            </div>
            <?php
                // Calcular porcentaje (necesitas pasar $totalProductos desde el controlador también, o usar $totalIngresos/Pedidos como referencia visual)
                // Por simplicidad, asumamos que en TenantDashboardController pasas 'totalProductosReales'
                // O hacemos una query rápida en el controlador
            ?>
            <div class="text-end">
                <a href="#" class="btn btn-sm btn-success">Mejorar Plan</a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3 h-100">
                <div class="card-header">Ingresos Totales</div>
                <div class="card-body">
                    <h1 class="card-title">$<?php echo e(number_format($totalIngresos, 2)); ?></h1>
                    <p class="card-text">Ventas acumuladas (aprobadas).</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3 h-100">
                <div class="card-header">Total Pedidos</div>
                <div class="card-body">
                    <h1 class="card-title"><?php echo e($totalPedidos); ?></h1>
                    <p class="card-text">Órdenes recibidas.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white font-weight-bold">Ventas últimos 7 días</div>
                <div class="card-body">
                    <canvas id="chartVentas"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white font-weight-bold">Top Productos</div>
                <div class="card-body">
                    <canvas id="chartProductos"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxVentas = document.getElementById('chartVentas').getContext('2d');
        new Chart(ctxVentas, {
            type: 'bar',
            data: {
                labels: <?php echo $labelsDias; ?>,
                datasets: [{
                    label: 'Ventas ($)',
                    data: <?php echo $dataVentas; ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                }]
            }
        });

        const ctxProd = document.getElementById('chartProductos').getContext('2d');
        new Chart(ctxProd, {
            type: 'doughnut',
            data: {
                labels: <?php echo $labelsProductos; ?>,
                datasets: [{
                    data: <?php echo $dataProductos; ?>,
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
                }]
            }
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\@PROYECTOS\PHP\ventamixa\src\Views/admin/tenant_dashboard.blade.php ENDPATH**/ ?>