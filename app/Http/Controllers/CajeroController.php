<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\User;

class CajeroController extends Controller
{
    public function dashboard()
    {
        $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();
        $pedidosHoy = Pedido::whereDate('created_at', today())->count();
        $ingresosHoy = Pedido::whereDate('created_at', today())->sum('total');

        return view('cajero.dashboard', compact('pedidosPendientes', 'pedidosHoy', 'ingresosHoy'));
    }

    public function pedidos()
    {
        $pedidos = Pedido::with(['user', 'repartidor'])->latest()->get();
        $repartidores = User::where('role', 'repartidor')->get();

        return view('cajero.pedidos', compact('pedidos', 'repartidores'));
    }

    public function crearPedido()
    {
        $productos = [
            'bebidas' => [
                ['id' => 1, 'nombre' => 'Jugo Natural', 'precio' => 30],
                ['id' => 2, 'nombre' => 'Limonada', 'precio' => 25],
                ['id' => 3, 'nombre' => 'Naranjada', 'precio' => 25],
                ['id' => 4, 'nombre' => 'Refresco', 'precio' => 20],
                ['id' => 5, 'nombre' => 'Agua', 'precio' => 15],
                ['id' => 6, 'nombre' => 'Café', 'precio' => 25],
            ]
        ];

        return view('cajero.crear-pedido', compact('productos'));
    }

    public function guardarPedido(Request $request)
    {
        // Lógica para guardar pedido
        return redirect()->route('cajero.pedidos')->with('success', 'Pedido creado exitosamente');
    }

    public function asignarRepartidor(Request $request, $pedidoId)
    {
        // Lógica para asignar repartidor
        return back()->with('success', 'Repartidor asignado correctamente');
    }

    public function actualizarEstadoPedido(Request $request, $pedidoId)
    {
        // Lógica para actualizar estado del pedido
        return back()->with('success', 'Estado del pedido actualizado');
    }
}
