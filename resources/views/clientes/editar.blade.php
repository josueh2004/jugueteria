@extends('master')

@section('title', 'Editar Cliente')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">✏️ Editar Cliente</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" value="{{ $cliente->nombre }}" class="form-control" required></div>
                    <div class="mb-3"><label>RFC</label><input type="text" name="rfc" value="{{ $cliente->rfc }}" class="form-control" required></div>
                    <div class="mb-3"><label>Dirección</label><textarea name="direccion" class="form-control" required>{{ $cliente->direccion }}</textarea></div>
                    <div class="mb-3"><label>Teléfono</label><input type="text" name="telefono" value="{{ $cliente->telefono }}" class="form-control" required></div>
                    <div class="mb-3"><label>Email</label><input type="email" name="email" value="{{ $cliente->email }}" class="form-control" required></div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection