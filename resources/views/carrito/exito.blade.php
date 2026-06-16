@extends('master')

@section('title', 'Compra Exitosa')

@section('content')
<div class="container text-center">
    <div class="card shadow-lg mt-5">
        <div class="card-body p-5">
            <div class="display-1 text-success">✅</div>
            <h1 class="mt-3">¡Gracias por tu compra!</h1>
            <p class="lead">Tu pedido ha sido registrado exitosamente.</p>
            <hr>
            <h3>Factura: <span class="text-primary">{{ $factura->folio }}</span></h3>
            <p><strong>Fecha:</strong> {{ $factura->fecha }}</p>
            <p><strong>Cliente:</strong> {{ $factura->cliente->nombre }}</p>
            <p><strong>Total:</strong> <span class="text-success fs-3">${{ number_format($factura->total, 2) }}</span></p>
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg mt-3">Seguir comprando</a>
            <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary btn-lg mt-3">Ver mis facturas</a>
        </div>
    </div>
</div>
@endsection