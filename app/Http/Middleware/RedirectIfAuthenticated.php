<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        if (Auth::check()) {
            // Redirigir a dashboard según el rol
            $user = Auth::user();
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'cajero':
                    return redirect()->route('cajero.dashboard');
                case 'cliente':
                    return redirect()->route('cliente.dashboard');
                case 'repartidor':
                    return redirect()->route('repartidor.dashboard');
                default:
                    return redirect()->route('home');
            }
        }

        return $next($request);
    }
}
