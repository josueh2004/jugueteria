@extends('master')

@section('title', 'Mi Carrito')

@section('content')
<div class="container">
    <h1 class="mb-4">🛒 Mi Carrito</h1>
    
    @if(count($carrito) > 0)
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carrito as $id => $item)
                <tr>
                    <td>
                        @if($item['imagen'] && file_exists(public_path($item['imagen'])))
                            <img src="{{ asset($item['imagen']) }}" width="50" height="50">
                        @endif
                        {{ $item['nombre'] }}
                    </td>
                    <td>${{ number_format($item['precio'], 2) }}</td>
                    <td>
                        <form action="{{ route('carrito.actualizar', $id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" style="width: 70px;">
                            <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
                        </form>
                    </td>
                    <td>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                    <td>
                        <form action="{{ route('carrito.eliminar', $id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total:</td>
                    <td class="fw-bold text-success fs-4">${{ number_format($total, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="d-flex justify-content-between mt-4">
        <form action="{{ route('carrito.vaciar') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Vaciar Carrito</button>
        </form>
        
        <a href="{{ route('carrito.datos') }}" class="btn btn-success btn-lg">
            ✅ Proceder a pagar
        </a>
    </div>
    @else
    <div class="alert alert-info text-center">
        <h3>Tu carrito está vacío</h3>
        <a href="{{ url('/') }}" class="btn btn-primary mt-3">Seguir comprando</a>
    </div>
    @endif
</div>
@endsection