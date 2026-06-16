<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\JugueteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PdfController;

// RUTAS PÚBLICAS (No requieren autenticación)
Route::get('/', [JugueteController::class, 'inicio'])->name('inicio');
Route::get('/tienda/ninos', [JugueteController::class, 'ninos'])->name('juguetes.ninos');
Route::get('/tienda/ninas', [JugueteController::class, 'ninas'])->name('juguetes.ninas');
Route::get('/buscar', [JugueteController::class, 'buscar'])->name('buscar');
Route::get('/acerca', function () {
    return view('acerca');
})->name('acerca');

// CARRITO (Requiere autenticación)
Route::middleware(['auth'])->group(function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::put('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    
    Route::get('/carrito/datos', [CarritoController::class, 'datosFacturacion'])->name('carrito.datos');
    Route::post('/carrito/procesar', [CarritoController::class, 'procesarCompra'])->name('carrito.procesar');
    Route::get('/carrito/exito/{id}', [CarritoController::class, 'compraExitosa'])->name('carrito.compra.exitosa');
});

// DASHBOARD (Solo Administradores)
Route::get('/dashboard', function () {
    if (!Auth::check() || Auth::user()->idperfil != 1) {
        return redirect('/');
    }
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// RUTAS SOLO PARA ADMINISTRADORES (idperfil = 1)
Route::middleware(['admin'])->group(function () {
    Route::resource('perfiles', PerfilController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::get('/admin/juguetes', [JugueteController::class, 'admin'])->name('juguetes.admin');
    Route::get('/admin/juguetes/create', [JugueteController::class, 'create'])->name('juguetes.create');
    Route::post('/admin/juguetes', [JugueteController::class, 'store'])->name('juguetes.store');
    Route::get('/admin/juguetes/{id}/edit', [JugueteController::class, 'edit'])->name('juguetes.edit');
    Route::put('/admin/juguetes/{id}', [JugueteController::class, 'update'])->name('juguetes.update');
    Route::delete('/admin/juguetes/{id}', [JugueteController::class, 'destroy'])->name('juguetes.destroy');
});

// RUTAS PARA VENDEDORES Y ADMINISTRADORES (idperfil = 1, 3)
Route::middleware(['vendedor'])->group(function () {
    Route::resource('clientes', ClienteController::class);
    Route::resource('pedidos', PedidoController::class);
});

// RUTAS PARA FACTURAS Y PDF (accesible para todos los logueados)
Route::middleware(['auth'])->group(function () {
    Route::resource('facturas', FacturaController::class);
    Route::get('/pdf/facturas', [PdfController::class, 'generarFacturas'])->name('pdf.facturas');
    Route::get('/pdf/factura/{id}', [PdfController::class, 'generarFactura'])->name('pdf.factura');
});

// RUTAS PARA SUPERVISORES Y ADMINISTRADORES (idperfil = 1, 4)
Route::middleware(['supervisor'])->group(function () {
    Route::get('/reportes', function () {
        return view('reportes.index');
    })->name('reportes.index');
});

require __DIR__.'/auth.php';