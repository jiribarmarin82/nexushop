@extends('layouts.app')
@section('title', 'Editar Usuario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Editar Usuario #{{ $usuario['id'] }}</h5>
            </div>
            <div class="card-body">
                <form action="/admin/usuarios/{{ $usuario['id'] }}/actualizar" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="{{ $usuario['nombre'] }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email (Login)</label>
                        <input type="email" name="email" class="form-control" value="{{ $usuario['email'] }}" required>
                    </div>

                    <hr>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-key me-1"></i> <strong>Zona de Seguridad</strong><br>
                        Solo escribe aquí si el usuario te pidió restablecer su contraseña. Si lo dejas en blanco, no cambiará.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="Dejar vacío para no cambiar">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="/admin/usuarios" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-1"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection