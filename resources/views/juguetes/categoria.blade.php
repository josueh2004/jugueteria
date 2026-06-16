@extends('master')

@section('title', $titulo)

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1>{{ $icono }} {{ $titulo }} {{ $icono }}</h1>
        <p>Encuentra el juguete perfecto para {{ $categoria == 'niño' ? 'ellos' : 'ellas' }}</p>
    </div>

    <div class="row">
        @forelse($productos as $producto)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow">
                @if($producto->imagen && file_exists(public_path($producto->imagen)))
                    <img src="{{ asset($producto->imagen) }}" class="card-img-top" height="200" style="object-fit: cover;">
                @else
                    <img src="https://placehold.co/300x200/DDD/999?text=Juguete" class="card-img-top" height="200" style="object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $producto->nombre }}</h5>
                    <p class="card-text text-muted">{{ $producto->descripcion ?? 'Juguete divertido' }}</p>
                    <p class="fw-bold text-success fs-4">${{ number_format($producto->precio, 2) }}</p>
                    <p class="small text-secondary">📦 Stock: {{ $producto->stock }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                🎈 No hay {{ strtolower($titulo) }} disponibles aún. ¡Pronto tendremos más!
            </div>
        </div>
        @endforelse
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('juguetes.tienda') }}" class="btn btn-juguete">← Ver todos los juguetes</a>
    </div>
</div>
@endsection