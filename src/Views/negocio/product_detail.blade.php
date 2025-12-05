@extends('layouts.website')

<!-- META TAGS (Vital para que al compartir salga la foto y el título) -->
@section('meta_tags')
    @php
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $domainName = $_SERVER['HTTP_HOST'];
        
        $imageUrl = $prod['imagen'] 
            ? $protocol . $domainName . '/uploads/' . $prod['imagen'] 
            : $protocol . $domainName . '/assets/img/default-product.png';
            
        // Construimos la URL Base
        $currentUrl = $protocol . $domainName . $_SERVER['REQUEST_URI'];

        // SI EL USUARIO ESTÁ LOGUEADO, LE PONEMOS SU REF AUTOMÁTICAMENTE
        if (isset($_SESSION['codigo_afiliado'])) {
            // Verificamos si ya tiene parametros (?)
            $currentUrl .= (strpos($currentUrl, '?') !== false ? '&' : '?') . 'ref=' . $_SESSION['codigo_afiliado'];
        }
        
        $shareText = urlencode("¡Mira este producto en " . $negocio['nombre'] . "! " . $prod['nombre']);
        $shareUrlEncoded = urlencode($currentUrl);
    @endphp

    <meta property="og:site_name" content="{{ $negocio['nombre'] }}">
    <meta property="og:title" content="{{ $prod['nombre'] }} - ${{ number_format($prod['precio'], 2) }}">
    <meta property="og:description" content="{{ mb_substr($prod['descripcion'], 0, 150) }}... ¡Compra ahora!">
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta property="og:url" content="{{ $currentUrl }}">
    <meta property="og:type" content="product">
@endsection

@section('title', $prod['nombre'] . ' - ' . $negocio['nombre'])

