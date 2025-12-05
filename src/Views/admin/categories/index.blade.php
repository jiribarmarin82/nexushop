@extends('layouts.app')
@section('title', 'Categorías')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Nueva Categoría</div>
            <div class="card-body">
                <form action="/{{ $negocio['negocio_slug'] }}/admin/categorias/guardar" method="POST">
                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Listado</div>
            <ul class="list-group list-group-flush">
                @foreach($categorias as $cat)
                    <li class="list-group-item">{{ $cat['nombre'] }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection