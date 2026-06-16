@extends('master')

@section('title', 'Pedidos')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h3 class="mb-0">📦 Gestión de Pedidos</h3>
        <a href="{{ route('pedidos.create') }}" class="btn btn-light">➕ Nuevo Pedido</a>
    </div>
    <div class="card-body">
        @if($pedidos->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                        <th>Factura</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pedidos as $pedido)
                    <tr>
                        <td>{{ $pedido->id }}</td>
                        <td>{{ $pedido->numero }}</td>
                        <td>{{ $pedido->producto->nombre ?? 'N/A' }}</td>
                        <td>{{ $pedido->cantidad }}</td>
                        <td>${{ number_format($pedido->precio_unitario, 2) }}</td>
                        <td>${{ number_format($pedido->subtotal, 2) }}</td>
                        <td>
                            @if($pedido->factura)
                                <span class="badge bg-success">Facturado</span>
                            @else
                                <span class="badge bg-warning">Sin facturar</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                            <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este pedido?')">🗑️ Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info text-center">
            No hay pedidos registrados.
        </div>
        @endif
    </div>
</div>
@endsection