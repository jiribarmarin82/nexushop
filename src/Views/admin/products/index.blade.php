@extends('layouts.app')
@section('title', 'Gestionar Productos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Productos de {{ $negocio['nombre'] }}</h2>
        <a href="/{{ $negocio['negocio_slug'] }}/admin/productos/crear" class="btn btn-primary">
            + Nuevo Producto
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th class="text-end pe-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $prod)
                        <tr>
                            <td class="ps-3">
                                @if($prod['imagen'])
                                    <img src="/uploads/{{ $prod['imagen'] }}" width="50" height="50" style="object-fit:cover"
                                        class="rounded">
                                @else
                                    <span class="text-muted small">Sin foto</span>
                                @endif
                            </td>
                            <td class="align-middle fw-bold">{{ $prod['nombre'] }}</td>
                            <td class="align-middle text-success">${{ number_format($prod['precio'], 2) }}</td>
                            <td class="align-middle">{{ $prod['stock'] }}</td>
                            <td class="align-middle text-end pe-3">
                                <a href="/{{ $negocio['negocio_slug'] }}/admin/productos/{{ $prod['id'] }}/editar"
                                    class="btn btn-sm btn-outline-primary">
                                    Editar
                                </a>

                                <form action="/{{ $negocio['negocio_slug'] }}/admin/productos/{{ $prod['id'] }}/borrar"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('¿Estás seguro de eliminar este producto?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No hay productos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection