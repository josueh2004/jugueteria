@extends('master')

@section('title', 'Crear Factura')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">Crear Nueva Factura</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('facturas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Folio</label>
                            <input type="text" name="folio" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Fecha</label>
                            <input type="date" name="fecha" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Cliente</label>
                            <select name="idcliente" class="form-control" required>
                                <option value="">Seleccione...</option>
                                @foreach($clientes as $id => $nombre)
                                    <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Pedido</label>
                            <select name="idpedido" class="form-control" required>
                                <option value="">Seleccione...</option>
                                @foreach($pedidos as $pedido)
                                    <option value="{{ $pedido->id }}">Pedido #{{ $pedido->numero }} - ${{ number_format($pedido->subtotal, 2) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Forma de Pago</label>
                            <select name="idformapago" class="form-control" required>
                                @foreach($formaspago as $id => $nombre)
                                    <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Estado</label>
                            <select name="idestado" class="form-control" required>
                                @foreach($estados as $id => $nombre)
                                    <option value="{{ $id }}">{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Total</label>
                            <input type="number" step="0.01" name="total" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Archivo (PDF/Imagen)</label>
                            <input type="file" name="archivo" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="text-muted">Formatos: PDF, JPG, PNG. Máx 2MB</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Observaciones</label>
                        <textarea name="observaciones" id="observaciones" class="form-control" rows="5">{{ old('observaciones') }}</textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Factura</button>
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