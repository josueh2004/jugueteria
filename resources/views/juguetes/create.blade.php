@extends('master')

@section('title', 'Agregar Producto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">➕ Agregar Nuevo Juguete</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('juguetes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Categoría</label>
                        <select name="categoria" class="form-control" required>
                            <option value="niño">🧸 Niño</option>
                            <option value="niña">🎀 Niña</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Descripción</label>
                        <textarea name="descripcion" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                    
                    <hr>
                    <h4 class="text-warning">🏷️ ¿En Promoción?</h4>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="en_promocion" name="en_promocion" value="1">
                        <label class="form-check-label" for="en_promocion">Activar promoción / descuento</label>
                    </div>
                    
                    <div id="campos_descuento" style="display: none;">
                        <div class="mb-3">
                            <label>Porcentaje de descuento (%)</label>
                            <input type="number" name="descuento" class="form-control" min="1" max="99" step="1">
                            <small class="text-muted">Ejemplo: 10 = 10% de descuento</small>
                        </div>
                        <div class="mb-3">
                            <label>Precio original (antes del descuento) - Opcional</label>
                            <input type="number" step="0.01" name="precio_original" class="form-control">
                            <small class="text-muted">Si no se llena, se usará el precio actual</small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label>Imagen</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <a href="{{ route('juguetes.admin') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('en_promocion').addEventListener('change', function() {
        var campos = document.getElementById('campos_descuento');
        campos.style.display = this.checked ? 'block' : 'none';
    });
</script>
@endsection