<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Perfil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('perfil')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $perfiles = Perfil::all();
        return view('usuarios.crear', compact('perfiles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'idperfil' => 'required|exists:perfiles,id'
        ]);
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'idperfil' => $request->idperfil
        ]);
        
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado');
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        $perfiles = Perfil::all();
        return view('usuarios.editar', compact('usuario', 'perfiles'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'idperfil' => 'required|exists:perfiles,id'
        ]);
        
        $data = ['name' => $request->name, 'email' => $request->email, 'idperfil' => $request->idperfil];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $usuario->update($data);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado');
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado');
    }
}