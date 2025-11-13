<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - LA HERENCIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary-brown: #8B4513; }
        .navbar-custom { background-color: var(--primary-brown) !important; }
        .card-custom { border-left: 4px solid var(--primary-brown); }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-0">
                <div class="d-flex flex-column p-3">
                    <h4 class="text-white mb-4">LA HERENCIA</h4>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu') }}" class="nav-link text-white">
                                <i class="fas fa-utensils me-2"></i> Menú
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pedidos') }}" class="nav-link text-white">
                                <i class="fas fa-clipboard-list me-2"></i> Pedidos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.clientes') }}" class="nav-link text-white">
                                <i class="fas fa-users me-2"></i> Clientes
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.repartidores') }}" class="nav-link text-white">
                                <i class="fas fa-motorcycle me-2"></i> Repartidores
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.empleados') }}" class="nav-link text-white">
                                <i class="fas fa-user-tie me-2"></i> Empleados
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reportes') }}" class="nav-link active">
                                <i class="fas fa-chart-bar me-2"></i> Reportes
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-brown">Reportes y Estadísticas</h2>
                    <span class="text-muted">Hoy: {{ date('d/m/Y') }}</span>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                                <h5>Ventas Hoy</h5>
                                <h3>${{ number_format($ventasHoy, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                                <h5>Pedidos Hoy</h5>
                                <h3>{{ $pedidosHoy }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <h5>Clientes Nuevos</h5>
                                <h3>{{ $clientesNuevos }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-2x mb-2"></i>
                                <h5>Ventas del Mes</h5>
                                <h3>${{ number_format($ventasMes, 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-custom">
                    <div class="card-body">
                        <h5 class="card-title">Reportes Detallados</h5>
                        <p class="text-muted">Próximamente tendrás reportes más detallados y gráficos interactivos.</p>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Reportes Disponibles</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">Reporte de Ventas Diarias</li>
                                            <li class="list-group-item">Reporte de Clientes Activos</li>
                                            <li class="list-group-item">Reporte de Productos Más Vendidos</li>
                                            <li class="list-group-item">Reporte de Pedidos por Repartidor</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6>Próximas Funcionalidades</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">Gráficos de Ventas</li>
                                            <li class="list-group-item">Exportación a Excel</li>
                                            <li class="list-group-item">Reportes Personalizados</li>
                                            <li class="list-group-item">Análisis de Tendencia</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
