@extends('master')

@section('title', 'Crear Pedido')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">📦 Crear Nuevo Pedido</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('pedidos.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label>Número de Pedido</label>
                        <input type="text" name="numero" class="form-control" placeholder="Ej: PED-001" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Producto</label>
                        <select name="idproducto" class="form-control" required>
                            <option value="">Seleccione un producto...</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}">{{ $producto->nombre }} - ${{ number_format($producto->precio, 2) }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Cantidad</label>
                            <input type="number" name="cantidad" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Precio Unitario</label>
                            <input type="number" step="0.01" name="precio_unitario" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Pedido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-completar precio al seleccionar producto
    document.querySelector('select[name="idproducto"]').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const precio = selectedOption.text.match(/\$([\d,]+\.?\d*)/);
        if (precio) {
            document.querySelector('input[name="precio_unitario"]').value = precio[1].replace(/,/g, '');
        }
    });
</script>
@endsection