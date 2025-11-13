<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pedido;
use App\Models\Persona;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function dashboard()
    {
        // Obtener el cliente autenticado
        $user = Auth::guard('persona')->user();
        $cliente = $user->cliente;

        if (!$cliente) {
            return redirect()->route('home')->with('error', 'Cliente no encontrado.');
        }

        // Obtener pedidos recientes del cliente (últimos 5 pedidos)
        $pedidosRecientes = Pedido::where('cliente_id', $cliente->id)
            ->with(['estadoPedido', 'metodoPago'])
            ->orderBy('fecha', 'desc')
            ->take(5)
            ->get();

        // Obtener estadísticas del cliente
        $totalPedidos = Pedido::where('cliente_id', $cliente->id)->count();
        $pedidosPendientes = Pedido::where('cliente_id', $cliente->id)
            ->whereHas('estadoPedido', function($query) {
                $query->where('nombre_estado', 'like', '%pendiente%')
                      ->orWhere('nombre_estado', 'like', '%preparación%')
                      ->orWhere('nombre_estado', 'like', '%en camino%');
            })
            ->count();

        return view('cliente.dashboard', compact(
            'pedidosRecientes',
            'totalPedidos',
            'pedidosPendientes',
            'cliente'
        ));
    }

    public function menu()
    {
        // Tu código existente para el menú
        $categorias = \App\Models\CategoriaAlimento::with('alimentos')->get();
        return view('cliente.menu', compact('categorias'));
    }

    public function misPedidos()
    {
        $user = Auth::guard('persona')->user();
        $cliente = $user->cliente;

        $pedidos = Pedido::where('cliente_id', $cliente->id)
            ->with(['estadoPedido', 'metodoPago', 'detalles.alimento'])
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('cliente.mis-pedidos', compact('pedidos'));
    }

    public function perfil()
    {
        $user = Auth::guard('persona')->user();
        $cliente = $user->cliente;

        return view('cliente.perfil', compact('user', 'cliente'));
    }

    public function realizarPedido(Request $request)
    {
        // Tu código existente para realizar pedidos
    }

    public function actualizarPerfil(Request $request)
    {
        // Tu código existente para actualizar perfil
    }

    public function menuPublico()
    {
        $categorias = \App\Models\CategoriaAlimento::with('alimentos')->get();
        return view('menu-publico', compact('categorias'));
    }
}
