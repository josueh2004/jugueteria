@extends('master')

@section('title', 'Editar Factura')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">✏️ Editar Factura</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('facturas.update', $factura->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Folio</label>
                            <input type="text" name="folio" value="{{ $factura->folio }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Fecha</label>
                            <input type="date" name="fecha" value="{{ $factura->fecha }}" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Cliente</label>
                            <select name="idcliente" class="form-control" required>
                                @foreach($clientes as $id => $nombre)
                                    <option value="{{ $id }}" {{ $factura->idcliente == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Pedido</label>
                            <select name="idpedido" class="form-control" required>
                                @foreach($pedidos as $pedido)
                                    <option value="{{ $pedido->id }}" {{ $factura->idpedido == $pedido->id ? 'selected' : '' }}>
                                        Pedido #{{ $pedido->numero }} - ${{ number_format($pedido->subtotal, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Forma de Pago</label>
                            <select name="idformapago" class="form-control" required>
                                @foreach($formaspago as $id => $nombre)
                                    <option value="{{ $id }}" {{ $factura->idformapago == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Estado</label>
                            <select name="idestado" class="form-control" required>
                                @foreach($estados as $id => $nombre)
                                    <option value="{{ $id }}" {{ $factura->idestado == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Total</label>
                            <input type="number" step="0.01" name="total" value="{{ $factura->total }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Archivo actual</label>
                            @if($factura->archivo && file_exists(public_path($factura->archivo)))
                                <div class="mb-2">
                                    @if(pathinfo($factura->archivo, PATHINFO_EXTENSION) == 'pdf')
                                        <a href="{{ asset($factura->archivo) }}" target="_blank" class="btn btn-sm btn-info">Ver PDF</a>
                                    @else
                                        <img src="{{ asset($factura->archivo) }}" alt="Archivo" style="max-height: 80px;">
                                    @endif
                                </div>
                            @endif
                            <label>Nuevo archivo (opcional)</label>
                            <input type="file" name="archivo" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Observaciones</label>
                        <textarea name="observaciones" id="observaciones" class="form-control" rows="5">{{ $factura->observaciones }}</textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Factura</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('observaciones');
</script>
@endpush