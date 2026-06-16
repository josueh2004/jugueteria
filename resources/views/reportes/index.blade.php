@extends('master')

@section('title', 'Reportes')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">📊 Reportes del Sistema</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h4>📦 Total Productos</h4>
                        <h2 class="text-primary">{{ \App\Models\Producto::count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h4>👥 Total Clientes</h4>
                        <h2 class="text-success">{{ \App\Models\Cliente::count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h4>🧾 Total Facturas</h4>
                        <h2 class="text-warning">{{ \App\Models\Factura::count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h4>💰 Total Ventas</h4>
                        <h2 class="text-danger">${{ number_format(\App\Models\Factura::sum('total'), 2) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h4>👤 Total Usuarios</h4>
                        <h2 class="text-info">{{ \App\Models\User::count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h4>📦 Total Pedidos</h4>
                        <h2 class="text-secondary">{{ \App\Models\Pedido::count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection