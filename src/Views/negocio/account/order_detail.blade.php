@extends('layouts.app')
@section('title', 'Pedido #' . $pedido['id'])

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Pedido #{{ $pedido['id'] }}</h3>
    <a href="/{{ $negocio['negocio_slug'] }}/mi-cuenta/pedidos" class="btn btn-outline-secondary">← Volver</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title text-success">Estado: {{ ucfirst($pedido['estado']) }}</h5>
        <hr>
        <ul class="list-group list-group-flush">
            @foreach($items as $item)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $item['cantidad'] }}x {{ $item['nombre_producto'] }}</span>
                <span>${{ number_format($item['cantidad'] * $item['precio_unit'], 2) }}</span>
            </li>
            @endforeach
            <li class="list-group-item bg-light d-flex justify-content-between fw-bold">
                <span>Total Pagado</span>
                <span>${{ number_format($pedido['total'], 2) }}</span>
            </li>
        </ul>
    </div>
</div>
@endsection