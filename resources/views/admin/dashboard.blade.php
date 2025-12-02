<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Administrador - LA HERENCIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
            --dark-brown: #654321;
            --cream: #F5F5DC;
            --beige: #F5DEB3;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .navbar-custom {
            background-color: var(--dark-brown) !important;
        }

        .sidebar {
            background-color: var(--dark-brown);
            color: white;
            min-height: calc(100vh - 56px);
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 2px 0;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--primary-brown);
        }

        .btn-primary {
            background-color: var(--primary-brown);
            border-color: var(--primary-brown);
        }

        .btn-primary:hover {
            background-color: var(--light-brown);
            border-color: var(--light-brown);
        }

        .text-brown {
            color: var(--primary-brown);
        }

        .bg-brown {
            background-color: var(--primary-brown);
        }

        .stats-card {
            background: linear-gradient(135deg, var(--primary-brown), var(--light-brown));
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.2s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card i {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        .stats-card .count {
            font-size: 2rem;
            font-weight: bold;
        }

        .card-custom {
            border-left: 4px solid var(--primary-brown);
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .quick-action-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .quick-action-card i {
            font-size: 2.5rem;
            color: var(--primary-brown);
            margin-bottom: 15px;
        }

        .table th {
            background-color: var(--beige);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }

        .status-pendiente {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-proceso {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-completado {
            background-color: #d4edda;
            color: #155724;
        }

        .loading {
            text-align: center;
            padding: 40px;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            color: var(--primary-brown);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-utensils"></i> LA HERENCIA - Administrador
            </a>
            <div class="navbar-nav ms-auto">
                <div class="dropdown">
                    <a href="#" class="nav-link dropdown-toggle text-white" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> Administrador
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="d-flex flex-column p-3">
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.menu') }}" class="nav-link">
                                <i class="fas fa-utensils me-2"></i> Menú
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pedidos') }}" class="nav-link">
                                <i class="fas fa-clipboard-list me-2"></i> Pedidos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.clientes') }}" class="nav-link">
                                <i class="fas fa-users me-2"></i> Clientes
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.repartidores') }}" class="nav-link">
                                <i class="fas fa-motorcycle me-2"></i> Repartidores
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.empleados') }}" class="nav-link">
                                <i class="fas fa-user-tie me-2"></i> Empleados
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reportes') }}" class="nav-link">
                                <i class="fas fa-chart-bar me-2"></i> Reportes
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-brown"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
                    <span class="text-muted" id="fechaActual"></span>
                </div>

                <!-- Estadísticas Principales -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="totalPlatillos">0</div>
                                    <div>Platillos Activos</div>
                                </div>
                                <i class="fas fa-utensils"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="totalPedidosHoy">0</div>
                                    <div>Pedidos Hoy</div>
                                </div>
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="totalClientes">0</div>
                                    <div>Clientes Registrados</div>
                                </div>
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="ingresosHoy">$0</div>
                                    <div>Ingresos Hoy</div>
                                </div>
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones Rápidas -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h4 class="text-brown mb-3">Acciones Rápidas</h4>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.pedidos') }}" class="text-decoration-none">
                            <div class="quick-action-card">
                                <i class="fas fa-plus-circle"></i>
                                <h6>Revisar Pedidos</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.menu') }}" class="text-decoration-none">
                            <div class="quick-action-card">
                                <i class="fas fa-utensils"></i>
                                <h6>Revisar Menú</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.clientes') }}" class="text-decoration-none">
                            <div class="quick-action-card">
                                <i class="fas fa-user-plus"></i>
                                <h6>Revisar Cliente</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.repartidores') }}" class="text-decoration-none">
                            <div class="quick-action-card">
                                <i class="fas fa-motorcycle"></i>
                                <h6>Revisar Repartidores</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.empleados') }}" class="text-decoration-none">
                            <div class="quick-action-card">
                                <i class="fas fa-user-tie"></i>
                                <h6>Revisar Empleados</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 mb-3">
                        <a href="{{ route('admin.reportes') }}" class="text-decoration-none">
                            <div class="quick-action-card">
                                <i class="fas fa-chart-bar"></i>
                                <h6>Ver Reportes</h6>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Contenido Principal -->
                <div class="row">
                    <!-- Pedidos Recientes -->
                    <div class="col-md-6 mb-4">
                        <div class="card card-custom h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Pedidos Recientes</h5>
                                <a href="{{ route('admin.pedidos') }}" class="btn btn-sm btn-outline-primary">Ver Todos</a>
                            </div>
                            <div class="card-body">
                                <div class="loading" id="loadingPedidos">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <p class="mt-2">Cargando pedidos...</p>
                                </div>
                                <div class="table-responsive" id="tablaPedidosContainer" style="display: none;">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Cliente</th>
                                                <th>Total</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablaPedidosRecientes">
                                            <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Clientes por Validar -->
                    <div class="col-md-6 mb-4">
                        <div class="card card-custom h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Clientes por Validar</h5>
                                <a href="{{ route('admin.clientes') }}" class="btn btn-sm btn-outline-primary">Ver Todos</a>
                            </div>
                            <div class="card-body">
                                <div class="loading" id="loadingClientes">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
                                    <p class="mt-2">Cargando clientes...</p>
                                </div>
                                <div id="tablaClientesContainer" style="display: none;">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Cliente</th>
                                                <th>Email</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablaClientesPendientes">
                                            <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas Adicionales -->
                <div class="row">
                    <!-- Estadísticas de Repartidores -->
                    <div class="col-md-6 mb-4">
                        <div class="card card-custom h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-motorcycle me-2"></i>Estadísticas de Repartidores</h5>
                                <a href="{{ route('admin.repartidores') }}" class="btn btn-sm btn-outline-primary">Ver Todos</a>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <h4 id="repartidoresActivos" class="text-brown">0</h4>
                                        <small class="text-muted">Activos</small>
                                    </div>
                                    <div class="col-md-4">
                                        <h4 id="repartidoresOcupados" class="text-brown">0</h4>
                                        <small class="text-muted">En Entrega</small>
                                    </div>
                                    <div class="col-md-4">
                                        <h4 id="entregasHoy" class="text-brown">0</h4>
                                        <small class="text-muted">Entregas Hoy</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Productos Populares -->
                    <div class="col-md-6 mb-4">
                        <div class="card card-custom h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-utensils me-2"></i>Productos Populares</h5>
                                <a href="{{ route('admin.menu') }}" class="btn btn-sm btn-outline-primary">Ver Menú</a>
                            </div>
                            <div class="card-body">
                                <div id="listaProductosPopulares">
                                    <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para el dashboard
        const dashboardData = {
            totalPlatillos: 0,
            totalPedidosHoy: 0,
            totalClientes: 0,
            ingresosHoy: 0,
            repartidoresActivos: 0,
            repartidoresOcupados: 0,
            entregasHoy: 0,
            pedidosRecientes: [],
            clientesPendientes: [],
            productosPopulares: []
        };

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            // Establecer fecha actual
            const fechaActual = new Date();
            document.getElementById('fechaActual').textContent = formatearFecha(fechaActual);

            // Cargar datos del dashboard
            cargarDashboard();
        });

        // Cargar datos del dashboard
        function cargarDashboard() {
            // Actualizar estadísticas principales
            document.getElementById('totalPlatillos').textContent = dashboardData.totalPlatillos;
            document.getElementById('totalPedidosHoy').textContent = dashboardData.totalPedidosHoy;
            document.getElementById('totalClientes').textContent = dashboardData.totalClientes;
            document.getElementById('ingresosHoy').textContent = `$${dashboardData.ingresosHoy.toLocaleString('es-MX', { minimumFractionDigits: 2 })}`;

            // Actualizar estadísticas de repartidores
            document.getElementById('repartidoresActivos').textContent = dashboardData.repartidoresActivos;
            document.getElementById('repartidoresOcupados').textContent = dashboardData.repartidoresOcupados;
            document.getElementById('entregasHoy').textContent = dashboardData.entregasHoy;

            // Cargar pedidos recientes
            mostrarPedidosRecientes();

            // Cargar clientes pendientes
            mostrarClientesPendientes();

            // Cargar productos populares
            mostrarProductosPopulares();
        }

        // Mostrar pedidos recientes
        function mostrarPedidosRecientes() {
            const container = document.getElementById('tablaPedidosContainer');
            const loading = document.getElementById('loadingPedidos');
            const tbody = document.getElementById('tablaPedidosRecientes');

            tbody.innerHTML = '';

            if (dashboardData.pedidosRecientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-3">No hay pedidos recientes</td></tr>';
            } else {
                dashboardData.pedidosRecientes.forEach(pedido => {
                    const fila = document.createElement('tr');
                    const claseEstado = `status-${pedido.estado}`;
                    const textoEstado = obtenerTextoEstado(pedido.estado);

                    fila.innerHTML = `
                        <td>#${pedido.id}</td>
                        <td>${pedido.cliente}</td>
                        <td>$${pedido.total.toLocaleString('es-MX', { minimumFractionDigits: 2 })}</td>
                        <td><span class="status-badge ${claseEstado}">${textoEstado}</span></td>
                    `;
                    tbody.appendChild(fila);
                });
            }

            loading.style.display = 'none';
            container.style.display = 'block';
        }

        // Mostrar clientes pendientes
        function mostrarClientesPendientes() {
            const container = document.getElementById('tablaClientesContainer');
            const loading = document.getElementById('loadingClientes');
            const tbody = document.getElementById('tablaClientesPendientes');

            tbody.innerHTML = '';

            if (dashboardData.clientesPendientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center py-3">No hay clientes pendientes de validación</td></tr>';
            } else {
                dashboardData.clientesPendientes.forEach(cliente => {
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                        <td>${cliente.nombre}</td>
                        <td>${cliente.email}</td>
                        <td>
                            <button class="btn btn-sm btn-success me-1" onclick="validarCliente('${cliente.email}')">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="rechazarCliente('${cliente.email}')">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(fila);
                });
            }

            loading.style.display = 'none';
            container.style.display = 'block';
        }

        // Mostrar productos populares
        function mostrarProductosPopulares() {
            const container = document.getElementById('listaProductosPopulares');
            container.innerHTML = '';

            dashboardData.productosPopulares.forEach(producto => {
                const item = document.createElement('div');
                item.className = 'd-flex justify-content-between align-items-center mb-3 pb-2 border-bottom';
                item.innerHTML = `
                    <div>
                        <h6 class="mb-1">${producto.nombre}</h6>
                        <small class="text-muted">${producto.vendidos} vendidos hoy</small>
                    </div>
                    <div>
                        <span class="badge bg-brown">Popular</span>
                    </div>
                `;
                container.appendChild(item);
            });
        }

        // Funciones auxiliares
        function formatearFecha(fecha) {
            return fecha.toLocaleDateString('es-ES', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }

        function obtenerTextoEstado(estado) {
            switch(estado) {
                case 'pendiente': return 'Pendiente';
                case 'proceso': return 'En Proceso';
                case 'completado': return 'Completado';
                default: return estado;
            }
        }

        function validarCliente(email) {
            // En una aplicación real, aquí harías una petición a la API
            alert(`Cliente con email ${email} validado correctamente`);
            // Recargar la lista de clientes pendientes
            cargarDashboard();
        }

        function rechazarCliente(email) {
            // En una aplicación real, aquí harías una petición a la API
            if (confirm(`¿Estás seguro de que deseas rechazar al cliente con email ${email}?`)) {
                alert(`Cliente con email ${email} rechazado`);
                // Recargar la lista de clientes pendientes
                cargarDashboard();
            }
        }
    </script>
</body>
</html>