@section('content')
<style>
    /* ZOOM IMAGEN */
    .zoom-container {
        width: 100%; height: 450px; overflow: hidden; position: relative;
        cursor: zoom-in; background-color: #f8f9fa; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; border: 1px solid #eee;
    }
    .zoom-img {
        width: 100%; height: 100%; object-fit: contain; transition: transform 0.1s ease-out;
        transform-origin: center center; backface-visibility: hidden;
    }
    @media (min-width: 768px) { .zoom-container:hover .zoom-img { transform: scale(1.8); } }

    /* BOTONES REDES SOCIALES */
    .btn-social { color: white !important; border: none; transition: transform 0.2s; }
    .btn-social:hover { transform: translateY(-3px); opacity: 0.9; }
    
    .bg-whatsapp { background-color: #25D366; }
    .bg-facebook { background-color: #1877F2; }
    .bg-telegram { background-color: #0088cc; }
    .bg-instagram { 
        background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); 
    }
</style>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/{{ $negocio['negocio_slug'] }}" class="text-decoration-none">Inicio</a></li>
            <li class="breadcrumb-item active text-muted" aria-current="page">{{ $prod['nombre'] }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- COLUMNA IZQUIERDA -->
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="zoom-container shadow-sm" id="zoomBox">
                @if($prod['imagen'])
                    <img id="mainImage" src="/uploads/{{ $prod['imagen'] }}" class="zoom-img" 
                         alt="{{ $prod['nombre'] }}" data-original="/uploads/{{ $prod['imagen'] }}">
                @else
                    <div class="text-muted text-center"><i class="fas fa-camera fa-4x mb-3 text-secondary opacity-25"></i><br>Sin Imagen</div>
                @endif
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="col-lg-6 ps-lg-5">
            <h1 class="fw-bold mb-2 text-dark display-6">{{ $prod['nombre'] }}</h1>
            
            <!-- PRECIOS -->
            <div class="mb-4 d-flex align-items-center gap-3">
                <h2 class="text-primary fw-bold mb-0" id="displayPrice">${{ number_format($prod['precio'], 2) }}</h2>
                @if($prod['precio_antiguo'] > $prod['precio'])
                    <span class="text-decoration-line-through text-muted fs-5">${{ number_format($prod['precio_antiguo'], 2) }}</span>
                    <span class="badge bg-danger rounded-pill">OFERTA</span>
                @endif
            </div>

            <p class="text-muted mb-4 lead" style="font-size: 1.1rem; line-height: 1.6;">{{ $prod['descripcion'] }}</p>

            <hr class="my-4 border-secondary opacity-10">

            <form action="/{{ $negocio['negocio_slug'] }}/carrito/add" method="POST">
                <input type="hidden" name="producto_id" value="{{ $prod['id'] }}">

                <!-- SELECTOR VARIANTES -->
                @if(isset($prod['variantes']) && count($prod['variantes']) > 0)
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold text-dark mb-2"><i class="fas fa-layer-group me-2"></i>Elige una opción:</label>
                        <select name="variante_id" class="form-select form-select-lg border-secondary fw-bold text-dark" onchange="updateProductDetails(this)" required style="cursor: pointer;">
                            <option value="" data-price="{{ $prod['precio'] }}" data-image="" selected disabled>Seleccionar...</option>
                            @foreach($prod['variantes'] as $var)
                                <option value="{{ $var['id'] }}" data-price="{{ $var['precio'] }}" data-image="{{ $var['imagen'] ? '/uploads/'.$var['imagen'] : '' }}">
                                    {{ $var['nombre'] }} - ${{ number_format($var['precio'], 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="mb-4">
                        @if($prod['stock'] > 0)
                            <span class="badge bg-success bg-opacity-10 text-success p-2 fs-6 border border-success"><i class="fas fa-check-circle me-1"></i> Stock: {{ $prod['stock'] }}</span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger p-2 fs-6 border border-danger"><i class="fas fa-times-circle me-1"></i> Agotado</span>
                        @endif
                    </div>
                @endif

                <!-- BOTÓN COMPRAR -->
                <div class="d-grid gap-2 mb-4">
                    @if($prod['stock'] > 0)
                        <button type="submit" class="btn btn-primary btn-lg shadow fw-bold py-3 rounded-pill">
                            <i class="fas fa-shopping-bag me-2"></i> AGREGAR AL CARRITO
                        </button>
                    @else
                        <button class="btn btn-secondary btn-lg py-3 rounded-pill" disabled>NO DISPONIBLE</button>
                    @endif
                </div>
            </form>

            <!-- SECCIÓN COMPARTIR EN REDES -->
            <div class="mt-4">
                <p class="small fw-bold text-muted text-uppercase mb-2">Compartir este producto</p>
                <div class="d-flex gap-2">
                    <!-- WhatsApp -->
                    <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrlEncoded }}" target="_blank" class="btn btn-social bg-whatsapp rounded-circle" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;" title="Compartir en WhatsApp">
                        <i class="fab fa-whatsapp fa-lg"></i>
                    </a>
                    
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrlEncoded }}" target="_blank" class="btn btn-social bg-facebook rounded-circle" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;" title="Compartir en Facebook">
                        <i class="fab fa-facebook-f fa-lg"></i>
                    </a>

                    <!-- Telegram -->
                    <a href="https://t.me/share/url?url={{ $shareUrlEncoded }}&text={{ $shareText }}" target="_blank" class="btn btn-social bg-telegram rounded-circle" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;" title="Compartir en Telegram">
                        <i class="fab fa-telegram-plane fa-lg"></i>
                    </a>

                    <!-- Instagram (Copiar Link) -->
                    <button onclick="copyToClipboard('{{ $currentUrl }}')" class="btn btn-social bg-instagram rounded-circle" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;" title="Copiar enlace para Instagram">
                        <i class="fab fa-instagram fa-lg"></i>
                    </button>
                </div>
            </div>

            <!-- CAJA DE AFILIADOS (Si aplica) -->
            @if(isset($_SESSION['user_id']) && $prod['tiene_afiliado'] == 1)
                <div class="mt-4 p-3 bg-warning bg-opacity-10 rounded border border-warning border-opacity-50">
                    <small class="text-dark fw-bold"><i class="fas fa-star me-1"></i> Enlace de Afiliado Activo</small>
                    <div class="input-group input-group-sm mt-1">
                        <input type="text" class="form-control bg-white" value="{{ $currentUrl }}" readonly>
                        <button class="btn btn-dark" onclick="copyToClipboard('{{ $currentUrl }}')">Copiar</button>
                    </div>
                    <small class="text-muted" style="font-size: 0.7rem;">Al compartir los botones de arriba, tu código ya va incluido.</small>
                </div>
            @endif

        </div>
    </div>
</div>

<!-- SCRIPTS -->
<script>
    // 1. ZOOM
    const zoomContainer = document.getElementById('zoomBox');
    const zoomImg = document.getElementById('mainImage');
    if (zoomContainer && zoomImg) {
        zoomContainer.addEventListener('mousemove', function(e) {
            const { left, top, width, height } = zoomContainer.getBoundingClientRect();
            const x = ((e.clientX - left) / width) * 100;
            const y = ((e.clientY - top) / height) * 100;
            zoomImg.style.transformOrigin = `${x}% ${y}%`;
        });
    }

    // 2. VARIANTES
    function updateProductDetails(select) {
        const option = select.options[select.selectedIndex];
        const newPrice = option.getAttribute('data-price');
        const newImage = option.getAttribute('data-image');
        
        if (newPrice) document.getElementById('displayPrice').innerText = '$' + parseFloat(newPrice).toFixed(2);
        
        if (zoomImg) {
            zoomImg.style.opacity = '0.5';
            setTimeout(() => {
                if (newImage) zoomImg.src = newImage;
                else zoomImg.src = zoomImg.getAttribute('data-original');
                zoomImg.style.opacity = '1';
            }, 150);
        }
    }

    // 3. COPIAR PORTAPAPELES
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('¡Enlace copiado! Pégalo en tu historia de Instagram o red social.');
        }, function(err) {
            console.error('Error al copiar: ', err);
        });
    }
</script>
@endsection