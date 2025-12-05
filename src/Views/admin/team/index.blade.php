@extends('layouts.app')
@section('title', 'Gestión de Equipo')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Equipo de Trabajo</h2>
        <a href="/{{ $negocio['negocio_slug'] }}/admin/equipo/agregar" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i> Agregar Miembro
        </a>
    </div>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Fecha Ingreso</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($miembros as $m)
                    <tr>
                        <td class="fw-bold">{{ $m['nombre'] }}</td>
                        <td>{{ $m['email'] }}</td>
                        <td>
                            @if($m['tipo'] == 'admin_tienda')
                                <span class="badge bg-warning text-dark"><i class="fas fa-crown me-1"></i> Dueño/Admin</span>
                            @elseif($m['tipo'] == 'vendedor')
                                <span class="badge bg-info text-dark"><i class="fas fa-tag me-1"></i> Vendedor</span>
                            @else
                                <span class="badge bg-secondary">Cliente</span>
                            @endif
                        </td>
                        <td>{{ date('d/m/Y', strtotime($m['fecha_ingreso'])) }}</td>

                        <td class="text-end">

                            @if($m['id'] != $_SESSION['user_id'])
                                <a href="/{{ $negocio['negocio_slug'] }}/admin/equipo/{{ $m['id'] }}/editar"
                                    class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="/{{ $negocio['negocio_slug'] }}/admin/equipo/{{ $m['id'] }}/borrar" method="POST"
                                    class="d-inline" onsubmit="return confirm('¿Quitar acceso?');">
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">Tú</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection