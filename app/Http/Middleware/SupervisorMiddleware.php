<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SupervisorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        // Permitir a Administradores (idperfil = 1) y Supervisores (idperfil = 4)
        if (!in_array(Auth::user()->idperfil, [1, 4])) {
            return redirect('/')->with('error', 'No tienes permiso para acceder a esta sección.');
        }
        
        return $next($request);
    }
}