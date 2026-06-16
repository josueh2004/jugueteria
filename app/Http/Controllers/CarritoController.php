<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Pedido;
use App\Models\Factura;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\FacturaCreadaMail;

class CarritoController extends Controller
{
    // Ver carrito
    public function index()
    {
        $carrito = session()->get('carrito', []);
        $total = 0;
        
        foreach ($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        
        return view('carrito.index', compact('carrito', 'total'));
    }
    
    // Agregar producto al carrito (CON VALIDACIÓN DE STOCK)
    public function agregar(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $cantidad = $request->cantidad ?? 1;
        
        // VALIDACIÓN 1: La cantidad solicitada no puede ser mayor al stock
        if ($cantidad > $producto->stock) {
            return redirect()->back()->with('error', "No hay suficiente stock. Solo quedan {$producto->stock} unidades.");
        }
        
        $carrito = session()->get('carrito', []);
        
        if (isset($carrito[$id])) {
            $nuevaCantidad = $carrito[$id]['cantidad'] + $cantidad;
            
            // VALIDACIÓN 2: La cantidad total en carrito no puede superar el stock
            if ($nuevaCantidad > $producto->stock) {
                return redirect()->back()->with('error', "No puedes agregar más. Ya tienes {$carrito[$id]['cantidad']} en el carrito. Stock disponible: {$producto->stock}");
            }
            
            $carrito[$id]['cantidad'] = $nuevaCantidad;
        } else {
            $carrito[$id] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'categoria' => $producto->categoria,
                'imagen' => $producto->imagen,
                'cantidad' => $cantidad
            ];
        }
        
        session()->put('carrito', $carrito);
        
        return redirect()->back()->with('success', 'Producto agregado al carrito');
    }
    
    // Actualizar cantidad (CON VALIDACIÓN DE STOCK)
    public function actualizar(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $carrito = session()->get('carrito', []);
        
        if (isset($carrito[$id])) {
            $nuevaCantidad = $request->cantidad;
            
            // VALIDACIÓN: La nueva cantidad no puede ser mayor al stock
            if ($nuevaCantidad > $producto->stock) {
                return redirect()->route('carrito.index')->with('error', "No puedes poner {$nuevaCantidad} unidades. Stock disponible: {$producto->stock}");
            }
            
            if ($nuevaCantidad <= 0) {
                unset($carrito[$id]);
            } else {
                $carrito[$id]['cantidad'] = $nuevaCantidad;
            }
            
            session()->put('carrito', $carrito);
        }
        
        return redirect()->route('carrito.index')->with('success', 'Carrito actualizado');
    }
    
    // Eliminar producto del carrito
    public function eliminar($id)
    {
        $carrito = session()->get('carrito', []);
        
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }
        
        return redirect()->route('carrito.index')->with('success', 'Producto eliminado');
    }
    
    // Vaciar carrito
    public function vaciar()
    {
        session()->forget('carrito');
        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado');
    }
    
    // Mostrar formulario de datos de facturación
    public function datosFacturacion()
    {
        $carrito = session()->get('carrito', []);
        
        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío');
        }
        
        // Obtener datos del cliente si existe
        $cliente = Cliente::where('email', Auth::user()->email)->first();
        
        return view('carrito.datos', compact('cliente'));
    }
    
    // Procesar compra con los datos ingresados
    public function procesarCompra(Request $request)
    {
        $carrito = session()->get('carrito', []);
        
        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío');
        }
        
        // Validar datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rfc' => 'required|string|max:13',
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:20',
        ]);
        
        // VALIDACIÓN FINAL DE STOCK ANTES DE COMPRAR
        foreach ($carrito as $item) {
            $producto = Producto::find($item['id']);
            if (!$producto) {
                return redirect()->route('carrito.index')->with('error', 'Producto no encontrado: ' . $item['nombre']);
            }
            if ($item['cantidad'] > $producto->stock) {
                return redirect()->route('carrito.index')->with('error', "Stock insuficiente para {$producto->nombre}. Solo quedan {$producto->stock} unidades.");
            }
        }
        
        // Obtener o crear el cliente con los datos ingresados
        $cliente = Cliente::where('email', Auth::user()->email)->first();
        
        if ($cliente) {
            // Actualizar datos del cliente existente
            $cliente->update([
                'nombre' => $request->nombre,
                'rfc' => $request->rfc,
                'direccion' => $request->direccion,
                'telefono' => $request->telefono,
            ]);
        } else {
            // Crear nuevo cliente
            $cliente = Cliente::create([
                'nombre' => $request->nombre,
                'rfc' => $request->rfc,
                'direccion' => $request->direccion,
                'telefono' => $request->telefono,
                'email' => Auth::user()->email,
            ]);
        }
        
        // Actualizar nombre del usuario
        $user = Auth::user();
        $user->name = $request->nombre;
        $user->save.
        
        // Generar número de pedido
        $ultimoPedido = Pedido::max('numero');
        $numeroPedido = $ultimoPedido ? $ultimoPedido + 1 : 1000;
        
        $total = 0;
        $primerPedidoId = null;
        
        // Crear pedidos y actualizar stock
        foreach ($carrito as $item) {
            $subtotal = $item['precio'] * $item['cantidad'];
            $total += $subtotal;
            
            $pedido = Pedido::create([
                'numero' => $numeroPedido,
                'idproducto' => $item['id'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio'],
                'subtotal' => $subtotal
            ]);
            
            if ($primerPedidoId === null) {
                $primerPedidoId = $pedido->id;
            }
            
            // Actualizar stock (restar)
            $producto = Producto::find($item['id']);
            if ($producto) {
                $producto->stock -= $item['cantidad'];
                $producto->save();
            }
        }
        
        // Crear factura
        $factura = Factura::create([
            'folio' => 'FAC-' . str_pad($numeroPedido, 6, '0', STR_PAD_LEFT),
            'fecha' => now(),
            'idcliente' => $cliente->id,
            'idpedido' => $primerPedidoId,
            'idformapago' => 1,
            'idestado' => 2,
            'total' => $total,
            'observaciones' => 'Compra realizada desde la tienda en línea'
        ]);
        
        // Enviar correo
        try {
            Mail::to($cliente->email)->send(new FacturaCreadaMail($factura, $cliente));
        } catch (\Exception $e) {
        }
        
        // Vaciar carrito
        session()->forget('carrito');
        
        return redirect()->route('carrito.compra.exitosa', $factura->id)->with('success', '¡Compra realizada con éxito!');
    }
    
    public function compraExitosa($id)
    {
        $factura = Factura::with(['cliente'])->findOrFail($id);
        return view('carrito.exito', compact('factura'));
    }
}