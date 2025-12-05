@extends('layouts.website')

@section('title', $negocio['nombre'])

@section('content')

<style>
    /* Tarjeta del Producto */
    .product-card {
        transition: all 0.3s ease;
        border: 1px solid #f1f5f9; /* Borde muy sutil */
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
        border-color: transparent;
    }

    /* Contenedor de Imagen */
    .product-img-wrap {
        height: 250px; /* Más alto para que luzca */
        overflow: hidden;
        position: relative;
        background-color: #f8f9fa;
    }

    .product-img-wrap img {
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        width: 100%;
        height: 100%;
        object-fit: contain; /* O cover, según tus fotos */
        padding: 10px;
    }

    /* Zoom al hacer hover en la tarjeta */
    .product-card:hover .product-img-wrap img {
        transform: scale(1.08);
    }

    /* Badges Flotantes */
    .badge-float {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
        font-size: 0.75rem;
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .badge-stock {
        right: 12px;
        left: auto;
    }

    /* Título */
    .product-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.4;
        margin-bottom: 5px;
        display: -webkit-box;
        -webkit-line-clamp: 2; /* Limitar a 2 líneas */
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 44px; /* Altura fija para alineación */
    }
    
    .product-title:hover { color: #2563eb; }

    /* Precio */
    .price-tag { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
    .price-old { font-size: 0.9rem; text-decoration: line-through; color: #94a3b8; font-weight: 400; margin-left: 5px; }
</style>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="mb-4">
                <form action="/{{ $negocio['negocio_slug'] }}" method="GET">
                    @if(isset($_GET['categoria']))
                        <input type="hidden" name="categoria" value="{{ $_GET['categoria'] }}">
                    @endif

                    <div class="input-group">
                        <input type="search" name="q" class="form-control"
                            placeholder="Buscar en {{ $negocio['nombre'] }}..." value="{{ $_GET['q'] ?? '' }}">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>


            <div class="list-group shadow-sm sticky-top" style="top: 20px; z-index: 1;">
                <div class="list-group-item bg-light fw-bold text-uppercase small text-muted">
                    <i class="fas fa-list-ul me-2"></i> Categorías
                </div>
                <a href="/{{ $negocio['negocio_slug'] }}"
                    class="list-group-item list-group-item-action {{ !$categoriaActiva ? 'active' : '' }}">
                    Todas
                </a>
                @if(isset($categorias))
                    @foreach($categorias as $cat)
                        <a href="/{{ $negocio['negocio_slug'] }}?categoria={{ $cat['slug'] }}"
                            class="list-group-item list-group-item-action {{ $categoriaActiva == $cat['slug'] ? 'active' : '' }}">
                            {{ $cat['nombre'] }}
                        </a>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="col-md-9">

            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold">{{ $negocio['nombre'] }}</h1>
                <p class="lead text-muted">{{ $negocio['descripcion'] }}</p>
            </div>

            @if(isset($busquedaActiva) && $busquedaActiva)
                <div class="alert alert-info d-flex justify-content-between align-items-center mb-4">
                    <span><i class="fas fa-search me-2"></i> Resultados para:
                        <strong>"{{ $busquedaActiva }}"</strong></span>
                    <a href="/{{ $negocio['negocio_slug'] }}" class="btn btn-sm btn-outline-info">✕ Limpiar filtro</a>
                </div>
            @endif

            <div class="row g-4"> @if(count($productos) > 0)
                @foreach($productos as $prod)
                    <div class="col-md-6 col-lg-4 col-xl-3"> <div class="card product-card h-100 shadow-sm">
                            
                            <div class="product-img-wrap">
                                <a href="/{{ $negocio['negocio_slug'] }}/p/{{ $prod['slug'] }}">
                                    @if($prod['imagen'])
                                        <img id="img-producto-{{ $prod['id'] }}" 
                                             src="/uploads/{{ $prod['imagen'] }}" 
                                             alt="{{ $prod['nombre'] }}"
                                             data-original="/uploads/{{ $prod['imagen'] }}">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                                            <div class="text-center">
                                                <i class="fas fa-camera fa-2x mb-2 opacity-25"></i>
                                            </div>
                                        </div>
                                    @endif
                                </a>

                                @if($prod['precio_antiguo'] > $prod['precio'])
                                    @php $ahorro = round((($prod['precio_antiguo'] - $prod['precio']) / $prod['precio_antiguo']) * 100); @endphp
                                    <span class="badge bg-danger badge-float">-{{ $ahorro }}%</span>
                                @endif

                                @if($prod['stock'] <= 0)
                                    <span class="badge bg-dark badge-float badge-stock text-uppercase">Agotado</span>
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column p-3">
                                <a href="/{{ $negocio['negocio_slug'] }}/p/{{ $prod['slug'] }}" class="text-decoration-none">
                                    <h5 class="product-title" title="{{ $prod['nombre'] }}">{{ $prod['nombre'] }}</h5>
                                </a>

                                <div class="mb-3 d-flex align-items-center">
                                    <span class="price-tag text-primary">${{ number_format($prod['precio'], 2) }}</span>
                                    @if($prod['precio_antiguo'] > $prod['precio'])
                                        <span class="price-old">${{ number_format($prod['precio_antiguo'], 2) }}</span>
                                    @endif
                                </div>

                                <div class="mt-auto">
                                    
                                    @if($prod['stock'] > 0)
                                        <form action="/{{ $negocio['negocio_slug'] }}/carrito/add" method="POST">
                                            <input type="hidden" name="producto_id" value="{{ $prod['id'] }}">
                                            
                                            @if(isset($prod['variantes']) && count($prod['variantes']) > 0)
                                                <div class="mb-2">
                                                    <select name="variante_id" 
                                                            class="form-select form-select-sm border-0 bg-light text-secondary fw-bold" 
                                                            style="cursor: pointer;"
                                                            onchange="cambiarImagen(this, {{ $prod['id'] }})" 
                                                            required>
                                                        <option value="" data-imagen="">Elegir opción...</option>
                                                        @foreach($prod['variantes'] as $var)
                                                            <option value="{{ $var['id'] }}" 
                                                                    data-imagen="{{ $var['imagen'] ? '/uploads/'.$var['imagen'] : '' }}">
                                                                {{ $var['nombre'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif

                                            <button type="submit" class="btn btn-outline-primary w-100 fw-bold rounded-pill btn-sm py-2">
                                                Añadir al Carrito <i class="fas fa-plus ms-1"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-light w-100 rounded-pill text-muted btn-sm py-2" disabled>
                                            No disponible
                                        </button>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5">
                    <div class="text-muted opacity-50">
                        <i class="fas fa-box-open fa-4x mb-3"></i>
                        <h4>No hay productos aquí.</h4>
                    </div>
                </div>
            @endif
        </div>

        </div>
    </div>

    <script>
        function cambiarImagen(selectElement, productoId) {
            const opcion = selectElement.options[selectElement.selectedIndex];
            const nuevaImagen = opcion.getAttribute('data-imagen');
            const imgElement = document.getElementById('img-producto-' + productoId);

            if (imgElement) {
                // Efecto visual simple de opacidad
                imgElement.style.opacity = '0.5';

                setTimeout(() => {
                    if (nuevaImagen) {
                        imgElement.src = nuevaImagen;
                    } else {
                        const original = imgElement.getAttribute('data-original');
                        if (original) imgElement.src = original;
                    }
                    imgElement.style.opacity = '1';
                }, 150);
            }
        }
    </script>
@endsection