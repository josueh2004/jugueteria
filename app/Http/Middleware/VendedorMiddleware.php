<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VendedorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        // Permitir a Administradores (idperfil = 1) y Vendedores (idperfil = 3)
        if (!in_array(Auth::user()->idperfil, [1, 3])) {
            return redirect('/')->with('error', 'No tienes permiso para acceder a esta sección.');
        }
        
        return $next($request);
    }
}