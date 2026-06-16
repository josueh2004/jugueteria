<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Cliente;
use App\Models\FormaPago;
use App\Models\EstadoFactura;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Mail\FacturaCreadaMail;

class FacturaController extends Controller
{
    public function index()
    {
        if (Auth::user()->idperfil == 1) {
            // ADMINISTRADOR: ve todas las facturas
            $facturas = Factura::with(['cliente', 'formaPago', 'estado'])->paginate(10);
        } else {
            // VENDEDOR, SUPERVISOR, CLIENTE: solo sus facturas
            $cliente = Cliente::where('email', Auth::user()->email)->first();
            
            if ($cliente) {
                $facturas = Factura::with(['cliente', 'formaPago', 'estado'])
                    ->where('idcliente', $cliente->id)
                    ->paginate(10);
            } else {
                $facturas = collect(); // Lista vacía
            }
        }
        
        return view('facturas.index', compact('facturas'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre', 'asc')->pluck('nombre', 'id');
        $formaspago = FormaPago::orderBy('nombre', 'asc')->pluck('nombre', 'id');
        $estados = EstadoFactura::orderBy('nombre', 'asc')->pluck('nombre', 'id');
        $pedidos = Pedido::doesntHave('factura')->get();
        
        return view('facturas.crear', compact('clientes', 'formaspago', 'estados', 'pedidos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'folio' => 'required|unique:facturas|max:20',
            'fecha' => 'required|date',
            'idcliente' => 'required|exists:clientes,id',
            'idpedido' => 'required|exists:pedidos,id',
            'idformapago' => 'required|exists:formaspago,id',
            'idestado' => 'required|exists:estadofacturas,id',
            'total' => 'required|numeric|min:0',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);
        
        $factura = new Factura();
        $factura->folio = $request->folio;
        $factura->fecha = $request->fecha;
        $factura->idcliente = $request->idcliente;
        $factura->idpedido = $request->idpedido;
        $factura->idformapago = $request->idformapago;
        $factura->idestado = $request->idestado;
        $factura->total = $request->total;
        $factura->observaciones = $request->observaciones;
        
        if ($request->hasFile('archivo')) {
            $nombreArchivo = time() . '.' . $request->archivo->extension();
            $request->archivo->move(public_path('archivos'), $nombreArchivo);
            $factura->archivo = 'archivos/' . $nombreArchivo;
        }
        
        $factura->save();
        
        // Enviar correo al cliente
        try {
            Mail::to($factura->cliente->email)->send(new FacturaCreadaMail($factura, $factura->cliente));
        } catch (\Exception $e) {
            Log::error('Error al enviar correo de factura: ' . $e->getMessage());
        }
        
        return redirect()->route('facturas.index')->with('success', 'Factura creada exitosamente');
    }

    public function edit($id)
    {
        $factura = Factura::findOrFail($id);
        $clientes = Cliente::orderBy('nombre', 'asc')->pluck('nombre', 'id');
        $formaspago = FormaPago::orderBy('nombre', 'asc')->pluck('nombre', 'id');
        $estados = EstadoFactura::orderBy('nombre', 'asc')->pluck('nombre', 'id');
        $pedidos = Pedido::doesntHave('factura')->orWhere('id', $factura->idpedido)->get();
        
        return view('facturas.editar', compact('factura', 'clientes', 'formaspago', 'estados', 'pedidos'));
    }

    public function update(Request $request, $id)
    {
        $factura = Factura::findOrFail($id);
        
        $request->validate([
            'folio' => 'required|unique:facturas,folio,' . $id . '|max:20',
            'fecha' => 'required|date',
            'idcliente' => 'required|exists:clientes,id',
            'idpedido' => 'required|exists:pedidos,id',
            'idformapago' => 'required|exists:formaspago,id',
            'idestado' => 'required|exists:estadofacturas,id',
            'total' => 'required|numeric|min:0',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);
        
        $estadoAnterior = $factura->idestado;
        
        $factura->folio = $request->folio;
        $factura->fecha = $request->fecha;
        $factura->idcliente = $request->idcliente;
        $factura->idpedido = $request->idpedido;
        $factura->idformapago = $request->idformapago;
        $factura->idestado = $request->idestado;
        $factura->total = $request->total;
        $factura->observaciones = $request->observaciones;
        
        if ($request->hasFile('archivo')) {
            if ($factura->archivo && file_exists(public_path($factura->archivo))) {
                unlink(public_path($factura->archivo));
            }
            
            $nombreArchivo = time() . '.' . $request->archivo->extension();
            $request->archivo->move(public_path('archivos'), $nombreArchivo);
            $factura->archivo = 'archivos/' . $nombreArchivo;
        }
        
        $factura->save();
        
        // Enviar correo al cliente cuando cambia a Pagada (idestado = 1)
        if ($estadoAnterior != 1 && $factura->idestado == 1) {
            try {
                Mail::to($factura->cliente->email)->send(new FacturaCreadaMail($factura, $factura->cliente));
            } catch (\Exception $e) {
                Log::error('Error al enviar correo de factura pagada: ' . $e->getMessage());
            }
        }
        
        return redirect()->route('facturas.index')->with('success', 'Factura actualizada exitosamente');
    }

    public function destroy($id)
    {
        $factura = Factura::findOrFail($id);
        
        if ($factura->archivo && file_exists(public_path($factura->archivo))) {
            unlink(public_path($factura->archivo));
        }
        
        $factura->delete();
        
        return redirect()->route('facturas.index')->with('success', 'Factura eliminada exitosamente');
    }
}