@extends('master')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">📊 Dashboard</h3>
                </div>
                <div class="card-body">
                    <h4>¡Bienvenido, {{ Auth::user()->name }}!</h4>
                    <p>Has iniciado sesión correctamente.</p>
                    <hr>
                    <h5>Resumen del sistema:</h5>
                    <ul>
                        <li>📦 Productos: {{ \App\Models\Producto::count() }}</li>
                        <li>👥 Clientes: {{ \App\Models\Cliente::count() }}</li>
                        <li>🧾 Facturas: {{ \App\Models\Factura::count() }}</li>
                        <li>📦 Pedidos: {{ \App\Models\Pedido::count() }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection