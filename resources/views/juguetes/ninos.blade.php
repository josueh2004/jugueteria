@extends('master')

@section('title', 'Juguetes para Niños')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1>🧸 Juguetes para Niños 🧸</h1>
        <p>Diversión y aventura sin límites</p>
    </div>

    <div class="row">
        @forelse($productos as $producto)
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="text-center bg-light p-3" style="height: 250px; display: flex; align-items: center; justify-content: center;">
                    @if($producto->imagen && file_exists(public_path($producto->imagen)))
                        <img src="{{ asset($producto->imagen) }}" class="img-fluid" style="max-height: 200px; max-width: 100%; object-fit: contain;">
                    @else
                        <img src="https://placehold.co/300x200/4ECDC4/white?text=Sin+Imagen" class="img-fluid" style="max-height: 200px;">
                    @endif
                </div>
                
                @if($producto->en_promocion)
                <div class="position-absolute top-0 start-0 m-2">
                    <span class="badge bg-danger py-2 px-3 fs-6">🔥 -{{ $producto->descuento }}%</span>
                </div>
                @endif
                
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $producto->nombre }}</h5>
                    <p class="card-text text-muted">{{ $producto->descripcion ?: 'Juguete divertido para niños' }}</p>
                    
                    @if($producto->en_promocion)
                        <div class="mb-2">
                            <span class="text-decoration-line-through text-muted">${{ number_format($producto->precio, 2) }}</span>
                            <span class="fw-bold text-danger fs-3 ms-2">${{ number_format($producto->precio_con_descuento, 2) }}</span>
                        </div>
                        <small class="text-success">💵 Ahorras: ${{ number_format($producto->ahorro, 2) }}</small>
                    @else
                        <p class="fw-bold text-success fs-3">${{ number_format($producto->precio, 2) }}</p>
                    @endif
                    
                    <p class="small text-secondary mt-2">📦 Stock: {{ $producto->stock }} unidades</p>
                </div>
                
                <div class="card-footer bg-white border-0 pb-3">
                    <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST">
                        @csrf
                        <input type="number" name="cantidad" value="1" min="1" max="{{ $producto->stock }}" class="form-control mb-2" style="width: 80px; display: inline-block;">
                        <button type="submit" class="btn btn-success w-100 rounded-pill">
                            🛒 Agregar al carrito
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                🎈 No hay juguetes para niños disponibles aún. ¡Agrega algunos desde el panel de administración!
            </div>
        </div>
        @endforelse
    </div>

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="btn btn-juguete btn-lg">🏠 Volver al Inicio</a>
    </div>
</div>
@endsection