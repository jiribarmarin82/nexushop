@extends('layouts.app')
@section('title', 'Resultados para: ' . $busqueda)

@section('content')
<div class="mb-4">
    <h3><i class="fas fa-search text-primary me-2"></i> Resultados para: "<strong>{{ $busqueda }}</strong>"</h3>
    <p class="text-muted">{{ count($resultados) }} productos encontrados en nuestra plataforma.</p>
</div>

<div class="row">
    @forelse($resultados as $prod)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0 transition-card">
                
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <a href="/{{ $prod['negocio_slug'] }}" class="text-decoration-none text-muted small">
                        <i class="fas fa-store me-1"></i> {{ $prod['nombre_tienda'] }}
                    </a>
                </div>

                <div class="position-relative d-flex align-items-center justify-content-center bg-light mt-2" 
                     style="height: 180px; overflow:hidden;">
                    <a href="/{{ $prod['negocio_slug'] }}/p/{{ $prod['slug'] }}" class="d-block w-100 h-100">
                        @if($prod['imagen'])
                            <img src="/uploads/{{ $prod['imagen'] }}" class="w-100 h-100" style="object-fit:contain;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                <i class="fas fa-camera fa-2x"></i>
                            </div>
                        @endif
                    </a>
                </div>

                <div class="card-body">
                    <h6 class="card-title text-truncate">
                        <a href="/{{ $prod['negocio_slug'] }}/p/{{ $prod['slug'] }}" class="text-dark text-decoration-none">
                            {{ $prod['nombre'] }}
                        </a>
                    </h6>
                    <h5 class="text-primary fw-bold">${{ number_format($prod['precio'], 2) }}</h5>
                    
                    <div class="d-grid mt-3">
                        <a href="/{{ $prod['negocio_slug'] }}/p/{{ $prod['slug'] }}" class="btn btn-outline-primary btn-sm">
                            Ver Producto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="fas fa-search fa-4x mb-3 text-secondary opacity-50"></i>
                <h4>No encontramos nada globalmente.</h4>
                <p>Intenta con otra palabra o navega por las tiendas.</p>
                <a href="/" class="btn btn-primary mt-3">Ver todas las tiendas</a>
            </div>
        </div>
    @endforelse
</div>
@endsection