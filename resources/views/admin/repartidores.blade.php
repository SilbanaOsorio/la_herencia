<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Repartidores - LA HERENCIA</title>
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

        .status-activo {
            background-color: #d4edda;
            color: #155724;
        }

        .status-inactivo {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-ocupado {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-pendiente {
            background-color: #d1ecf1;
            color: #0c5460;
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

        .repartidor-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }

        .rating-stars {
            color: #ffc107;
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
                            <a href="{{ route('admin.repartidores') }}" class="nav-link active">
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
                    <h2 class="text-brown"><i class="fas fa-motorcycle me-2"></i>Gestión de Repartidores</h2>
                    <div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarRepartidorModal">
                            <i class="fas fa-plus me-2"></i> Agregar Repartidor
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
                                    <div class="count" id="totalRepartidores">0</div>
                                    <div>Total Repartidores</div>
                                </div>
                                <i class="fas fa-motorcycle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="repartidoresActivos">0</div>
                                    <div>Activos</div>
                                </div>
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="repartidoresOcupados">0</div>
                                    <div>En Entrega</div>
                                </div>
                                <i class="fas fa-shipping-fast"></i>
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
                </div>

                <!-- Filtros -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="estadoFilter" class="form-label">Estado</label>
                            <select class="form-select" id="estadoFilter">
                                <option value="">Todos los estados</option>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="ocupado">Ocupado</option>
                                <option value="pendiente">Pendiente</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="busquedaFilter" class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="busquedaFilter" placeholder="Nombre, teléfono...">
                        </div>
                        <div class="col-md-4">
                            <label for="ordenFilter" class="form-label">Ordenar por</label>
                            <select class="form-select" id="ordenFilter">
                                <option value="nombre_asc">Nombre (A-Z)</option>
                                <option value="nombre_desc">Nombre (Z-A)</option>
                                <option value="calificacion_desc">Mejor calificación</option>
                                <option value="pedidos_desc">Más pedidos</option>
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

                <!-- Tabla de Repartidores -->
                <div class="card card-custom">
                    <div class="card-body">
                        <div class="loading" id="loadingRepartidores">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="mt-2">Cargando repartidores...</p>
                        </div>
                        <div class="table-responsive" id="tablaRepartidoresContainer" style="display: none;">
                            <table class="table table-hover" id="repartidoresTable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Contacto</th>
                                        <th>Estado</th>
                                        <th>Pedidos Activos</th>
                                        <th>Calificación</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="repartidoresTableBody">
                                    <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center" id="paginationRepartidores">
                                <!-- La paginación se generará dinámicamente con JavaScript -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Agregar Repartidor -->
    <div class="modal fade" id="agregarRepartidorModal" tabindex="-1" aria-labelledby="agregarRepartidorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-brown" id="agregarRepartidorModalLabel">Agregar Nuevo Repartidor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formAgregarRepartidor">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre *</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="apellidos" class="form-label">Apellidos *</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefono" class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="estado" class="form-label">Estado *</label>
                                <select class="form-select" id="estado" name="estado" required>
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="pendiente">Pendiente</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="licencia" class="form-label">Número de Licencia</label>
                                <input type="text" class="form-control" id="licencia" name="licencia">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <div class="form-text">Tamaño recomendado: 300x300 px. Formatos: JPG, PNG.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="guardarRepartidorBtn">Guardar Repartidor</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalles del Repartidor -->
    <div class="modal fade" id="detallesRepartidorModal" tabindex="-1" aria-labelledby="detallesRepartidorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-brown" id="detallesRepartidorModalLabel">Detalles del Repartidor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <img id="repartidorFoto" src="https://via.placeholder.com/150" alt="Foto del repartidor" class="repartidor-img mb-3" style="width: 150px; height: 150px;">
                            <h4 id="repartidorNombreCompleto">Nombre Completo</h4>
                            <div class="rating-stars mb-2">
                                <span id="repartidorEstrellas"></span>
                                <small id="repartidorCalificacion"></small>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Información de Contacto</h6>
                                    <p><strong>Teléfono:</strong> <span id="repartidorTelefono"></span></p>
                                    <p><strong>Email:</strong> <span id="repartidorEmail"></span></p>
                                    <p><strong>Licencia:</strong> <span id="repartidorLicencia"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Información Laboral</h6>
                                    <p><strong>Estado:</strong> <span id="repartidorEstado"></span></p>
                                    <p><strong>Pedidos Completados:</strong> <span id="repartidorPedidosCompletados"></span></p>
                                    <p><strong>Pedidos Activos:</strong> <span id="repartidorPedidosActivos"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6>Estadísticas de Rendimiento</h6>
                    <div class="row mb-4">
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="repartidorTiempoPromedio">0 min</h5>
                                    <small>Tiempo Promedio de Entrega</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="repartidorEntregasExitosas">0</h5>
                                    <small>Entregas Exitosas</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="repartidorCalificacionPromedio">0.0</h5>
                                    <small>Calificación Promedio</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="repartidorIngresosTotales">$0</h5>
                                    <small>Ingresos Totales</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6>Pedidos Activos</h6>
                    <div id="pedidosActivosContainer">
                        <!-- Los pedidos activos se cargarán aquí -->
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6>Actualizar Estado</h6>
                            <div class="input-group mb-3">
                                <select class="form-select" id="cambiarEstadoRepartidor">
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="ocupado">Ocupado</option>
                                </select>
                                <button class="btn btn-primary" type="button" id="actualizarEstadoRepartidorBtn">Actualizar</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Asignar Pedido</h6>
                            <div class="input-group mb-3">
                                <select class="form-select" id="pedidosPendientes">
                                    <option value="">Seleccionar pedido pendiente</option>
                                </select>
                                <button class="btn btn-success" type="button" id="asignarPedidoBtn">Asignar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="editarRepartidorBtn">
                        <i class="fas fa-edit me-2"></i> Editar Repartidor
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let repartidorActual = null;
        let currentPage = 1;
        const itemsPerPage = 5;

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            cargarRepartidores();
            inicializarEventListeners();
            actualizarEstadisticas();
        });

        // Cargar repartidores en la tabla
        function cargarRepartidores(filtros = {}) {
            const loading = document.getElementById('loadingRepartidores');
            const container = document.getElementById('tablaRepartidoresContainer');
            const tbody = document.getElementById('repartidoresTableBody');

            loading.style.display = 'block';
            container.style.display = 'none';
            tbody.innerHTML = '';

            // Aquí deberías hacer una llamada a tu API para obtener los repartidores
            // Por ahora dejamos la tabla vacía
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-search fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No hay repartidores registrados.</p>
                        <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#agregarRepartidorModal">
                            <i class="fas fa-plus me-2"></i> Agregar Primer Repartidor
                        </button>
                    </td>
                </tr>
            `;

            // Actualizar paginación
            actualizarPaginacion(0);

            loading.style.display = 'none';
            container.style.display = 'block';
        }

        // Mostrar detalles del repartidor en modal
        function mostrarDetallesRepartidor(id) {
            // Aquí deberías hacer una llamada a tu API para obtener los detalles del repartidor
            alert('Función para mostrar detalles del repartidor - Conectar con tu API');
        }

        // Actualizar estadísticas
        function actualizarEstadisticas() {
            // Aquí deberías hacer una llamada a tu API para obtener las estadísticas
            document.getElementById('totalRepartidores').textContent = 0;
            document.getElementById('repartidoresActivos').textContent = 0;
            document.getElementById('repartidoresOcupados').textContent = 0;
            document.getElementById('pedidosHoy').textContent = 0;
        }

        // Inicializar event listeners
        function inicializarEventListeners() {
            // Botones de acción
            document.getElementById('refreshBtn').addEventListener('click', function() {
                currentPage = 1;
                cargarRepartidores();
                actualizarEstadisticas();
            });

            // Filtros
            document.getElementById('applyFilters').addEventListener('click', aplicarFiltros);
            document.getElementById('resetFilters').addEventListener('click', resetFiltros);

            // Modal
            document.getElementById('guardarRepartidorBtn').addEventListener('click', guardarRepartidor);
            document.getElementById('actualizarEstadoRepartidorBtn').addEventListener('click', actualizarEstadoRepartidor);
            document.getElementById('asignarPedidoBtn').addEventListener('click', asignarPedido);
        }

        // Aplicar filtros
        function aplicarFiltros() {
            const filtros = {
                estado: document.getElementById('estadoFilter').value,
                busqueda: document.getElementById('busquedaFilter').value,
                orden: document.getElementById('ordenFilter').value
            };

            currentPage = 1;
            cargarRepartidores(filtros);
        }

        // Resetear filtros
        function resetFiltros() {
            document.getElementById('estadoFilter').value = '';
            document.getElementById('busquedaFilter').value = '';
            document.getElementById('ordenFilter').value = 'nombre_asc';

            currentPage = 1;
            cargarRepartidores();
        }

        // Guardar nuevo repartidor
        function guardarRepartidor() {
            const form = document.getElementById('formAgregarRepartidor');

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Aquí deberías hacer una petición POST a tu API
            alert('Función para guardar repartidor - Conectar con tu API');

            const modal = bootstrap.Modal.getInstance(document.getElementById('agregarRepartidorModal'));
            modal.hide();

            document.getElementById('formAgregarRepartidor').reset();

            cargarRepartidores();
            actualizarEstadisticas();
        }

        // Actualizar estado del repartidor
        function actualizarEstadoRepartidor() {
            if (!repartidorActual) return;

            const nuevoEstado = document.getElementById('cambiarEstadoRepartidor').value;

            // Aquí deberías hacer una petición a tu API
            alert('Función para actualizar estado del repartidor - Conectar con tu API');

            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('detallesRepartidorModal'));
            modal.hide();
        }

        // Asignar pedido a repartidor
        function asignarPedido() {
            if (!repartidorActual) return;

            const pedidoId = document.getElementById('pedidosPendientes').value;
            if (!pedidoId) {
                alert('Por favor selecciona un pedido');
                return;
            }

            // Aquí deberías hacer una petición a tu API para asignar el pedido
            alert('Función para asignar pedido - Conectar con tu API');

            // Limpiar selector
            document.getElementById('pedidosPendientes').value = '';
        }

        // Confirmar eliminación de repartidor
        function confirmarEliminarRepartidor(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este repartidor? Esta acción no se puede deshacer.')) {
                // Aquí deberías hacer una petición DELETE a tu API
                alert('Función para eliminar repartidor - Conectar con tu API');
                cargarRepartidores();
                actualizarEstadisticas();
            }
        }

        // Funciones auxiliares
        function actualizarPaginacion(totalPages) {
            const pagination = document.getElementById('paginationRepartidores');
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
                    cargarRepartidores();
                }
            });
        }

        function formatearFecha(fechaString) {
            const fecha = new Date(fechaString);
            return fecha.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        function obtenerClaseEstado(estado) {
            switch(estado) {
                case 'activo': return 'status-activo';
                case 'inactivo': return 'status-inactivo';
                case 'ocupado': return 'status-ocupado';
                case 'pendiente': return 'status-pendiente';
                default: return 'status-pendiente';
            }
        }

        function obtenerTextoEstado(estado) {
            switch(estado) {
                case 'activo': return 'Activo';
                case 'inactivo': return 'Inactivo';
                case 'ocupado': return 'Ocupado';
                case 'pendiente': return 'Pendiente';
                default: return estado;
            }
        }

        function generarEstrellas(calificacion) {
            let estrellas = '';
            const estrellasLlenas = Math.floor(calificacion);
            const mediaEstrella = calificacion % 1 >= 0.5;

            for (let i = 0; i < 5; i++) {
                if (i < estrellasLlenas) {
                    estrellas += '<i class="fas fa-star"></i>';
                } else if (i === estrellasLlenas && mediaEstrella) {
                    estrellas += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    estrellas += '<i class="far fa-star"></i>';
                }
            }

            return estrellas;
        }
    </script>
</body>
</html>
