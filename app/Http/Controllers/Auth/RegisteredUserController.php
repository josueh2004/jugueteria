<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Cliente;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Mail\BienvenidaMail;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'idperfil' => 5, // Cliente
        ]);

        // Crear cliente solo si no existe
        $clienteExistente = Cliente::where('email', $request->email)->first();
        
        if (!$clienteExistente) {
            Cliente::create([
                'nombre' => $request->name,
                'rfc' => substr('RFC' . uniqid(), 0, 13),
                'direccion' => 'Por definir',
                'telefono' => '0000000000',
                'email' => $request->email,
            ]);
        }

        event(new Registered($user));

        // ============================================
        // ENVIAR CORREO DE BIENVENIDA
        // ============================================
        try {
            Mail::to($user->email)->send(new BienvenidaMail($user));
        } catch (\Exception $e) {
            // Si falla el envío, no afecta el registro
            }

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}