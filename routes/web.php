<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CajeroController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\RepartidorController;
use App\Http\Controllers\PrincipalController;
use Illuminate\Support\Facades\Route;

// Vista principal (landing page)
Route::get('/', [PrincipalController::class, 'index'])->name('home');

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas para validación AJAX (sin autenticación)
Route::post('/check-email', [AuthController::class, 'checkEmail']);
Route::post('/check-phone', [AuthController::class, 'checkPhone']);

// Rutas API para el dashboard del admin
Route::prefix('api')->group(function () {
    Route::get('/admin/estadisticas', [AdminController::class, 'estadisticas']);
    Route::get('/admin/pedidos-recientes', [AdminController::class, 'pedidosRecientes']);
    Route::get('/admin/clientes-pendientes', [AdminController::class, 'clientesPendientes']);
});

// Ruta para el menú público (sin autenticación)
Route::get('/menu', [ClienteController::class, 'menuPublico'])->name('menu.publico');

// Rutas protegidas
Route::middleware(['auth:persona'])->group(function () {
    // Admin - Con verificación de rol
    Route::prefix('admin')->middleware(['check.admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/empleados', [AdminController::class, 'empleados'])->name('admin.empleados');
        Route::get('/clientes', [AdminController::class, 'clientes'])->name('admin.clientes');
        Route::get('/repartidores', [AdminController::class, 'repartidores'])->name('admin.repartidores');
        Route::get('/pedidos', [AdminController::class, 'pedidos'])->name('admin.pedidos');
        Route::get('/menu', [AdminController::class, 'menu'])->name('admin.menu');
        Route::get('/reportes', [AdminController::class, 'reportes'])->name('admin.reportes');

        // Rutas POST para admin
        Route::post('/empleados/crear', [AdminController::class, 'crearEmpleado'])->name('admin.crear-empleado');

        // Rutas para validación de clientes
        Route::post('/clientes/{id}/validar', [AdminController::class, 'validarCliente'])->name('admin.validar-cliente');
        Route::post('/clientes/{id}/invalidar', [AdminController::class, 'invalidarCliente'])->name('admin.invalidar-cliente');

        // Gestión de alimentos
        Route::get('/alimentos', [AdminController::class, 'indexAlimentos'])->name('admin.alimentos');
        Route::get('/alimentos/crear', [AdminController::class, 'createAlimento'])->name('admin.alimentos.create');
        Route::post('/alimentos', [AdminController::class, 'storeAlimento'])->name('admin.alimentos.store');
        Route::get('/alimentos/{id}/editar', [AdminController::class, 'editAlimento'])->name('admin.alimentos.edit');
        Route::put('/alimentos/{id}', [AdminController::class, 'updateAlimento'])->name('admin.alimentos.update');
        Route::delete('/alimentos/{id}', [AdminController::class, 'destroyAlimento'])->name('admin.alimentos.destroy');
    });

    // Cajero - Con verificación de rol
    Route::prefix('cajero')->middleware(['check.cajero'])->group(function () {
        Route::get('/dashboard', [CajeroController::class, 'dashboard'])->name('cajero.dashboard');
        Route::get('/pedidos', [CajeroController::class, 'pedidos'])->name('cajero.pedidos');
        Route::get('/crear-pedido', [CajeroController::class, 'crearPedido'])->name('cajero.crear-pedido');

        // Rutas POST para cajero
        Route::post('/pedidos/crear', [CajeroController::class, 'guardarPedido'])->name('cajero.guardar-pedido');
        Route::post('/pedidos/{pedidoId}/asignar-repartidor', [CajeroController::class, 'asignarRepartidor'])->name('cajero.asignar-repartidor');
        Route::post('/pedidos/{pedidoId}/estado', [CajeroController::class, 'actualizarEstadoPedido'])->name('cajero.actualizar-estado-pedido');
    });

    // Cliente - Con verificación de rol y validación
    Route::prefix('cliente')->middleware(['check.cliente'])->group(function () {
        Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('cliente.dashboard');
        Route::get('/menu', [ClienteController::class, 'menu'])->name('cliente.menu');
        Route::get('/mis-pedidos', [ClienteController::class, 'misPedidos'])->name('cliente.mis-pedidos');
        Route::get('/perfil', [ClienteController::class, 'perfil'])->name('cliente.perfil');

        // Rutas POST para cliente
        Route::post('/realizar-pedido', [ClienteController::class, 'realizarPedido'])->name('cliente.realizar-pedido');
        Route::post('/actualizar-perfil', [ClienteController::class, 'actualizarPerfil'])->name('cliente.actualizar-perfil');
        Route::get('/cliente/obtener-menu', [ClienteController::class, 'obtenerMenu'])->name('cliente.obtenerMenu');
    });
    // Obtener pedidos del cliente autenticado
    Route::get('/cliente/obtenerPedidos', [ClienteController::class, 'obtenerPedidos'])
         ->name('cliente.obtenerPedidos')
         ->middleware('auth');

    // Ver un pedido
    Route::get('/cliente/pedido/{id}', [ClienteController::class, 'verPedido'])
         ->name('cliente.verPedido')
         ->middleware('auth');
         // Obtener pedidos para AJAX del dashboard del cliente
    Route::get('/cliente/obtener-pedidos', [ClienteController::class, 'obtenerPedidos'])->name('cliente.obtenerPedidos');



    // Repartidor - Con verificación de rol
    Route::prefix('repartidor')->middleware(['check.repartidor'])->group(function () {
        Route::get('/dashboard', [RepartidorController::class, 'dashboard'])->name('repartidor.dashboard');
        Route::get('/historial', [RepartidorController::class, 'historial'])->name('repartidor.historial');

        // Rutas POST para repartidor
        Route::post('/pedidos/{pedidoId}/aceptar', [RepartidorController::class, 'aceptarPedido'])->name('repartidor.aceptar-pedido');
        Route::post('/pedidos/{pedidoId}/iniciar-entrega', [RepartidorController::class, 'iniciarEntrega'])->name('repartidor.iniciar-entrega');
        Route::post('/pedidos/{pedidoId}/completar-entrega', [RepartidorController::class, 'completarEntrega'])->name('repartidor.completar-entrega');
        Route::post('/actualizar-estado', [RepartidorController::class, 'actualizarEstado'])->name('repartidor.actualizar-estado');
    });
});
