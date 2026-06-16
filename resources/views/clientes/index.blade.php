@extends('master')

@section('title', 'Clientes')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h3 class="mb-0">📇 Gestión de Clientes</h3>
        <a href="{{ route('clientes.create') }}" class="btn btn-light">➕ Nuevo Cliente</a>
    </div>
    <div class="card-body">
        @if($clientes->count())
        <table class="table table-bordered">
            <thead>
                <tr><th>ID</th><th>Nombre</th><th>RFC</th><th>Teléfono</th><th>Email</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @foreach($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->id }}</td>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->rfc }}</td>
                    <td>{{ $cliente->telefono }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>
                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="alert alert-info">No hay clientes registrados.</div>
        @endif
    </div>
</div>
@endsection