@extends('master')

@section('title', 'Perfiles')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h3 class="mb-0">👥 Gestión de Perfiles</h3>
        <a href="{{ route('perfiles.create') }}" class="btn btn-light">➕ Nuevo Perfil</a>
    </div>
    <div class="card-body">
        @if($perfiles->count())
        <table class="table table-bordered">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($perfiles as $perfil)
                <tr>
                    <td>{{ $perfil->id }}</td>
                    <td>{{ $perfil->nombre }}</td>
                    <td>
                        <a href="{{ route('perfiles.edit', $perfil->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <form action="{{ route('perfiles.destroy', $perfil->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info">No hay perfiles registrados.</div>
        @endif
    </div>
</div>
@endsection