<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.crear');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'rfc' => 'required|unique:clientes',
            'direccion' => 'required',
            'telefono' => 'required',
            'email' => 'required|email|unique:clientes'
        ]);
        
        Cliente::create($request->all());
        return redirect()->route('clientes.index')->with('success', 'Cliente creado');
    }

    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.editar', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required',
            'rfc' => 'required|unique:clientes,rfc,' . $id,
            'direccion' => 'required',
            'telefono' => 'required',
            'email' => 'required|email|unique:clientes,email,' . $id
        ]);
        
        $cliente->update($request->all());
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        if ($cliente->facturas()->count() > 0) {
            return redirect()->route('clientes.index')->with('error', 'No se puede eliminar, tiene facturas');
        }
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado');
    }
}