<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - LA HERENCIA</title>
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

        .card-custom {
            border-left: 4px solid var(--primary-brown);
            transition: all 0.3s ease;
        }

        .card-custom:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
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

        .filter-section {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .chart-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .report-list {
            list-style: none;
            padding-left: 0;
        }

        .report-list li {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s;
        }

        .report-list li:hover {
            background-color: var(--beige);
        }

        .report-list li:last-child {
            border-bottom: none;
        }

        .report-list li i {
            color: var(--primary-brown);
            margin-right: 10px;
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
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Configuración</a></li>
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
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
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
                    <h2 class="text-brown"><i class="fas fa-chart-bar me-2"></i>Reportes y Estadísticas</h2>
                    <span class="text-muted">Hoy: <span id="fechaActual"></span></span>
                </div>

                <!-- Filtros de Fecha -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="fechaInicio" class="form-label">Fecha Inicio</label>
                            <input type="date" class="form-control" id="fechaInicio">
                        </div>
                        <div class="col-md-3">
                            <label for="fechaFin" class="form-label">Fecha Fin</label>
                            <input type="date" class="form-control" id="fechaFin">
                        </div>
                        <div class="col-md-3">
                            <label for="tipoReporte" class="form-label">Tipo de Reporte</label>
                            <select class="form-select" id="tipoReporte">
                                <option value="ventas">Ventas</option>
                                <option value="pedidos">Pedidos</option>
                                <option value="clientes">Clientes</option>
                                <option value="repartidores">Repartidores</option>
                                <option value="productos">Productos</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary w-100" id="generarReporteBtn">
                                <i class="fas fa-filter me-2"></i> Generar Reporte
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="ventasHoy">$0</div>
                                    <div>Ventas Hoy</div>
                                </div>
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="pedidosHoy">0</div>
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
                                    <div class="count" id="clientesNuevos">0</div>
                                    <div>Clientes Nuevos</div>
                                </div>
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="ventasMes">$0</div>
                                    <div>Ventas del Mes</div>
                                </div>
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos y Reportes -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="chart-container">
                            <h5 class="text-brown mb-4">Ventas de los Últimos 7 Días</h5>
                            <div id="graficoVentas" style="height: 300px; background-color: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                <div class="text-center text-muted">
                                    <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                    <p>Gráfico de ventas se cargará aquí</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-custom h-100">
                            <div class="card-body">
                                <h5 class="card-title text-brown">Productos Más Vendidos</h5>
                                <div id="listaProductos" class="mt-3">
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-utensils fa-2x mb-2"></i>
                                        <p>Lista de productos populares</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reportes Detallados -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card card-custom">
                            <div class="card-body">
                                <h5 class="card-title text-brown">Reportes Disponibles</h5>
                                <ul class="report-list mt-3">
                                    <li>
                                        <i class="fas fa-file-alt"></i>
                                        <strong>Reporte de Ventas Diarias</strong>
                                        <button class="btn btn-sm btn-outline-primary float-end">Descargar</button>
                                    </li>
                                    <li>
                                        <i class="fas fa-users"></i>
                                        <strong>Reporte de Clientes Activos</strong>
                                        <button class="btn btn-sm btn-outline-primary float-end">Descargar</button>
                                    </li>
                                    <li>
                                        <i class="fas fa-utensils"></i>
                                        <strong>Reporte de Productos Más Vendidos</strong>
                                        <button class="btn btn-sm btn-outline-primary float-end">Descargar</button>
                                    </li>
                                    <li>
                                        <i class="fas fa-motorcycle"></i>
                                        <strong>Reporte de Pedidos por Repartidor</strong>
                                        <button class="btn btn-sm btn-outline-primary float-end">Descargar</button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-custom">
                            <div class="card-body">
                                <h5 class="card-title text-brown">Próximas Funcionalidades</h5>
                                <ul class="report-list mt-3">
                                    <li>
                                        <i class="fas fa-chart-pie"></i>
                                        <strong>Gráficos de Ventas Interactivos</strong>
                                        <span class="badge bg-secondary float-end">Próximamente</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-file-excel"></i>
                                        <strong>Exportación a Excel</strong>
                                        <span class="badge bg-secondary float-end">Próximamente</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-cogs"></i>
                                        <strong>Reportes Personalizados</strong>
                                        <span class="badge bg-secondary float-end">Próximamente</span>
                                    </li>
                                    <li>
                                        <i class="fas fa-chart-line"></i>
                                        <strong>Análisis de Tendencia</strong>
                                        <span class="badge bg-secondary float-end">Próximamente</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Datos -->
                <div class="card card-custom mt-4">
                    <div class="card-body">
                        <h5 class="card-title text-brown">Datos Detallados de Ventas</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Pedidos</th>
                                        <th>Ventas Totales</th>
                                        <th>Clientes Atendidos</th>
                                        <th>Promedio por Pedido</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaVentas">
                                    <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para los reportes
        const reportesData = {
            ventasHoy: 0,
            pedidosHoy: 0,
            clientesNuevos: 0,
            ventasMes: 0,
            ventasSemana: [],
            productosPopulares: []
        };

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            // Establecer fecha actual
            const fechaActual = new Date();
            document.getElementById('fechaActual').textContent = formatearFecha(fechaActual);

            // Establecer fechas por defecto en los filtros (última semana)
            const fechaFin = new Date();
            const fechaInicio = new Date();
            fechaInicio.setDate(fechaInicio.getDate() - 7);

            document.getElementById('fechaInicio').value = fechaInicio.toISOString().split('T')[0];
            document.getElementById('fechaFin').value = fechaFin.toISOString().split('T')[0];

            // Cargar datos iniciales
            cargarEstadisticas();
            cargarTablaVentas();
            cargarProductosPopulares();

            // Inicializar event listeners
            inicializarEventListeners();
        });

        // Cargar estadísticas
        function cargarEstadisticas() {
            document.getElementById('ventasHoy').textContent = `$${reportesData.ventasHoy.toLocaleString('es-MX', { minimumFractionDigits: 2 })}`;
            document.getElementById('pedidosHoy').textContent = reportesData.pedidosHoy;
            document.getElementById('clientesNuevos').textContent = reportesData.clientesNuevos;
            document.getElementById('ventasMes').textContent = `$${reportesData.ventasMes.toLocaleString('es-MX', { minimumFractionDigits: 2 })}`;
        }

        // Cargar tabla de ventas
        function cargarTablaVentas() {
            const tbody = document.getElementById('tablaVentas');
            tbody.innerHTML = '';

            reportesData.ventasSemana.forEach(dia => {
                const promedio = dia.ventas / dia.pedidos;
                const fila = document.createElement('tr');
                fila.innerHTML = `
                    <td>${formatearFecha(new Date(dia.fecha))}</td>
                    <td>${dia.pedidos}</td>
                    <td>$${dia.ventas.toLocaleString('es-MX', { minimumFractionDigits: 2 })}</td>
                    <td>${dia.clientes}</td>
                    <td>$${promedio.toLocaleString('es-MX', { minimumFractionDigits: 2 })}</td>
                `;
                tbody.appendChild(fila);
            });
        }

        // Cargar productos populares
        function cargarProductosPopulares() {
            const container = document.getElementById('listaProductos');
            container.innerHTML = '';

            reportesData.productosPopulares.forEach(producto => {
                const item = document.createElement('div');
                item.className = 'd-flex justify-content-between align-items-center mb-3 pb-2 border-bottom';
                item.innerHTML = `
                    <div>
                        <h6 class="mb-1">${producto.nombre}</h6>
                        <small class="text-muted">${producto.vendidos} vendidos</small>
                    </div>
                    <div class="text-end">
                        <strong>$${producto.ingresos.toLocaleString('es-MX')}</strong>
                    </div>
                `;
                container.appendChild(item);
            });
        }

        // Inicializar event listeners
        function inicializarEventListeners() {
            document.getElementById('generarReporteBtn').addEventListener('click', function() {
                const fechaInicio = document.getElementById('fechaInicio').value;
                const fechaFin = document.getElementById('fechaFin').value;
                const tipoReporte = document.getElementById('tipoReporte').value;

                // En una aplicación real, aquí harías una petición a la API
                alert(`Generando reporte de ${tipoReporte} desde ${fechaInicio} hasta ${fechaFin}`);
            });

            // Botones de descarga de reportes
            document.querySelectorAll('.btn-outline-primary').forEach(btn => {
                btn.addEventListener('click', function() {
                    const tipoReporte = this.parentElement.querySelector('strong').textContent;
                    alert(`Descargando: ${tipoReporte}`);
                });
            });
        }

        // Funciones auxiliares
        function formatearFecha(fecha) {
            return fecha.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }
    </script>
</body>
</html>
