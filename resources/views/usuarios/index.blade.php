@extends('master')

@section('title', 'Usuarios')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h3 class="mb-0">👤 Gestión de Usuarios</h3>
        <a href="{{ route('usuarios.create') }}" class="btn btn-light">➕ Nuevo Usuario</a>
    </div>
    <div class="card-body">
        @if($usuarios->count())
        <table class="table table-bordered">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Perfil</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->perfil->nombre ?? 'Sin perfil' }}</td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info">No hay usuarios registrados.</div>
        @endif
    </div>
</div>
@endsection