<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pedido;
use App\Models\Persona;
use App\Models\Cliente;
use App\Models\CategoriaAlimento;
use App\Models\Alimento;

class ClienteController extends Controller
{
    public function dashboard()
    {
        $user = Auth::guard('persona')->user();
        $cliente = $user->cliente;

        $pedidosRecientes = Pedido::where('cliente_id', $cliente->id)
            ->with(['estadoPedido', 'metodoPago'])
            ->orderBy('fecha', 'desc')
            ->take(5)
            ->get();

        $totalPedidos = Pedido::where('cliente_id', $cliente->id)->count();

        $pedidosPendientes = Pedido::where('cliente_id', $cliente->id)
            ->whereHas('estadoPedido', function($q) {
                $q->where('nombre_estado', 'like', '%pendiente%')
                    ->orWhere('nombre_estado', 'like', '%preparación%')
                    ->orWhere('nombre_estado', 'like', '%en camino%');
            })->count();

        return view('cliente.dashboard', compact(
            'pedidosRecientes',
            'totalPedidos',
            'pedidosPendientes',
            'cliente'
        ));
    }

    public function menu()
    {
        $categorias = CategoriaAlimento::with(['alimentos' => function($q) {
            $q->where('disponible', true)
              ->select('alimentos.*')
              ->selectRaw('calcular_iva(precio) AS precio_iva');
        }])
        ->whereHas('alimentos', function($q) {
            $q->where('disponible', true);
        })
        ->get();

        return view('cliente.menu', compact('categorias'));
    }
    public function obtenerMenu()
    {
        // Obtener todos los alimentos disponibles con categoría
        $alimentos = Alimento::with('categoria')
            ->select('alimentos.*')
            ->selectRaw('calcular_iva(precio) AS precio_iva')
            ->where('disponible', true)
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'nombre' => $a->nombre,
                    'descripcion' => $a->descripcion,
                    'precio' => number_format($a->precio_iva, 2),
                    'categoria' => $a->categoria->categoria ?? 'Sin categoría',
                    'imagen' => $a->imagen ?? 'https://via.placeholder.com/300x200?text=LA+HERENCIA',
                    'disponible' => true
                ];
            });

        return response()->json($alimentos);
    }
    public function obtenerPedidos()
    {
        $user = Auth::guard('persona')->user();

        if (!$user || !$user->cliente) {
            return response()->json([]);
        }

        $cliente = $user->cliente;

        $pedidos = Pedido::where('cliente_id', $cliente->id)
            ->with(['estadoPedido'])
            ->orderBy('fecha', 'desc')
            ->take(5)
            ->get()
            ->map(function ($pedido) {
                return [
                    'id' => $pedido->id,
                    'fecha' => $pedido->fecha,
                    'total' => number_format($pedido->total, 2),
                    'estado' => $pedido->estadoPedido->nombre_estado,
                ];
            });

        return response()->json($pedidos);
    }
    public function verPedido($id)
    {
        $pedido = Pedido::with('detalles.alimento')
            ->where('cliente_id', auth()->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('cliente.verPedido', compact('pedido'));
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
        $user = Auth::guard('persona')->user();
        $cliente = $user->cliente;

        $validated = $request->validate([
            'items' => 'required|array',
            'metodo_pago' => 'required|string',
            'direccion_entrega' => 'required|string'
        ]);

        $pedido = new Pedido();
        $pedido->cliente_id = $cliente->id;
        $pedido->fecha = now();
        $pedido->total = $request->total;
        $pedido->metodo_pago_id = $request->metodo_pago === 'efectivo' ? 1 : 2;
        $pedido->estado_pedido_id = 1;
        $pedido->direccion_entrega = $request->direccion_entrega;
        $pedido->save();

        foreach ($request->items as $item) {
            $pedido->detalles()->create([
                'alimento_id' => $item['id'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio'],
                'subtotal' => $item['precio'] * $item['cantidad']
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pedido realizado con éxito',
            'pedido_id' => $pedido->id
        ]);
    }

    public function actualizarPerfil(Request $request)
    {
        $user = Auth::guard('persona')->user();
        $cliente = $user->cliente;

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:personas,email,' . $user->id,
            'telefono' => 'required|string|max:15',
            'direccion' => 'required|string|max:500'
        ]);

        $user->update([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'telefono' => $request->telefono
        ]);

        $cliente->update([
            'direccion' => $request->direccion
        ]);

        return back()->with('success', 'Perfil actualizado correctamente');
    }
}
