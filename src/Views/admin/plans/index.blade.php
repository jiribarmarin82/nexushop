@extends('layouts.app')
@section('title', 'Gestión de Planes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-gem text-warning me-2"></i> Planes de Suscripción</h2>
    </div>

<div class="row">
    @foreach($planes as $plan)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-dark text-white text-center py-3">
                <h4 class="mb-0">{{ $plan['nombre'] }}</h4>
            </div>
            <div class="card-body text-center">
                <h2 class="display-4 fw-bold">${{ number_format($plan['precio'], 2) }}</h2>
                <span class="text-muted">/ mes</span>
                
                <hr>
                
                <ul class="list-unstyled mb-4">
                    <li class="mb-2">
                        <i class="fas fa-box text-primary me-2"></i> 
                        <strong>{{ $plan['max_productos'] }}</strong> Productos
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-images text-info me-2"></i> 
                        <strong>{{ $plan['max_imagenes'] }}</strong> Img/Prod
                    </li>
                    <li class="text-muted mt-3 small">
                        Activo en {{ $plan['total_tiendas'] }} tiendas
                    </li>
                </ul>

                <a href="/admin/planes/{{ $plan['id'] }}/editar" class="btn btn-outline-primary w-100">
                    <i class="fas fa-edit me-1"></i> Editar Plan
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection