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
        }
        .card-counter {
            box-shadow: 2px 2px 10px #DADADA;
            margin: 5px;
            padding: 20px 10px;
            border-radius: 5px;
            height: 100px;
        }
        .card-counter.primary { background-color: var(--primary-brown); color: #FFF; }
        .card-counter.success { background-color: #28a745; color: #FFF; }
        .card-counter.info { background-color: #17a2b8; color: #FFF; }
        .card-counter.warning { background-color: #ffc107; color: #000; }
        .card-counter i { font-size: 2em; opacity: 0.7; }
        .card-counter .count-numbers { font-size: 2em; display: block; }
        .card-counter .count-name { font-style: italic; opacity: 0.8; display: block; font-size: 1em; }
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
                            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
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
                            <a href="{{ route('admin.reportes') }}" class="nav-link text-white">
                                <i class="fas fa-chart-bar me-2"></i> Reportes
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-brown">Dashboard</h2>
                    <span class="text-muted">Hoy: {{ date('d/m/Y') }}</span>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card-counter primary">
                            <i class="fas fa-utensils"></i>
                            <span class="count-numbers" id="totalPlatillos">0</span>
                            <span class="count-name">Platillos Activos</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-counter success">
                            <i class="fas fa-clipboard-list"></i>
                            <span class="count-numbers" id="totalPedidosHoy">0</span>
                            <span class="count-name">Pedidos Hoy</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-counter info">
                            <i class="fas fa-users"></i>
                            <span class="count-numbers" id="totalClientes">0</span>
                            <span class="count-name">Clientes Registrados</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-counter warning">
                            <i class="fas fa-dollar-sign"></i>
                            <span class="count-numbers" id="ingresosHoy">$0</span>
                            <span class="count-name">Ingresos Hoy</span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <h5 class="mb-0"><i class="fas fa-clipboard-list me-2"></i>Pedidos Recientes</h5>
                            </div>
                            <div class="card-body">
                                <div id="loadingPedidos" class="text-center py-3">
                                    <div class="spinner-border text-dark" role="status"></div>
                                    <p class="mt-2">Cargando pedidos...</p>
                                </div>
                                <div id="tablaPedidosContainer" style="display: none;">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Cliente</th>
                                                <th>Total</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablaPedidosRecientes"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-dark text-white">
                                <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Clientes por Validar</h5>
                            </div>
                            <div class="card-body">
                                <div id="loadingClientes" class="text-center py-3">
                                    <div class="spinner-border text-dark" role="status"></div>
                                    <p class="mt-2">Cargando clientes...</p>
                                </div>
                                <div id="tablaClientesContainer" style="display: none;">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Cliente</th>
                                                <th>Email</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablaClientesPendientes"></tbody>
                                    </table>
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
        document.addEventListener('DOMContentLoaded', function() {
            cargarDashboard();
        });

        async function cargarDashboard() {
            try {
                // Cargar estadísticas
                const statsResponse = await fetch('/api/admin/estadisticas');
                const stats = await statsResponse.json();

                document.getElementById('totalPlatillos').textContent = stats.totalPlatillos || 0;
                document.getElementById('totalPedidosHoy').textContent = stats.pedidosHoy || 0;
                document.getElementById('totalClientes').textContent = stats.totalClientes || 0;
                document.getElementById('ingresosHoy').textContent = `$${stats.ingresosHoy || 0}`;

                // Cargar pedidos recientes
                const pedidosResponse = await fetch('/api/admin/pedidos-recientes');
                const pedidos = await pedidosResponse.json();
                mostrarPedidosRecientes(pedidos);

                // Cargar clientes pendientes
                const clientesResponse = await fetch('/api/admin/clientes-pendientes');
                const clientes = await clientesResponse.json();
                mostrarClientesPendientes(clientes);

            } catch (error) {
                console.error('Error cargando dashboard:', error);
            }
        }

        function mostrarPedidosRecientes(pedidos) {
            const container = document.getElementById('tablaPedidosContainer');
            const loading = document.getElementById('loadingPedidos');
            const tbody = document.getElementById('tablaPedidosRecientes');

            tbody.innerHTML = '';

            if (pedidos.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">No hay pedidos recientes</td></tr>';
            } else {
                pedidos.forEach(pedido => {
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                        <td>#${pedido.id}</td>
                        <td>${pedido.cliente_nombre}</td>
                        <td>$${pedido.total}</td>
                        <td><span class="badge bg-secondary">${pedido.estado}</span></td>
                    `;
                    tbody.appendChild(fila);
                });
            }

            loading.style.display = 'none';
            container.style.display = 'block';
        }

        function mostrarClientesPendientes(clientes) {
            const container = document.getElementById('tablaClientesContainer');
            const loading = document.getElementById('loadingClientes');
            const tbody = document.getElementById('tablaClientesPendientes');

            tbody.innerHTML = '';

            if (clientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No hay clientes pendientes</td></tr>';
            } else {
                clientes.forEach(cliente => {
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                        <td>${cliente.nombre_completo}</td>
                        <td>${cliente.correo}</td>
                        <td>
                            <button class="btn btn-sm btn-primary">Validar</button>
                        </td>
                    `;
                    tbody.appendChild(fila);
                });
            }

            loading.style.display = 'none';
            container.style.display = 'block';
        }
    </script>
</body>
</html>
