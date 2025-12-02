<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Alimento;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Persona;
use App\Models\Empleado;
use App\Models\Repartidor;
use App\Models\CategoriaAlimento;
use App\Models\TipoEmpleado;
use App\Models\EstadoRepartidor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // API para estadísticas del dashboard
    public function estadisticas()
    {
        try {
            $totalPlatillos = Alimento::where('disponible', true)->count();
            $totalPedidosHoy = Pedido::whereDate('fecha', Carbon::today())->count();
            $totalClientes = Cliente::count();
            $ingresosHoy = Pedido::whereDate('fecha', Carbon::today())->sum('total');

            return response()->json([
                'totalPlatillos' => $totalPlatillos,
                'pedidosHoy' => $totalPedidosHoy,
                'totalClientes' => $totalClientes,
                'ingresosHoy' => $ingresosHoy
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'totalPlatillos' => 0,
                'pedidosHoy' => 0,
                'totalClientes' => 0,
                'ingresosHoy' => 0
            ]);
        }
    }

    // API para pedidos recientes
    public function pedidosRecientes()
    {
        try {
            $pedidos = Pedido::with(['cliente.persona', 'estadoPedido'])
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($pedido) {
                    return [
                        'id' => $pedido->id,
                        'cliente_nombre' => $pedido->cliente->persona->nombre . ' ' . $pedido->cliente->persona->apellido_paterno,
                        'total' => number_format($pedido->total, 2),
                        'estado' => $pedido->estadoPedido->nombre_estado
                    ];
                });

            return response()->json($pedidos);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    // API para clientes pendientes
    public function clientesPendientes()
    {
        try {
            $clientes = Cliente::with('persona')
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($cliente) {
                    return [
                        'nombre_completo' => $cliente->persona->nombre . ' ' . $cliente->persona->apellido_paterno,
                        'correo' => $cliente->persona->correo,
                        'telefono' => $cliente->persona->telefono
                    ];
                });

            return response()->json($clientes);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function validarCliente($id)
    {
        \Log::info("=== VALIDANDO CLIENTE ===");
        \Log::info("Cliente ID: " . $id);

        $cliente = Cliente::findOrFail($id);

        \Log::info("Antes de validar - Validado: " . ($cliente->validado ? 'SÍ' : 'NO'));

        $cliente->update(['validado' => true]);

        $cliente->refresh();

        \Log::info("Después de validar - Validado: " . ($cliente->validado ? 'SÍ' : 'NO'));
        \Log::info("=== CLIENTE VALIDADO ===");

        return redirect()->route('admin.clientes')->with('success', 'Cliente validado correctamente.');
    }

    public function invalidarCliente($id)
    {
        \Log::info("=== INVALIDANDO CLIENTE ===");
        \Log::info("Cliente ID: " . $id);

        $cliente = Cliente::findOrFail($id);

        \Log::info("Antes de invalidar - Validado: " . ($cliente->validado ? 'SÍ' : 'NO'));

        $cliente->update(['validado' => false]);

        $cliente->refresh();

        \Log::info("Después de invalidar - Validado: " . ($cliente->validado ? 'SÍ' : 'NO'));
        \Log::info("=== CLIENTE INVALIDADO ===");

        return redirect()->route('admin.clientes')->with('success', 'Cliente invalidado correctamente.');
    }

    // ========== MENÚ ==========
    public function menu()
    {
        $alimentos = Alimento::with('categoria')
            ->select('*')
            ->selectRaw('calcular_iva(precio) AS precio_iva')
            ->get();

        $categorias = CategoriaAlimento::all();

        return view('admin.menu', compact('alimentos', 'categorias'));
    }

    // ========== PEDIDOS ==========
    public function pedidos()
    {
        $pedidos = Pedido::with(['cliente.persona', 'estadoPedido'])->latest()->get();
        return view('admin.pedidos', compact('pedidos'));
    }

    // ========== CLIENTES ==========
    public function clientes()
    {
        \Log::info('Accediendo a la vista de clientes');

        $clientes = Cliente::with('persona')->get();

        \Log::info('Clientes encontrados: ' . $clientes->count());
        \Log::info('Clientes:', $clientes->toArray());

        return view('admin.clientes', compact('clientes'));
    }

    // ========== REPARTIDORES ==========
    public function repartidores()
    {
        $repartidores = Repartidor::with(['persona', 'estadoRepartidor'])->get();
        $estadosRepartidor = EstadoRepartidor::all();
        return view('admin.repartidores', compact('repartidores', 'estadosRepartidor'));
    }

    // ========== EMPLEADOS ==========
    public function empleados()
    {
        $empleados = Empleado::with(['persona', 'tipoEmpleado'])->get();
        $tiposEmpleado = TipoEmpleado::all();
        return view('admin.empleados', compact('empleados', 'tiposEmpleado'));
    }

    // ========== REPORTES ==========
    public function reportes()
    {
        $ventasHoy = Pedido::whereDate('fecha', Carbon::today())->sum('total');
        $pedidosHoy = Pedido::whereDate('fecha', Carbon::today())->count();
        $clientesNuevos = Cliente::whereDate('created_at', Carbon::today())->count();
        $ventasMes = Pedido::whereMonth('fecha', Carbon::now()->month)->sum('total');

        return view('admin.reportes', compact('ventasHoy', 'pedidosHoy', 'clientesNuevos', 'ventasMes'));
    }

    // ========== ALIMENTOS CRUD ==========

    public function indexAlimentos()
    {
        $alimentos = Alimento::with('categoria')
            ->select('alimentos.*')
            ->selectRaw('calcular_iva(precio) AS precio_iva')
            ->get();

        return view('admin.alimentos.index', compact('alimentos'));
    }

    public function createAlimento()
    {
        $categorias = CategoriaAlimento::all();
        return view('admin.alimentos.create', compact('categorias'));
    }

    public function storeAlimento(Request $request)
    {
        // ENVÍA LA IP REAL AL TRIGGER
        DB::statement("SET @ip_usuario = '" . $request->ip() . "'");

        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string',
            'categoria_id' => 'required|exists:categorias_alimentos,id'
        ]);

        Alimento::create([
            'nombre' => $request->nombre,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion,
            'categoria_id' => $request->categoria_id,
            'disponible' => true
        ]);

        return redirect()->route('admin.alimentos')->with('success', 'Alimento agregado correctamente.');
    }

    public function editAlimento($id)
    {
        $alimento = Alimento::findOrFail($id);
        $categorias = CategoriaAlimento::all();
        return view('admin.alimentos.edit', compact('alimento', 'categorias'));
    }

    public function updateAlimento(Request $request, $id)
    {
        // ENVÍA IP AL TRIGGER
        DB::statement("SET @ip_usuario = '" . $request->ip() . "'");

        $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string',
            'categoria_id' => 'required|exists:categorias_alimentos,id'
        ]);

        $alimento = Alimento::findOrFail($id);
        $alimento->update($request->all());

        return redirect()->route('admin.alimentos')->with('success', 'Alimento actualizado correctamente.');
    }

    public function destroyAlimento($id)
    {
        // ENVÍA IP AL TRIGGER
        DB::statement("SET @ip_usuario = '" . request()->ip() . "'");

        $alimento = Alimento::findOrFail($id);
        $alimento->delete();

        return redirect()->route('admin.alimentos')->with('success', 'Alimento eliminado correctamente.');
    }

    // ========== CREAR EMPLEADO ==========
    public function crearEmpleado(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'required|string|max:100',
            'telefono' => 'required|string|max:10',
            'correo' => 'required|email|unique:personas,correo',
            'contrasena' => 'required|min:6',
            'tipo_empleado_id' => 'required|exists:tipo_empleado,id'
        ]);

        $persona = Persona::create([
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena)
        ]);

        Empleado::create([
            'persona_id' => $persona->id,
            'tipo_empleado_id' => $request->tipo_empleado_id
        ]);

        return redirect()->route('admin.empleados')->with('success', 'Empleado creado correctamente.');
    }
}
