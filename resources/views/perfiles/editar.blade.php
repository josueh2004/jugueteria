@extends('master')

@section('title', 'Editar Perfil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">✏️ Editar Perfil</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('perfiles.update', $perfil->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label>Nombre del Perfil</label>
                        <input type="text" name="nombre" value="{{ $perfil->nombre }}" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('perfiles.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection