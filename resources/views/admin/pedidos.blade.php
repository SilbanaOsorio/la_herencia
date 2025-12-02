<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos - LA HERENCIA</title>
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

        .status-preparando {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-en-camino {
            background-color: #cce7ff;
            color: #004085;
        }

        .status-entregado {
            background-color: #d4edda;
            color: #155724;
        }

        .status-cancelado {
            background-color: #f8d7da;
            color: #721c24;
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

        .order-details {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin-top: 10px;
        }

        .order-item {
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }

        .order-item:last-child {
            border-bottom: none;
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
                            <a href="{{ route('admin.pedidos') }}" class="nav-link active">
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
                    <h2 class="text-brown"><i class="fas fa-clipboard-list me-2"></i>Gestión de Pedidos</h2>
                    <div>
                        <button class="btn btn-primary" id="exportBtn">
                            <i class="fas fa-download me-2"></i> Exportar
                        </button>
                        <button class="btn btn-outline-primary ms-2" id="refreshBtn">
                            <i class="fas fa-sync-alt me-2"></i> Actualizar
                        </button>
                    </div>
                </div>

                <!-- Estadísticas Rápidas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="totalPedidos">0</div>
                                    <div>Total Pedidos</div>
                                </div>
                                <i class="fas fa-clipboard-list"></i>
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
                                <i class="fas fa-shopping-bag"></i>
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
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="pedidosPendientes">0</div>
                                    <div>Pendientes</div>
                                </div>
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="estadoFilter" class="form-label">Estado del Pedido</label>
                            <select class="form-select" id="estadoFilter">
                                <option value="">Todos los estados</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="preparando">Preparando</option>
                                <option value="en_camino">En Camino</option>
                                <option value="entregado">Entregado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="fechaFilter" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="fechaFilter">
                        </div>
                        <div class="col-md-3">
                            <label for="clienteFilter" class="form-label">Cliente</label>
                            <input type="text" class="form-control" id="clienteFilter" placeholder="Buscar cliente...">
                        </div>
                        <div class="col-md-3">
                            <label for="ordenFilter" class="form-label">Ordenar por</label>
                            <select class="form-select" id="ordenFilter">
                                <option value="fecha_desc">Más recientes primero</option>
                                <option value="fecha_asc">Más antiguos primero</option>
                                <option value="total_desc">Mayor monto primero</option>
                                <option value="total_asc">Menor monto primero</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 d-flex justify-content-end">
                            <button class="btn btn-outline-secondary me-2" id="resetFilters">
                                <i class="fas fa-redo me-2"></i> Limpiar Filtros
                            </button>
                            <button class="btn btn-primary" id="applyFilters">
                                <i class="fas fa-filter me-2"></i> Aplicar Filtros
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Pedidos -->
                <div class="card card-custom">
                    <div class="card-body">
                        <div class="loading" id="loadingPedidos">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="mt-2">Cargando pedidos...</p>
                        </div>
                        <div class="table-responsive" id="tablaPedidosContainer" style="display: none;">
                            <table class="table table-hover" id="pedidosTable">
                                <thead>
                                    <tr>
                                        <th>ID Pedido</th>
                                        <th>Cliente</th>
                                        <th>Fecha</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                        <th>Método Pago</th>
                                        <th>Repartidor</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="pedidosTableBody">
                                    <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center" id="paginationPedidos">
                                <!-- La paginación se generará dinámicamente con JavaScript -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Detalles del Pedido -->
    <div class="modal fade" id="detallesPedidoModal" tabindex="-1" aria-labelledby="detallesPedidoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-brown" id="detallesPedidoModalLabel">Detalles del Pedido #<span id="pedidoId"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Información del Cliente</h6>
                            <p><strong>Nombre:</strong> <span id="clienteNombre"></span></p>
                            <p><strong>Teléfono:</strong> <span id="clienteTelefono"></span></p>
                            <p><strong>Dirección:</strong> <span id="clienteDireccion"></span></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Información del Pedido</h6>
                            <p><strong>Fecha:</strong> <span id="pedidoFecha"></span></p>
                            <p><strong>Método de Pago:</strong> <span id="pedidoMetodoPago"></span></p>
                            <p><strong>Estado:</strong> <span id="pedidoEstado"></span></p>
                        </div>
                    </div>

                    <h6>Items del Pedido</h6>
                    <div class="order-details" id="pedidoItems">
                        <!-- Los items se cargarán dinámicamente -->
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6>Resumen del Pedido</h6>
                            <p><strong>Subtotal:</strong> $<span id="pedidoSubtotal">0.00</span></p>
                            <p><strong>Envío:</strong> $<span id="pedidoEnvio">0.00</span></p>
                            <p><strong>Total:</strong> $<span id="pedidoTotal">0.00</span></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Actualizar Estado</h6>
                            <div class="input-group mb-3">
                                <select class="form-select" id="cambiarEstado">
                                    <option value="pendiente">Pendiente</option>
                                    <option value="preparando">Preparando</option>
                                    <option value="en_camino">En Camino</option>
                                    <option value="entregado">Entregado</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                                <button class="btn btn-primary" type="button" id="actualizarEstadoBtn">Actualizar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="imprimirPedidoBtn">
                        <i class="fas fa-print me-2"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para los pedidos
        const pedidosData = []
            }
        ];

        // Variables globales
        let pedidoActual = null;
        let currentPage = 0;
        const itemsPerPage = 0;

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            cargarPedidos();
            inicializarEventListeners();
            actualizarEstadisticas();
        });

        // Cargar pedidos en la tabla
        function cargarPedidos(filtros = {}) {
            const loading = document.getElementById('loadingPedidos');
            const container = document.getElementById('tablaPedidosContainer');
            const tbody = document.getElementById('pedidosTableBody');

            loading.style.display = 'block';
            container.style.display = 'none';
            tbody.innerHTML = '';

            // Aplicar filtros
            let datosFiltrados = pedidosData.filter(pedido => {
                let coincide = true;

                // Filtro por estado
                if (filtros.estado && pedido.estado !== filtros.estado) {
                    coincide = false;
                }

                // Filtro por fecha
                if (filtros.fecha) {
                    const fechaPedido = new Date(pedido.fecha).toISOString().split('T')[0];
                    if (fechaPedido !== filtros.fecha) {
                        coincide = false;
                    }
                }

                // Filtro por cliente
                if (filtros.cliente) {
                    const busqueda = filtros.cliente.toLowerCase();
                    if (!pedido.cliente.nombre.toLowerCase().includes(busqueda)) {
                        coincide = false;
                    }
                }

                return coincide;
            });

            // Aplicar ordenamiento
            if (filtros.orden) {
                switch(filtros.orden) {
                    case 'fecha_desc':
                        datosFiltrados.sort((a, b) => new Date(b.fecha) - new Date(a.fecha));
                        break;
                    case 'fecha_asc':
                        datosFiltrados.sort((a, b) => new Date(a.fecha) - new Date(b.fecha));
                        break;
                    case 'total_desc':
                        datosFiltrados.sort((a, b) => b.total - a.total);
                        break;
                    case 'total_asc':
                        datosFiltrados.sort((a, b) => a.total - b.total);
                        break;
                }
            }

            // Calcular paginación
            const totalPages = Math.ceil(datosFiltrados.length / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const datosPaginados = datosFiltrados.slice(startIndex, endIndex);

            // Generar filas de la tabla
            if (datosPaginados.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-search fa-2x text-muted mb-2"></i>
                            <p class="text-muted">No se encontraron pedidos que coincidan con los criterios de búsqueda.</p>
                        </td>
                    </tr>
                `;
            } else {
                datosPaginados.forEach(pedido => {
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                        <td>#${pedido.id}</td>
                        <td>${pedido.cliente.nombre}</td>
                        <td>${formatearFecha(pedido.fecha)}</td>
                        <td>$${pedido.total}</td>
                        <td>
                            <span class="status-badge ${obtenerClaseEstado(pedido.estado)}">
                                ${obtenerTextoEstado(pedido.estado)}
                            </span>
                        </td>
                        <td>${pedido.metodoPago}</td>
                        <td>${pedido.repartidor}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1 detalles-pedido-btn" data-id="${pedido.id}" title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success me-1 editar-pedido-btn" data-id="${pedido.id}" title="Editar pedido">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger eliminar-pedido-btn" data-id="${pedido.id}" title="Eliminar pedido">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(fila);
                });

                // Agregar event listeners a los botones
                document.querySelectorAll('.detalles-pedido-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        mostrarDetallesPedido(id);
                    });
                });

                document.querySelectorAll('.eliminar-pedido-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        confirmarEliminarPedido(id);
                    });
                });
            }

            // Actualizar paginación
            actualizarPaginacion(totalPages);

            loading.style.display = 'none';
            container.style.display = 'block';
        }

        // Mostrar detalles del pedido en modal
        function mostrarDetallesPedido(id) {
            const pedido = pedidosData.find(p => p.id === id);
            if (!pedido) return;

            pedidoActual = pedido;

            // Llenar modal con datos del pedido
            document.getElementById('pedidoId').textContent = pedido.id;
            document.getElementById('clienteNombre').textContent = pedido.cliente.nombre;
            document.getElementById('clienteTelefono').textContent = pedido.cliente.telefono;
            document.getElementById('clienteDireccion').textContent = pedido.cliente.direccion;
            document.getElementById('pedidoFecha').textContent = formatearFecha(pedido.fecha);
            document.getElementById('pedidoMetodoPago').textContent = pedido.metodoPago;
            document.getElementById('pedidoEstado').innerHTML = `<span class="status-badge ${obtenerClaseEstado(pedido.estado)}">${obtenerTextoEstado(pedido.estado)}</span>`;
            document.getElementById('pedidoSubtotal').textContent = pedido.subtotal.toFixed(2);
            document.getElementById('pedidoEnvio').textContent = pedido.envio.toFixed(2);
            document.getElementById('pedidoTotal').textContent = pedido.total.toFixed(2);
            document.getElementById('cambiarEstado').value = pedido.estado;

            // Llenar items del pedido
            const itemsContainer = document.getElementById('pedidoItems');
            itemsContainer.innerHTML = '';

            pedido.items.forEach(item => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'order-item';
                itemDiv.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">${item.nombre}</h6>
                            <small class="text-muted">Cantidad: ${item.cantidad}</small>
                        </div>
                        <div class="text-end">
                            <div>$${item.precio} c/u</div>
                            <strong>$${item.total}</strong>
                        </div>
                    </div>
                `;
                itemsContainer.appendChild(itemDiv);
            });

            // Mostrar modal
            const modal = new bootstrap.Modal(document.getElementById('detallesPedidoModal'));
            modal.show();
        }

        // Actualizar estadísticas
        function actualizarEstadisticas() {
            const hoy = new Date().toISOString().split('T')[0];
            const pedidosHoy = pedidosData.filter(p =>
                new Date(p.fecha).toISOString().split('T')[0] === hoy
            );

            const ingresosHoy = pedidosHoy.reduce((sum, p) => sum + p.total, 0);
            const pedidosPendientes = pedidosData.filter(p =>
                p.estado === 'pendiente' || p.estado === 'preparando'
            ).length;

            document.getElementById('totalPedidos').textContent = pedidosData.length;
            document.getElementById('pedidosHoy').textContent = pedidosHoy.length;
            document.getElementById('ingresosHoy').textContent = `$${ingresosHoy}`;
            document.getElementById('pedidosPendientes').textContent = pedidosPendientes;
        }

        // Inicializar event listeners
        function inicializarEventListeners() {
            // Botones de acción
            document.getElementById('exportBtn').addEventListener('click', exportarPedidos);
            document.getElementById('refreshBtn').addEventListener('click', function() {
                currentPage = 1;
                cargarPedidos();
                actualizarEstadisticas();
            });

            // Filtros
            document.getElementById('applyFilters').addEventListener('click', aplicarFiltros);
            document.getElementById('resetFilters').addEventListener('click', resetFiltros);

            // Modal
            document.getElementById('actualizarEstadoBtn').addEventListener('click', actualizarEstadoPedido);
            document.getElementById('imprimirPedidoBtn').addEventListener('click', imprimirPedido);
        }

        // Aplicar filtros
        function aplicarFiltros() {
            const filtros = {
                estado: document.getElementById('estadoFilter').value,
                fecha: document.getElementById('fechaFilter').value,
                cliente: document.getElementById('clienteFilter').value,
                orden: document.getElementById('ordenFilter').value
            };

            currentPage = 1;
            cargarPedidos(filtros);
        }

        // Resetear filtros
        function resetFiltros() {
            document.getElementById('estadoFilter').value = '';
            document.getElementById('fechaFilter').value = '';
            document.getElementById('clienteFilter').value = '';
            document.getElementById('ordenFilter').value = 'fecha_desc';

            currentPage = 1;
            cargarPedidos();
        }

        // Actualizar estado del pedido
        function actualizarEstadoPedido() {
            if (!pedidoActual) return;

            const nuevoEstado = document.getElementById('cambiarEstado').value;

            // En una aplicación real, aquí harías una petición a la API
            pedidoActual.estado = nuevoEstado;

            // Actualizar la tabla
            cargarPedidos();

            // Mostrar mensaje de éxito
            alert(`Estado del pedido #${pedidoActual.id} actualizado a: ${obtenerTextoEstado(nuevoEstado)}`);

            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('detallesPedidoModal'));
            modal.hide();
        }

        // Confirmar eliminación de pedido
        function confirmarEliminarPedido(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este pedido? Esta acción no se puede deshacer.')) {
                // En una aplicación real, aquí harías una petición DELETE a la API
                const index = pedidosData.findIndex(p => p.id === id);
                if (index !== -1) {
                    pedidosData.splice(index, 1);
                    cargarPedidos();
                    actualizarEstadisticas();
                    alert('Pedido eliminado correctamente');
                }
            }
        }

        // Exportar pedidos
        function exportarPedidos() {
            // En una aplicación real, aquí generarías un archivo CSV o Excel
            alert('Funcionalidad de exportación en desarrollo. Se descargará un archivo CSV con los pedidos.');
        }

        // Imprimir pedido
        function imprimirPedido() {
            window.print();
        }

        // Funciones auxiliares
        function actualizarPaginacion(totalPages) {
            const pagination = document.getElementById('paginationPedidos');
            pagination.innerHTML = '';

            if (totalPages <= 1) return;

            // Botón Anterior
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage - 1}">Anterior</a>`;
            pagination.appendChild(prevLi);

            // Números de página
            for (let i = 1; i <= totalPages; i++) {
                const pageLi = document.createElement('li');
                pageLi.className = `page-item ${i === currentPage ? 'active' : ''}`;
                pageLi.innerHTML = `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                pagination.appendChild(pageLi);
            }

            // Botón Siguiente
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#" data-page="${currentPage + 1}">Siguiente</a>`;
            pagination.appendChild(nextLi);

            // Agregar event listeners a los enlaces de paginación
            pagination.addEventListener('click', function(e) {
                e.preventDefault();
                if (e.target.tagName === 'A') {
                    currentPage = parseInt(e.target.getAttribute('data-page'));
                    cargarPedidos();
                }
            });
        }

        function formatearFecha(fechaString) {
            const fecha = new Date(fechaString);
            return fecha.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function obtenerClaseEstado(estado) {
            switch(estado) {
                case 'pendiente': return 'status-pendiente';
                case 'preparando': return 'status-preparando';
                case 'en_camino': return 'status-en-camino';
                case 'entregado': return 'status-entregado';
                case 'cancelado': return 'status-cancelado';
                default: return 'status-pendiente';
            }
        }

        function obtenerTextoEstado(estado) {
            switch(estado) {
                case 'pendiente': return 'Pendiente';
                case 'preparando': return 'Preparando';
                case 'en_camino': return 'En Camino';
                case 'entregado': return 'Entregado';
                case 'cancelado': return 'Cancelado';
                default: return estado;
            }
        }
    </script>
</body>
</html>
