@extends('layouts.app')
@section('title', 'Editar Miembro')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Editar Rol de Miembro</h5>
            </div>
            <div class="card-body">
                <form action="/{{ $negocio['negocio_slug'] }}/admin/equipo/{{ $miembro['id'] }}/actualizar" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Usuario</label>
                        <input type="text" class="form-control" value="{{ $miembro['nombre'] }} ({{ $miembro['email'] }})" disabled>
                        <div class="form-text">No puedes cambiar el nombre o email, solo su rol en la tienda.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Rol Asignado</label>
                        <select name="rol" class="form-select">
                            <option value="vendedor" {{ $miembro['tipo'] == 'vendedor' ? 'selected' : '' }}>
                                Vendedor (Gestionar Productos/Pedidos)
                            </option>
                            <option value="admin_tienda" {{ $miembro['tipo'] == 'admin_tienda' ? 'selected' : '' }}>
                                Co-Administrador (Acceso Total)
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/{{ $negocio['negocio_slug'] }}/admin/equipo" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection