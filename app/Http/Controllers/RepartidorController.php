<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class RepartidorController extends Controller
{
    public function dashboard()
    {
        $repartidor = auth()->user();

        // 🔹 Pedidos asignados o en camino
        $pedidosAsignados = Pedido::whereIn('estado_pedido_id', ['asignado', 'en_camino'])
            ->whereHas('asignacion', function ($query) use ($repartidor) {
                $query->where('repartidor_id', $repartidor->id);
            })
            ->get();

        // 🔹 Pedidos completados (entregados)
        $pedidosCompletados = Pedido::where('estado_pedido_id', 'entregado')
            ->whereHas('asignacion', function ($query) use ($repartidor) {
                $query->where('repartidor_id', $repartidor->id);
            })
            ->count();

        return view('repartidor.dashboard', compact('pedidosAsignados', 'pedidosCompletados'));
    }

    public function historial()
    {
        $repartidor = auth()->user();

        $pedidos = Pedido::whereHas('asignacion', function ($query) use ($repartidor) {
                $query->where('repartidor_id', $repartidor->id);
            })
            ->latest()
            ->get();

        return view('repartidor.historial', compact('pedidos'));
    }

    public function aceptarPedido(Request $request, $pedidoId)
    {
        $pedido = Pedido::findOrFail($pedidoId);
        $pedido->estado_pedido_id = 'asignado';
        $pedido->save();

        return back()->with('success', 'Pedido aceptado');
    }

    public function iniciarEntrega(Request $request, $pedidoId)
    {
        $pedido = Pedido::findOrFail($pedidoId);
        $pedido->estado_pedido_id = 'en_camino';
        $pedido->save();

        return back()->with('success', 'Entrega iniciada');
    }

    public function completarEntrega(Request $request, $pedidoId)
    {
        $pedido = Pedido::findOrFail($pedidoId);
        $pedido->estado_pedido_id = 'entregado';
        $pedido->save();

        return back()->with('success', 'Entrega completada');
    }

    public function actualizarEstado(Request $request)
    {
        $repartidor = auth()->user();
        $repartidor->estado = $request->estado;
        $repartidor->save();

        return back()->with('success', 'Estado actualizado');
    }
}
