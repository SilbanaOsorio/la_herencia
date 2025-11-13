<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckCliente
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('persona')->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Por favor inicia sesión.');
        }

        // Verificar si es cliente
        if (!$user->cliente) {
            return redirect()->route('home')->with('error', 'No tienes permisos de cliente.');
        }

        // Opcional: Verificar si el cliente está validado
        if (!$user->cliente->validado) {
            return redirect()->route('home')->with('error', 'Tu cuenta de cliente está pendiente de validación.');
        }

        return $next($request);
    }
}
