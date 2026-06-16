<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('producto')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $productos = Producto::all();
        return view('pedidos.crear', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|unique:pedidos|max:20',
            'idproducto' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0'
        ]);
        
        $pedido = new Pedido();
        $pedido->numero = $request->numero;
        $pedido->idproducto = $request->idproducto;
        $pedido->cantidad = $request->cantidad;
        $pedido->precio_unitario = $request->precio_unitario;
        $pedido->subtotal = $pedido->calcularSubtotal();
        
        $pedido->save();
        
        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido creado exitosamente');
    }

    public function edit($id)
    {
        $pedido = Pedido::findOrFail($id);
        $productos = Producto::all();
        return view('pedidos.editar', compact('pedido', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);
        
        $request->validate([
            'numero' => 'required|unique:pedidos,numero,' . $id . '|max:20',
            'idproducto' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0'
        ]);
        
        $pedido->numero = $request->numero;
        $pedido->idproducto = $request->idproducto;
        $pedido->cantidad = $request->cantidad;
        $pedido->precio_unitario = $request->precio_unitario;
        $pedido->subtotal = $pedido->calcularSubtotal();
        
        $pedido->save();
        
        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido actualizado exitosamente');
    }

    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        
        // Verificar si tiene factura asociada
        if ($pedido->factura) {
            return redirect()->route('pedidos.index')
                ->with('error', 'No se puede eliminar, tiene una factura asociada');
        }
        
        $pedido->delete();
        
        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido eliminado exitosamente');
    }
}
