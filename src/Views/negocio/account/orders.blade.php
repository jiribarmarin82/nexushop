@extends('layouts.app')
@section('title', 'Mis Pedidos')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="list-group mb-4">
            <a href="#" class="list-group-item list-group-item-action active">Mis Pedidos</a>
            <a href="#" class="list-group-item list-group-item-action">Mi Perfil</a>
            <a href="/{{ $negocio['negocio_slug'] }}/logout" class="list-group-item list-group-item-action text-danger">Cerrar Sesión</a>
        </div>
    </div>
    
    <div class="col-md-9">
        <h3>Historial de Compras</h3>
        @if(count($pedidos) > 0)
            <div class="card shadow-sm">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th># Pedido</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedidos as $p)
                        <tr>
                            <td>#{{ $p['id'] }}</td>
                            <td>{{ date('d/m/Y', strtotime($p['created_at'])) }}</td>
                            <td class="fw-bold">${{ number_format($p['total'], 2) }}</td>
                            <td>
                                @if($p['estado'] == 'pendiente') <span class="badge bg-warning text-dark">Pendiente</span>
                                @elseif($p['estado'] == 'enviado') <span class="badge bg-primary">En Camino</span>
                                @elseif($p['estado'] == 'entregado') <span class="badge bg-success">Entregado</span>
                                @else <span class="badge bg-secondary">{{ $p['estado'] }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="/{{ $negocio['negocio_slug'] }}/mi-cuenta/pedidos/{{ $p['id'] }}" class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">Aún no has realizado compras en esta tienda.</div>
        @endif
    </div>
</div>
@endsection