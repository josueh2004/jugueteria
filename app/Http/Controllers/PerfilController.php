<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index()
    {
        $perfiles = Perfil::all();
        return view('perfiles.index', compact('perfiles'));
    }

    public function create()
    {
        return view('perfiles.crear');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|unique:perfiles']);
        Perfil::create($request->all());
        return redirect()->route('perfiles.index')->with('success', 'Perfil creado');
    }

    public function edit($id)
    {
        $perfil = Perfil::findOrFail($id);
        return view('perfiles.editar', compact('perfil'));
    }

    public function update(Request $request, $id)
    {
        $perfil = Perfil::findOrFail($id);
        $request->validate(['nombre' => 'required|unique:perfiles,nombre,' . $id]);
        $perfil->update($request->all());
        return redirect()->route('perfiles.index')->with('success', 'Perfil actualizado');
    }

    public function destroy($id)
    {
        $perfil = Perfil::findOrFail($id);
        if ($perfil->users()->count() > 0) {
            return redirect()->route('perfiles.index')->with('error', 'No se puede eliminar, tiene usuarios');
        }
        $perfil->delete();
        return redirect()->route('perfiles.index')->with('success', 'Perfil eliminado');
    }
}