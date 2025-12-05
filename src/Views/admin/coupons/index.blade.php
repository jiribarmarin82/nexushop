@extends('layouts.app')
@section('title', 'Cupones de Descuento')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-ticket-alt text-primary me-2"></i> Mis Cupones</h2>
    <a href="/{{ $negocio['negocio_slug'] }}/admin/cupones/crear" class="btn btn-primary">
        + Crear Cupón
    </a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="bg-light">
            <tr>
                <th>Código</th>
                <th>Descuento</th>
                <th>Usos Restantes</th>
                <th>Estado</th>
                <th class="text-end">Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cupones as $c)
            <tr>
                <td>
                    <span class="badge bg-dark fs-6 font-monospace">{{ $c['codigo'] }}</span>
                </td>
                <td class="fw-bold text-success">
                    @if($c['tipo'] == 'porcentaje')
                        -{{ intval($c['valor']) }}%
                    @else
                        -${{ number_format($c['valor'], 2) }}
                    @endif
                </td>
                <td>{{ $c['usos_restantes'] }}</td>
                <td>
                    @if($c['usos_restantes'] > 0)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Agotado</span>
                    @endif
                </td>
                <td class="text-end">
                    <form action="/{{ $negocio['negocio_slug'] }}/admin/cupones/{{ $c['id'] }}/borrar" method="POST" onsubmit="return confirm('¿Borrar este cupón?');">
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-4 text-muted">No has creado cupones aún.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection