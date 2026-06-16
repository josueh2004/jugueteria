@extends('master')

@section('title', 'Crear Cliente')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">➕ Crear Nuevo Cliente</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('clientes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" class="form-control" required></div>
                    <div class="mb-3"><label>RFC</label><input type="text" name="rfc" class="form-control" required></div>
                    <div class="mb-3"><label>Dirección</label><textarea name="direccion" class="form-control" required></textarea></div>
                    <div class="mb-3"><label>Teléfono</label><input type="text" name="telefono" class="form-control" required></div>
                    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection