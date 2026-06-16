<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class JugueteController extends Controller
{
    // Página principal con carrusel de promociones
    public function inicio()
    {
        $promociones = Producto::where('en_promocion', true)->get();
        return view('index', compact('promociones'));
    }

    // Mostrar solo juguetes para niños
    public function ninos()
    {
        $productos = Producto::where('categoria', 'niño')->get();
        return view('juguetes.ninos', compact('productos'));
    }

    // Mostrar solo juguetes para niñas
    public function ninas()
    {
        $productos = Producto::where('categoria', 'niña')->get();
        return view('juguetes.ninas', compact('productos'));
    }

    // Panel de administración
    public function admin()
    {
        $productos = Producto::all();
        return view('juguetes.admin', compact('productos'));
    }

    // Formulario crear
    public function create()
    {
        return view('juguetes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'categoria' => 'required|in:niño,niña',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'descuento' => 'nullable|integer|min:1|max:99',
            'precio_original' => 'nullable|numeric'
        ]);

        $producto = new Producto();
        $producto->nombre = $request->nombre;
        $producto->categoria = $request->categoria;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock;
        $producto->en_promocion = $request->has('en_promocion');
        $producto->descuento = $request->descuento;
        $producto->precio_original = $request->precio_original;

        if ($request->hasFile('imagen')) {
            $archivo = time() . '.' . $request->imagen->extension();
            $request->imagen->move(public_path('img/juguetes'), $archivo);
            $producto->imagen = 'img/juguetes/' . $archivo;
        }

        $producto->save();

        return redirect()->route('juguetes.admin')->with('success', 'Producto creado exitosamente');
    }

    // Formulario editar
    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        return view('juguetes.edit', compact('producto'));
    }

    // Actualizar producto
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre' => 'required',
            'categoria' => 'required|in:niño,niña',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'descuento' => 'nullable|integer|min:1|max:99',
            'precio_original' => 'nullable|numeric'
        ]);

        $producto->nombre = $request->nombre;
        $producto->categoria = $request->categoria;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->stock = $request->stock;
        $producto->en_promocion = $request->has('en_promocion');
        $producto->descuento = $request->descuento;
        $producto->precio_original = $request->precio_original;

        if ($request->hasFile('imagen')) {
            $archivo = time() . '.' . $request->imagen->extension();
            $request->imagen->move(public_path('img/juguetes'), $archivo);
            $producto->imagen = 'img/juguetes/' . $archivo;
        }

        $producto->save();

        return redirect()->route('juguetes.admin')->with('success', 'Producto actualizado exitosamente');
    }

    // Eliminar producto
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();
        return redirect()->route('juguetes.admin')->with('success', 'Producto eliminado exitosamente');
    }

    // Buscar productos
    public function buscar(Request $request)
    {
        $query = $request->get('q');
        
        $productos = Producto::where('nombre', 'LIKE', "%{$query}%")
                    ->orWhere('descripcion', 'LIKE', "%{$query}%")
                    ->get();
        
        return view('juguetes.buscar', compact('productos', 'query'));
    }
}