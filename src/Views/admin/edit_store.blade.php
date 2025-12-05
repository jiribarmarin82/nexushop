@extends('layouts.app')
@section('title', 'Editar Tienda')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="fas fa-edit me-2"></i> Editar Tienda</h4>
                </div>
                <div class="card-body">
                    <form action="/admin/tiendas/{{ $tienda['id'] }}/actualizar" method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre del Negocio</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $tienda['nombre'] }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea name="descripcion" class="form-control"
                                rows="3">{{ $tienda['descripcion'] }}</textarea>
                        </div>

                        <div class="alert alert-info bg-light border-0">
                            <label class="form-label fw-bold text-primary">
                                <i class="fas fa-user-tie me-1"></i> Propietario (Dueño)
                            </label>
                            <input type="email" name="email_propietario" class="form-control" value="{{ $emailDueno }}"
                                placeholder="email@usuario.com" required>
                            <div class="form-text text-muted">
                                Si cambias este email, el acceso de administrador de la tienda se transferirá al nuevo
                                usuario inmediatamente.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Plan de Suscripción</label>
                            <select name="plan_id" class="form-select border-success">
                                @foreach($planes as $plan)
                                    <option value="{{ $plan['id'] }}" {{ $tienda['plan_id'] == $plan['id'] ? 'selected' : '' }}>
                                        {{ $plan['nombre'] }} - ${{ $plan['precio'] }}/mes (Max: {{ $plan['max_productos'] }}
                                        prod)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="/admin" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4">Guardar Cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection