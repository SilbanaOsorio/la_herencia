<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('persona')->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Por favor inicia sesión.');
        }

        // Verificar si es empleado y administrador
        if (!$user->empleado || !$user->empleado->tipoEmpleado) {
            return redirect()->route('home')->with('error', 'No tienes permisos de administrador.');
        }

        if ($user->empleado->tipoEmpleado->puesto !== 'Administrador') {
            return redirect()->route('home')->with('error', 'No tienes permisos de administrador.');
        }

        return $next($request);
    }
}
