<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRepartidor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('persona')->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Por favor inicia sesión.');
        }

        // Verificar si es repartidor
        if (!$user->repartidor) {
            return redirect()->route('home')->with('error', 'No tienes permisos de repartidor.');
        }

        return $next($request);
    }
}
