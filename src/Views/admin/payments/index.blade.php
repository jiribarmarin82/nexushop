@extends('layouts.app')
@section('title', 'Gestión de Pagos')

@section('content')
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
                @forelse($pagos as $pago)
                <tr>
                    <td>{{ date('d/m/Y H:i', strtotime($pago['fecha_reporte'])) }}</td>
                    <td>
                        <a href="/{{ $pago['negocio_slug'] }}" target="_blank" class="text-decoration-none fw-bold">
                            {{ $pago['nombre_tienda'] }} <i class="fas fa-external-link-alt small"></i>
                        </a>
                    </td>
                    <td><span class="badge bg-primary">{{ $pago['nombre_plan'] }}</span></td>
                    <td class="fw-bold text-success">${{ number_format($pago['monto'], 2) }}</td>
                    <td>
                        <div class="d-flex flex-column align-items-start">
                            <span class="badge bg-light text-dark border border-secondary fs-6 mb-1">
                                <i class="fas fa-mobile-alt me-1"></i> {{ $pago['telefono_confirmar'] }}
                            </span>
                            
                            @if(!empty($pago['mensaje_confirmacion']))
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" 
                                        data-bs-toggle="popover" 
                                        data-bs-trigger="focus" 
                                        title="Comprobante SMS" 
                                        data-bs-content="{{ $pago['mensaje_confirmacion'] }}">
                                    <i class="far fa-comment-dots"></i> Leer SMS
                                </button>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($pago['estado'] == 'pendiente')
                            <span class="badge bg-warning text-dark">Pendiente</span>
                        @elseif($pago['estado'] == 'aprobado')
                            <span class="badge bg-success">Aprobado</span>
                        @else
                            <span class="badge bg-danger">Rechazado</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($pago['estado'] == 'pendiente')
                            <form action="/admin/pagos/{{ $pago['id'] }}/aprobar" method="POST" class="d-inline" onsubmit="return confirm('¿Confirmas que recibiste el dinero?');">
                                <button class="btn btn-sm btn-success" title="Confirmar y Activar Plan">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>

                            <form action="/admin/pagos/{{ $pago['id'] }}/rechazar" method="POST" class="d-inline" onsubmit="return confirm('¿Rechazar este pago?');">
                                <button class="btn btn-sm btn-outline-danger" title="Rechazar">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-muted small">Procesado</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">No hay pagos reportados aún.</td>
                </tr>
                @endforelse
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
@endsection