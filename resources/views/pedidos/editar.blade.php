@extends('master')

@section('title', 'Editar Pedido')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">✏️ Editar Pedido</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label>Número de Pedido</label>
                        <input type="text" name="numero" value="{{ $pedido->numero }}" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Producto</label>
                        <select name="idproducto" class="form-control" required>
                            <option value="">Seleccione un producto...</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}" {{ $pedido->idproducto == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }} - ${{ number_format($producto->precio, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Cantidad</label>
                            <input type="number" name="cantidad" value="{{ $pedido->cantidad }}" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Precio Unitario</label>
                            <input type="number" step="0.01" name="precio_unitario" value="{{ $pedido->precio_unitario }}" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Subtotal:</strong> ${{ number_format($pedido->subtotal, 2) }}
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Pedido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection