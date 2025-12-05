@extends('layouts.app')
@section('title', 'Sucursales')

@section('content')
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Nueva Sucursal / Punto de Recogida</div>
                <div class="card-body">
                    <form action="/{{ $negocio['negocio_slug'] }}/admin/sucursales/guardar" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Identificativo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: Tienda Vedado" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Provincia / Estado</label>
                            <select name="provincia" class="form-select" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($provincias as $prov)
                                    <option value="{{ $prov['nombre'] }}">{{ $prov['nombre'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección Exacta</label>
                            <textarea name="direccion" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono de la Sede</label>
                            <input type="text" name="telefono" class="form-control" placeholder="+53...">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Agregar Sede</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">Mis Sucursales</div>
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Ubicación</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sucursales as $suc)
                            <tr>
                                <td>
                                    <strong>{{ $suc['nombre'] }}</strong><br>
                                    <small class="text-muted">{{ $suc['telefono'] }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $suc['provincia'] }}</span><br>
                                    <small>{{ $suc['direccion'] }}</small>
                                </td>
                                <td class="text-end">
                                    <form action="/{{ $negocio['negocio_slug'] }}/admin/sucursales/{{ $suc['id'] }}/borrar"
                                        method="POST" onsubmit="return confirm('¿Borrar?');">
                                        <button class="btn btn-sm btn-outline-danger">&times;</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">No hay sucursales registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection