@extends('master')

@section('title', 'Editar Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning">
                <h3 class="mb-0">✏️ Editar Juguete</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('juguetes.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" value="{{ $producto->nombre }}" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="categoria" class="form-control" required>
                            <option value="niño" {{ $producto->categoria == 'niño' ? 'selected' : '' }}>🧸 Niño</option>
                            <option value="niña" {{ $producto->categoria == 'niña' ? 'selected' : '' }}>🎀 Niña</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3">{{ $producto->descripcion }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" value="{{ $producto->stock }}" class="form-control" required>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h4 class="text-warning">🏷️ Promoción</h4>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="en_promocion" name="en_promocion" value="1" {{ $producto->en_promocion ? 'checked' : '' }}>
                        <label class="form-check-label" for="en_promocion">Activar promoción / descuento</label>
                    </div>
                    
                    <!-- Aquí estaba el error: cambié $product->descuentos por $producto->en_promocion -->
                    <div id="campos_descuento" style="display: {{ $producto->en_promocion ? 'block' : 'none' }};">
                        <div class="mb-3">
                            <label class="form-label">Porcentaje de descuento (%)</label>
                            <input type="number" name="descuento" class="form-control" min="1" max="99" step="1" value="{{ $producto->descuento }}">
                            <small class="text-muted">Ejemplo: 10 = 10% de descuento</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Precio original (antes del descuento)</label>
                            <input type="number" step="0.01" name="precio_original" class="form-control" value="{{ $producto->precio_original }}">
                            <small class="text-muted">Opcional</small>
                        </div>
                        
                        @if($producto->en_promocion and $producto->descuento)
                        <div class="alert alert-success">
                            <strong>💰 Cliente ahorra:</strong> ${{ number_format($producto->ahorro, 2) }} ({{ $producto->descuento }}% descuento)<br>
                            <strong>🏷️ Precio final:</strong> ${{ number_format($producto->precio_con_descuento, 2) }}
                        </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Imagen actual</label>
                        @if($producto->imagen and file_exists(public_path($producto->imagen)))
                            <div class="mt-2">
                                <img src="{{ asset($producto->imagen) }}" alt="Imagen actual" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="imagen" class="form-control mt-2" accept="image/*">
                        <small class="text-muted">Dejar en blanco para mantener la imagen actual</small>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('juguetes.admin') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('en_promocion').addEventListener('change', function() {
        var campos = document.getElementById('campos_descuento');
        if (this.checked) {
            campos.style.display = 'block';
        } else {
            campos.style.display = 'none';
        }
    });
</script>
@endsection