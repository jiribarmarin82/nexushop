@extends('layouts.app')
@section('title', 'Gestión de Pedidos')

@section('content')
<div class="mb-4">
    <h2>Pedidos Recibidos</h2>
    <p class="text-muted">Administra las ventas de {{ $negocio['nombre'] }}</p>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>#ID</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedidos as $p)
                <tr>
                    <td>{{ $p['id'] }}</td>
                    <td>{{ date('d/m/Y H:i', strtotime($p['created_at'])) }}</td>
                    <td>{{ $p['cliente_nombre'] }}</td>
                    <td>
                        @if($p['estado'] == 'pendiente') <span class="badge bg-warning text-dark">Pendiente</span>
                        @elseif($p['estado'] == 'pagado') <span class="badge bg-info">Pagado</span>
                        @elseif($p['estado'] == 'enviado') <span class="badge bg-primary">Enviado</span>
                        @elseif($p['estado'] == 'entregado') <span class="badge bg-success">Entregado</span>
                        @else <span class="badge bg-secondary">{{ $p['estado'] }}</span>
                        @endif
                    </td>
                    <td class="fw-bold">${{ number_format($p['total'], 2) }}</td>
                    <td>
                        <a href="/{{ $negocio['negocio_slug'] }}/admin/pedidos/{{ $p['id'] }}" class="btn btn-sm btn-outline-primary">
                            Ver Detalle
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection