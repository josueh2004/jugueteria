@extends('master')

@section('title', 'Editar Usuario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">✏️ Editar Usuario</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="name" value="{{ $usuario->name }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $usuario->email }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Contraseña (dejar en blanco para no cambiar)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Perfil</label>
                        <select name="idperfil" class="form-control" required>
                            @foreach($perfiles as $perfil)
                                <option value="{{ $perfil->id }}" {{ $usuario->idperfil == $perfil->id ? 'selected' : '' }}>{{ $perfil->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection