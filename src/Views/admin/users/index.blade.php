@extends('layouts.app')
@section('title', 'Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users text-primary"></i> Usuarios Registrados</h2>
    
    <form action="/admin/usuarios" method="GET" class="d-flex">
        <input type="search" name="q" class="form-control me-2" placeholder="Nombre o Email..." value="{{ $busqueda }}">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
    </form>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="bg-dark text-white">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol Global</th>
                <th>Registro</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $user)
            <tr>
                <td>{{ $user['id'] }}</td>
                <td class="fw-bold">{{ $user['nombre'] }}</td>
                <td>{{ $user['email'] }}</td>
                <td>
                    @if($user['es_admin_global'])
                        <span class="badge bg-danger">SUPER ADMIN</span>
                    @else
                        <span class="badge bg-secondary">Usuario</span>
                    @endif
                </td>
                <td>{{ date('d/m/Y', strtotime($user['created_at'])) }}</td>
                <td>
                    <a href="/admin/usuarios/{{ $user['id'] }}/editar" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection