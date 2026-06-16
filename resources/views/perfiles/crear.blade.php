@extends('master')

@section('title', 'Crear Perfil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">➕ Crear Nuevo Perfil</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('perfiles.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nombre del Perfil</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('perfiles.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection