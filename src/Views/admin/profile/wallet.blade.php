@extends('layouts.app')
@section('title', 'Mi Billetera')

@section('content')
    <div class="mb-4">
        <h2><i class="fas fa-wallet text-success me-2"></i> Mis Ganancias</h2>
        <p class="text-muted">Ingresos generados por tus enlaces de afiliado.</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-success text-white shadow h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-hourglass-half me-2"></i> Saldo Pendiente</h5>
                    <h2 class="display-4 fw-bold">${{ number_format($saldoPendiente, 2) }}</h2>
                    <p class="mb-0">Dinero listo para cobrar.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-light border-success h-100">
                <div class="card-body">
                    <h5 class="card-title text-success"><i class="fas fa-check-circle me-2"></i> Total Pagado</h5>
                    <h2 class="display-4 fw-bold text-dark">${{ number_format($saldoPagado, 2) }}</h2>
                    <p class="text-muted mb-0">Dinero ya transferido a tu cuenta.</p>
                </div>
            </div>
        </div>
    </div>

    @if($saldoPendiente > 0)
        <div class="alert alert-info d-flex justify-content-between align-items-center mb-4">
            <span>Tienes <strong>${{ number_format($saldoPendiente, 2) }}</strong> disponibles para retirar.</span>
            <a href="https://wa.me/5350000000?text=Hola,%20soy%20{{ $_SESSION['user_name'] }}.%20Quiero%20solicitar%20el%20retiro%20de%20mis%20comisiones%20acumuladas%20(${{ $saldoPendiente }})."
                target="_blank" class="btn btn-primary btn-sm">
                <i class="fab fa-whatsapp me-2"></i> Solicitar Retiro
            </a>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white">Historial de Movimientos</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Tienda / Pedido</th>
                        <th>Monto Venta</th>
                        <th>Tu Comisión</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($comisiones as $com)
                        <tr>
                            <td>{{ date('d/m/Y', strtotime($com['created_at'])) }}</td>
                            <td>
                                <span class="d-block fw-bold">{{ $com['nombre_tienda'] }}</span>
                                <small class="text-muted">Pedido #{{ $com['pedido_id'] }}</small>
                            </td>
                            <td>${{ number_format($com['total_pedido'], 2) }}</td>
                            <td class="fw-bold text-success">
                                +${{ number_format($com['monto'], 2) }}

                                @if($com['porcentaje'] > 0)
                                    <span class="badge bg-light text-dark border ms-1">{{ $com['porcentaje'] }}%</span>
                                @else
                                    <!-- Si es 0 (compra mixta), mostramos un icono o texto -->
                                    <span class="badge bg-light text-muted border ms-1" title="Comisión calculada por producto">
                                        <i class="fas fa-calculator"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($com['estado'] == 'pendiente')
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @else
                                    <span class="badge bg-success">Pagado</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-search-dollar fa-2x mb-3 opacity-50"></i><br>
                                Aún no tienes comisiones. ¡Comparte tus enlaces!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection