@extends('master')

@section('title', 'Admin Juguetes')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h3 class="mb-0">🧸 Administrar Juguetes</h3>
        <a href="{{ route('juguetes.create') }}" class="btn btn-light">➕ Nuevo Producto</a>
    </div>
    <div class="card-body">
        @if($productos->count())
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Promoción</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>
                            @if($producto->imagen && file_exists(public_path($producto->imagen)))
                                <img src="{{ asset($producto->imagen) }}" width="50" height="50" style="object-fit: cover;">
                            @else
                                <span class="text-muted">Sin imagen</span>
                            @endif
                        </td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria == 'niño' ? '🧸 Niño' : '🎀 Niña' }}</td>
                        <td>
                            @if($producto->en_promocion)
                                <span class="text-decoration-line-through text-muted">${{ number_format($producto->precio, 2) }}</span><br>
                                <strong class="text-danger">${{ number_format($producto->precio_con_descuento, 2) }}</strong>
                                <span class="badge bg-danger">-{{ $producto->descuento }}%</span>
                            @else
                                ${{ number_format($producto->precio, 2) }}
                            @endif
                        </td>
                        <td>
                            @if($producto->en_promocion)
                                <span class="badge bg-success">🔥 En oferta</span>
                            @else
                                <span class="badge bg-secondary">Sin oferta</span>
                            @endif
                        </td>
                        <td>{{ $producto->stock }}</td>
                        <td>
                            <a href="{{ route('juguetes.edit', $producto->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                            <form action="{{ route('juguetes.destroy', $producto->id) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto?')">🗑️ Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info">No hay productos registrados.</div>
        @endif
    </div>
</div>
@endsection