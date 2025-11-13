@extends('layouts.cajero')

@section('title', 'Dashboard Cajero')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-brown">Dashboard - Cajero</h2>
        <div class="d-flex align-items-center">
            <span class="badge bg-success me-2">
                <i class="fas fa-circle me-1"></i>En línea
            </span>
            <span class="text-muted">{{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Pedidos Hoy</h5>
                            <h2 class="mb-0">15</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clipboard-list fa-2x opacity-50"></i>
                        </div>
                    </div>
                    <small>+2 desde ayer</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Ventas Hoy</h5>
                            <h2 class="mb-0">$2,580</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                        </div>
                    </div>
                    <small>+$350 desde ayer</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Pendientes</h5>
                            <h2 class="mb-0">3</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x opacity-50"></i>
                        </div>
                    </div>
                    <small>Por preparar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Clientes</h5>
                            <h2 class="mb-0">12</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x opacity-50"></i>
                        </div>
                    </div>
                    <small>Atendidos hoy</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Acciones Rápidas -->
        <div class="col-md-6 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('cajero.crear-pedido') }}" class="btn btn-brown btn-lg">
                            <i class="fas fa-plus-circle me-2"></i>Nuevo Pedido
                        </a>
                        <a href="{{ route('cajero.pedidos') }}" class="btn btn-outline-brown">
                            <i class="fas fa-clipboard-list me-2"></i>Ver Todos los Pedidos
                        </a>
                        <button class="btn btn-outline-brown">
                            <i class="fas fa-cash-register me-2"></i>Abrir Caja
                        </button>
                        <button class="btn btn-outline-brown">
                            <i class="fas fa-print me-2"></i>Reporte del Día
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pedidos Recientes -->
        <div class="col-md-6 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-clock me-2"></i>Pedidos Recientes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#10025 - Mesa 4</h6>
                                <small class="text-muted">2x Tacos, 1x Refresco</small>
                            </div>
                            <span class="badge bg-warning">Preparando</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#10024 - Domicilio</h6>
                                <small class="text-muted">1x Pizza, 2x Aguas</small>
                            </div>
                            <span class="badge bg-success">Entregado</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">#10023 - Mostrador</h6>
                                <small class="text-muted">3x Burritos</small>
                            </div>
                            <span class="badge bg-primary">Completado</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Información del Turno -->
    <div class="card card-custom">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-info-circle me-2"></i>Información del Turno
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Turno:</strong> Matutino (8:00 - 16:00)</p>
                    <p><strong>Cajero:</strong> {{ auth()->user()->nombre ?? 'Usuario' }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Inicio:</strong> 08:00 AM</p>
                    <p><strong>Transacciones:</strong> 15</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Efectivo:</strong> $1,250.00</p>
                    <p><strong>Tarjeta:</strong> $1,330.00</p>
                </div>
            </div>
        </div>
    </div>
@endsection
