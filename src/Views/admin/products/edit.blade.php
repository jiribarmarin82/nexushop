@extends('layouts.app')
@section('title', 'Editar Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Editar Producto</h5>
                <span class="badge bg-dark">{{ $producto['nombre'] }}</span>
            </div>
            <div class="card-body p-4">
                
                <form action="/{{ $negocio['negocio_slug'] }}/admin/productos/{{ $producto['id'] }}/actualizar" 
                      method="POST" 
                      enctype="multipart/form-data">
                    
                    <h6 class="text-muted text-uppercase fw-bold mb-3">Información Básica</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nombre del Producto</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $producto['nombre'] }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Categoría</label>
                            <select name="categoria_id" class="form-select">
                                <option value="">-- Sin Categoría --</option>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat['id'] }}" {{ $producto['categoria_id'] == $cat['id'] ? 'selected' : '' }}>
                                        {{ $cat['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-success">Precio Venta ($)</label>
                            <input type="number" step="0.01" name="precio" class="form-control border-success" value="{{ $producto['precio'] }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold text-muted">Precio Anterior ($)</label>
                            <input type="number" step="0.01" name="precio_antiguo" class="form-control bg-light" 
                                   value="{{ $producto['precio_antiguo'] }}" placeholder="Opcional">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Stock Base</label>
                            <input type="number" name="stock" class="form-control" value="{{ $producto['stock'] }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Imagen</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*">
                            @if($producto['imagen'])
                                <div class="mt-2">
                                    <a href="/uploads/{{ $producto['imagen'] }}" target="_blank" class="small text-decoration-none">
                                        <i class="fas fa-image"></i> Ver actual
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ $producto['descripcion'] }}</textarea>
                    </div>

                    <hr>

                    <h6 class="text-muted text-uppercase fw-bold mb-3"><i class="fas fa-bullhorn me-2"></i> Afiliados</h6>
                    <div class="alert alert-warning border p-3">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="chkAfiliado" name="tiene_afiliado" value="1" 
                                   onchange="toggleAfiliado()" {{ $producto['tiene_afiliado'] ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="chkAfiliado">
                                ¿Permitir que otros vendan este producto por comisión?
                            </label>
                        </div>

                        <div id="bloqueComision" style="display: {{ $producto['tiene_afiliado'] ? 'block' : 'none' }};">
                            <label class="form-label fw-bold">Porcentaje de Comisión (%)</label>
                            <div class="input-group" style="max-width: 200px;">
                                <input type="number" step="0.1" name="porcentaje_afiliado" id="inputComision" class="form-control" 
                                       value="{{ $producto['porcentaje_afiliado'] }}" placeholder="Ej: 5">
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-text">
                                El afiliado ganará este porcentaje del precio de venta.
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted text-uppercase fw-bold m-0"><i class="fas fa-layer-group me-2"></i> Variantes</h6>
                        <button type="button" class="btn btn-sm btn-primary" onclick="agregarVariante()">
                            <i class="fas fa-plus-circle me-1"></i> Nueva Variante
                        </button>
                    </div>

                    <div class="table-responsive border rounded mb-4">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 25%">Nombre (Ej: Rojo XL)</th>
                                    <th style="width: 15%">Precio</th>
                                    <th style="width: 15%">Antes</th>
                                    <th style="width: 10%">Stock</th>
                                    <th style="width: 25%">Foto</th>
                                    <th style="width: 10%"></th>
                                </tr>
                            </thead>
                            <tbody id="contenedorVariantes">
                                @if(isset($producto['variantes']))
                                    @foreach($producto['variantes'] as $var)
                                        <tr id="fila-existente-{{ $var['id'] }}">
                                            <input type="hidden" name="existentes_id[]" value="{{ $var['id'] }}">
                                            
                                            <td>
                                                <input type="text" name="existentes_nombre[]" class="form-control form-control-sm" value="{{ $var['nombre'] }}" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="existentes_precio[]" class="form-control form-control-sm" value="{{ $var['precio'] }}" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="existentes_precio_antiguo[]" class="form-control form-control-sm text-muted" value="{{ $var['precio_antiguo'] }}">
                                            </td>
                                            <td>
                                                <input type="number" name="existentes_stock[]" class="form-control form-control-sm" value="{{ $var['stock'] }}" required>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($var['imagen'])
                                                        <img src="/uploads/{{ $var['imagen'] }}" width="30" height="30" class="me-2 rounded border">
                                                    @endif
                                                    <input type="file" name="existentes_imagen_{{ $var['id'] }}" class="form-control form-control-sm">
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-danger border-0" 
                                                        onclick="marcarBorrar({{ $var['id'] }})" title="Eliminar">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                
                                </tbody>
                        </table>
                    </div>

                    <div id="containerBorrados"></div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/{{ $negocio['negocio_slug'] }}/admin/productos" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-save me-2"></i> Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Toggle Afiliados
    function toggleAfiliado() {
        const chk = document.getElementById('chkAfiliado');
        const bloque = document.getElementById('bloqueComision');
        const input = document.getElementById('inputComision');
        
        if (chk.checked) {
            bloque.style.display = 'block';
            input.required = true;
        } else {
            bloque.style.display = 'none';
            input.required = false;
        }
    }

    // 2. Agregar Nueva Variante (Visual)
    function agregarVariante() {
        const contenedor = document.getElementById('contenedorVariantes');
        const fila = document.createElement('tr');
        
        // Nota: Usamos 'nuevas_nombre[]' para diferenciar de las existentes en el controlador
        fila.innerHTML = `
            <td>
                <input type="text" name="nuevas_nombre[]" class="form-control form-control-sm" placeholder="Nombre" required>
            </td>
            <td>
                <input type="number" step="0.01" name="nuevas_precio[]" class="form-control form-control-sm" placeholder="$" required>
            </td>
            <td>
                <input type="number" step="0.01" name="nuevas_precio_antiguo[]" class="form-control form-control-sm" placeholder="$">
            </td>
            <td>
                <input type="number" name="nuevas_stock[]" class="form-control form-control-sm" value="5" required>
            </td>
            <td>
                <input type="file" name="nuevas_imagen[]" class="form-control form-control-sm" accept="image/*">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('tr').remove()">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;
        contenedor.appendChild(fila);
    }

    // 3. Marcar Variante Existente para Borrar
    function marcarBorrar(id) {
        if(!confirm('¿Estás seguro de eliminar esta variante? Se borrará al guardar.')) return;

        // Ocultar la fila visualmente
        document.getElementById('fila-existente-' + id).style.display = 'none';

        // Agregar un input oculto para que el controlador sepa que hay que borrar este ID
        const container = document.getElementById('containerBorrados');
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'borrar_variantes_ids[]';
        input.value = id;
        container.appendChild(input);
    }
</script>
@endsection