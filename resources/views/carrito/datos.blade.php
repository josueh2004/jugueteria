@extends('master')

@section('title', 'Datos de Facturación')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">📋 Datos de Facturación</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">Por favor, complete sus datos para finalizar la compra.</p>
                
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('carrito.procesar') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre completo *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rfc" class="form-label">RFC *</label>
                        <input type="text" class="form-control" id="rfc" name="rfc" value="{{ old('rfc', $cliente->rfc ?? '') }}" required maxlength="13">
                        <small class="text-muted">Ejemplo: JUAN123456XYZ (máximo 13 caracteres)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección *</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="3" required>{{ old('direccion', $cliente->direccion ?? '') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono *</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}" required maxlength="20">
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>📦 Resumen del pedido:</strong>
                        <ul class="mb-0 mt-2">
                            @php $total = 0; @endphp
                            @foreach(session()->get('carrito', []) as $item)
                                @php $subtotal = $item['precio'] * $item['cantidad']; $total += $subtotal; @endphp
                                <li>{{ $item['nombre'] }} x{{ $item['cantidad'] }} = ${{ number_format($subtotal, 2) }}</li>
                            @endforeach
                            <li class="fw-bold mt-2">Total: ${{ number_format($total, 2) }}</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('carrito.index') }}" class="btn btn-secondary">← Volver al carrito</a>
                        <button type="submit" class="btn btn-success btn-lg">✅ Confirmar compra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection