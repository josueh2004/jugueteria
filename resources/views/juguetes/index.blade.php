@extends('master')

@section('title', 'Tienda')

@section('content')
<div class="text-center mb-5">
    <h1>🎁 Nuestra Tienda de Juguetes 🎁</h1>
    <p>Encuentra el juguete perfecto para tus pequeños</p>
</div>

{{-- Sección Niños --}}
<div class="bg-primary text-white p-3 rounded-4 mb-4 text-center">
    <h2 class="mb-0">🧸 Juguetes para Niños</h2>
</div>
<div class="row mb-5">
    @forelse($productosNino as $producto)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            @if($producto->imagen)
                <img src="{{ asset($producto->imagen) }}" class="card-img-top" height="200" style="object-fit: cover;">
            @else
                <img src="https://placehold.co/300x200/4ECDC4/white?text=Juguete" class="card-img-top" height="200" style="object-fit: cover;">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $producto->nombre }}</h5>
                <p class="card-text">{{ $producto->descripcion ?? 'Juguete divertido para niños' }}</p>
                <p class="fw-bold text-success fs-4">${{ number_format($producto->precio, 2) }}</p>
                <p class="small">📦 Stock: {{ $producto->stock }}</p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">No hay productos para niños aún.</div>
    </div>
    @endforelse
</div>

{{-- Sección Niñas --}}
<div class="bg-danger text-white p-3 rounded-4 mb-4 text-center">
    <h2 class="mb-0">🎀 Juguetes para Niñas</h2>
</div>
<div class="row">
    @forelse($productosNina as $producto)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            @if($producto->imagen)
                <img src="{{ asset($producto->imagen) }}" class="card-img-top" height="200" style="object-fit: cover;">
            @else
                <img src="https://placehold.co/300x200/FF85A1/white?text=Juguete" class="card-img-top" height="200" style="object-fit: cover;">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $producto->nombre }}</h5>
                <p class="card-text">{{ $producto->descripcion ?? 'Juguete encantador para niñas' }}</p>
                <p class="fw-bold text-success fs-4">${{ number_format($producto->precio, 2) }}</p>
                <p class="small">📦 Stock: {{ $producto->stock }}</p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">🎈 No hay productos para niñas aún.</div>
    </div>
    @endforelse
</div>
@endsection