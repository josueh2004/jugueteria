<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        
        // Solo Administradores (idperfil = 1)
        if (Auth::user()->idperfil != 1) {
            return redirect('/')->with('error', 'No tienes permiso para acceder a esta sección.');
        }
        
        return $next($request);
    }
}