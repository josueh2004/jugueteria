@extends('master')

@section('title', 'Facturas')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h3 class="mb-0">🧾 Gestión de Facturas</h3>
        @if(Auth::user()->idperfil == 1 || Auth::user()->idperfil == 3)
            <a href="{{ route('facturas.create') }}" class="btn btn-light">➕ Nueva Factura</a>
        @endif
    </div>
    <div class="card-body">
        @if($facturas->count() > 0)
        
        {{-- Botón para exportar todas a PDF (solo ADMIN) --}}
        @if(Auth::user()->idperfil == 1)
        <div class="mb-3">
            <a href="{{ route('pdf.facturas') }}" class="btn btn-danger">
                📄 Exportar todas a PDF
            </a>
        </div>
        @endif
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        @if(Auth::user()->idperfil == 1 || Auth::user()->idperfil == 3)
                            <th>ID</th>
                        @endif
                        <th>Folio</th>
                        <th>Cliente</th>
                        <th>RFC</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Archivo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facturas as $factura)
                    <tr>
                        @if(Auth::user()->idperfil == 1 || Auth::user()->idperfil == 3)
                            <td>{{ $factura->id }}</td>
                        @endif
                        <td>{{ $factura->folio }}</td>
                        <td>{{ $factura->cliente->nombre ?? 'N/A' }}</td>
                        <td>{{ $factura->cliente->rfc ?? 'N/A' }}</td>
                        <td>{{ $factura->fecha }}</td>
                        <td>${{ number_format($factura->total, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $factura->estado->nombre == 'Pagada' ? 'success' : ($factura->estado->nombre == 'Pendiente' ? 'warning' : 'danger') }}">
                                {{ $factura->estado->nombre ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            @if($factura->archivo && file_exists(public_path($factura->archivo)))
                                @if(pathinfo($factura->archivo, PATHINFO_EXTENSION) == 'pdf')
                                    <a href="{{ asset($factura->archivo) }}" target="_blank" class="btn btn-info btn-sm">📄 Ver PDF</a>
                                @else
                                    <img src="{{ asset($factura->archivo) }}" alt="Archivo" style="max-height: 40px; width: auto;">
                                @endif
                            @else
                                <span class="text-muted">Sin archivo</span>
                            @endif
                        </td>
                        <td>
                            @auth
                                @if(Auth::user()->idperfil == 1 || Auth::user()->idperfil == 3)
                                    {{-- ADMIN y VENDEDOR --}}
                                    <a href="{{ route('facturas.edit', $factura->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>
                                    <a href="{{ route('pdf.factura', $factura->id) }}" class="btn btn-info btn-sm">📄 PDF</a>
                                    <form action="{{ route('facturas.destroy', $factura->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta factura?')">🗑️ Eliminar</button>
                                    </form>
                                @else
                                    {{-- CLIENTE y SUPERVISOR --}}
                                    <a href="{{ route('pdf.factura', $factura->id) }}" class="btn btn-info btn-sm">📄 PDF</a>
                                @endif
                            @endauth
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- PAGINACIÓN --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $facturas->links() }}
        </div>
        
        @else
        <div class="alert alert-info text-center">
            No hay facturas registradas.
        </div>
        @endif
    </div>
</div>
@endsection