<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::middleware(['auth:sanctum'])->group(function () {
    // Rutas API para el dashboard del admin
    Route::get('/admin/estadisticas', [AdminController::class, 'estadisticas']);
    Route::get('/admin/pedidos-recientes', [AdminController::class, 'pedidosRecientes']);
    Route::get('/admin/clientes-pendientes', [AdminController::class, 'clientesPendientes']);
});
