<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empleados - LA HERENCIA</title>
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

        .status-vacaciones {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .status-licencia {
            background-color: #fff3cd;
            color: #856404;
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

        .empleado-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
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

        .puesto-icon {
            font-size: 1.5rem;
            margin-right: 5px;
        }

        .puesto-administrador { color: #6f42c1; }
        .puesto-repartidor { color: #28a745; }
        .puesto-cajero { color: #17a2b8; }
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
                            <a href="{{ route('admin.empleados') }}" class="nav-link active">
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
                    <h2 class="text-brown"><i class="fas fa-user-tie me-2"></i>Gestión de Empleados</h2>
                    <div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarEmpleadoModal">
                            <i class="fas fa-plus me-2"></i> Agregar Empleado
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
                                    <div class="count" id="totalEmpleados">0</div>
                                    <div>Total Empleados</div>
                                </div>
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="empleadosActivos">0</div>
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
                                    <div class="count" id="empleadosAdministradores">0</div>
                                    <div>Administradores</div>
                                </div>
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="count" id="empleadosCajeros">0</div>
                                    <div>Cajeros</div>
                                </div>
                                <i class="fas fa-cash-register"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="filter-section">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="estadoFilter" class="form-label">Estado</label>
                            <select class="form-select" id="estadoFilter">
                                <option value="">Todos los estados</option>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="vacaciones">Vacaciones</option>
                                <option value="licencia">Licencia</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="puestoFilter" class="form-label">Puesto</label>
                            <select class="form-select" id="puestoFilter">
                                <option value="">Todos los puestos</option>
                                <option value="administrador">Administrador</option>
                                <option value="repartidor">Repartidor</option>
                                <option value="cajero">Cajero</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="busquedaFilter" class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="busquedaFilter" placeholder="Nombre, teléfono...">
                        </div>
                        <div class="col-md-3">
                            <label for="ordenFilter" class="form-label">Ordenar por</label>
                            <select class="form-select" id="ordenFilter">
                                <option value="nombre_asc">Nombre (A-Z)</option>
                                <option value="nombre_desc">Nombre (Z-A)</option>
                                <option value="antiguedad_desc">Mayor antigüedad</option>
                                <option value="antiguedad_asc">Menor antigüedad</option>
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

                <!-- Tabla de Empleados -->
                <div class="card card-custom">
                    <div class="card-body">
                        <div class="loading" id="loadingEmpleados">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                            <p class="mt-2">Cargando empleados...</p>
                        </div>
                        <div class="table-responsive" id="tablaEmpleadosContainer" style="display: none;">
                            <table class="table table-hover" id="empleadosTable">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Nombre</th>
                                        <th>Contacto</th>
                                        <th>Puesto</th>
                                        <th>Estado</th>
                                        <th>Antigüedad</th>
                                        <th>Salario</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="empleadosTableBody">
                                    <!-- Los datos se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <nav aria-label="Page navigation" class="mt-4">
                            <ul class="pagination justify-content-center" id="paginationEmpleados">
                                <!-- La paginación se generará dinámicamente con JavaScript -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Agregar Empleado -->
    <div class="modal fade" id="agregarEmpleadoModal" tabindex="-1" aria-labelledby="agregarEmpleadoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-brown" id="agregarEmpleadoModalLabel">Agregar Nuevo Empleado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formAgregarEmpleado">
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
                                <label for="puesto" class="form-label">Puesto *</label>
                                <select class="form-select" id="puesto" name="puesto" required>
                                    <option value="">Seleccionar puesto</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="repartidor">Repartidor</option>
                                    <option value="cajero">Cajero</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="estado" class="form-label">Estado *</label>
                                <select class="form-select" id="estado" name="estado" required>
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="vacaciones">Vacaciones</option>
                                    <option value="licencia">Licencia</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="salario" class="form-label">Salario *</label>
                                <input type="number" class="form-control" id="salario" name="salario" min="0" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fechaContratacion" class="form-label">Fecha de Contratación *</label>
                                <input type="date" class="form-control" id="fechaContratacion" name="fechaContratacion" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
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
                    <button type="button" class="btn btn-primary" id="guardarEmpleadoBtn">Guardar Empleado</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalles del Empleado -->
    <div class="modal fade" id="detallesEmpleadoModal" tabindex="-1" aria-labelledby="detallesEmpleadoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-brown" id="detallesEmpleadoModalLabel">Detalles del Empleado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <img id="empleadoFoto" src="https://via.placeholder.com/150" alt="Foto del empleado" class="empleado-img mb-3" style="width: 150px; height: 150px;">
                            <h4 id="empleadoNombreCompleto">Nombre Completo</h4>
                            <div class="mb-2">
                                <span id="empleadoPuesto" class="badge bg-secondary"></span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Información de Contacto</h6>
                                    <p><strong>Teléfono:</strong> <span id="empleadoTelefono"></span></p>
                                    <p><strong>Email:</strong> <span id="empleadoEmail"></span></p>
                                    <p><strong>Dirección:</strong> <span id="empleadoDireccion"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <h6>Información Laboral</h6>
                                    <p><strong>Puesto:</strong> <span id="empleadoPuestoCompleto"></span></p>
                                    <p><strong>Estado:</strong> <span id="empleadoEstado"></span></p>
                                    <p><strong>Fecha Contratación:</strong> <span id="empleadoFechaContratacion"></span></p>
                                    <p><strong>Antigüedad:</strong> <span id="empleadoAntiguedad"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6>Información Económica</h6>
                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="empleadoSalario">$0</h5>
                                    <small>Salario Mensual</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="empleadoHorasSemanales">0</h5>
                                    <small>Horas Semanales</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 id="empleadoDiasTrabajados">0</h5>
                                    <small>Días Trabajados (Mes)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6>Actualizar Estado</h6>
                            <div class="input-group mb-3">
                                <select class="form-select" id="cambiarEstadoEmpleado">
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                    <option value="vacaciones">Vacaciones</option>
                                    <option value="licencia">Licencia</option>
                                </select>
                                <button class="btn btn-primary" type="button" id="actualizarEstadoEmpleadoBtn">Actualizar</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>Asignar Turno</h6>
                            <div class="input-group mb-3">
                                <select class="form-select" id="turnosDisponibles">
                                    <option value="">Seleccionar turno</option>
                                    <option value="matutino">Matutino (8:00 - 16:00)</option>
                                    <option value="vespertino">Vespertino (16:00 - 00:00)</option>
                                    <option value="nocturno">Nocturno (00:00 - 8:00)</option>
                                </select>
                                <button class="btn btn-success" type="button" id="asignarTurnoBtn">Asignar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="editarEmpleadoBtn">
                        <i class="fas fa-edit me-2"></i> Editar Empleado
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para los empleados
        const empleadosData = [];

        // Variables globales
        let empleadoActual = null;
        let currentPage = 1;
        const itemsPerPage = 5;

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            cargarEmpleados();
            inicializarEventListeners();
            actualizarEstadisticas();
        });

        // Cargar empleados en la tabla
        function cargarEmpleados(filtros = {}) {
            const loading = document.getElementById('loadingEmpleados');
            const container = document.getElementById('tablaEmpleadosContainer');
            const tbody = document.getElementById('empleadosTableBody');

            loading.style.display = 'block';
            container.style.display = 'none';
            tbody.innerHTML = '';

            // Aplicar filtros
            let datosFiltrados = empleadosData.filter(empleado => {
                let coincide = true;

                // Filtro por estado
                if (filtros.estado && empleado.estado !== filtros.estado) {
                    coincide = false;
                }

                // Filtro por puesto
                if (filtros.puesto && empleado.puesto !== filtros.puesto) {
                    coincide = false;
                }

                // Filtro por búsqueda
                if (filtros.busqueda) {
                    const busqueda = filtros.busqueda.toLowerCase();
                    const nombreCompleto = `${empleado.nombre} ${empleado.apellidos}`.toLowerCase();
                    if (!nombreCompleto.includes(busqueda) &&
                        !empleado.telefono.includes(busqueda) &&
                        !empleado.email.toLowerCase().includes(busqueda)) {
                        coincide = false;
                    }
                }

                return coincide;
            });

            // Aplicar ordenamiento
            if (filtros.orden) {
                switch(filtros.orden) {
                    case 'nombre_asc':
                        datosFiltrados.sort((a, b) => `${a.nombre} ${a.apellidos}`.localeCompare(`${b.nombre} ${b.apellidos}`));
                        break;
                    case 'nombre_desc':
                        datosFiltrados.sort((a, b) => `${b.nombre} ${b.apellidos}`.localeCompare(`${a.nombre} ${a.apellidos}`));
                        break;
                    case 'antiguedad_desc':
                        datosFiltrados.sort((a, b) => new Date(b.fechaContratacion) - new Date(a.fechaContratacion));
                        break;
                    case 'antiguedad_asc':
                        datosFiltrados.sort((a, b) => new Date(a.fechaContratacion) - new Date(b.fechaContratacion));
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
                            <p class="text-muted">No se encontraron empleados que coincidan con los criterios de búsqueda.</p>
                        </td>
                    </tr>
                `;
            } else {
                datosPaginados.forEach(empleado => {
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                        <td>
                            <img src="${empleado.foto}" alt="${empleado.nombre}" class="empleado-img">
                        </td>
                        <td>
                            <strong>${empleado.nombre} ${empleado.apellidos}</strong><br>
                            <small class="text-muted">Contratación: ${formatearFecha(empleado.fechaContratacion)}</small>
                        </td>
                        <td>
                            <div>${empleado.telefono}</div>
                            <small class="text-muted">${empleado.email}</small>
                        </td>
                        <td>
                            <div>
                                <i class="fas ${obtenerIconoPuesto(empleado.puesto)} puesto-${empleado.puesto} puesto-icon"></i>
                                ${obtenerTextoPuesto(empleado.puesto)}
                            </div>
                        </td>
                        <td>
                            <span class="status-badge ${obtenerClaseEstado(empleado.estado)}">
                                ${obtenerTextoEstado(empleado.estado)}
                            </span>
                        </td>
                        <td>
                            <div>
                                <strong>${calcularAntiguedad(empleado.fechaContratacion)}</strong>
                                <div><small class="text-muted">desde ${formatearFecha(empleado.fechaContratacion)}</small></div>
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong>$${empleado.salario.toLocaleString('es-MX')}</strong>
                                <div><small class="text-muted">mensual</small></div>
                            </div>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-1 detalles-empleado-btn" data-id="${empleado.id}" title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success me-1 editar-empleado-btn" data-id="${empleado.id}" title="Editar empleado">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger eliminar-empleado-btn" data-id="${empleado.id}" title="Eliminar empleado">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(fila);
                });

                // Agregar event listeners a los botones
                document.querySelectorAll('.detalles-empleado-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        mostrarDetallesEmpleado(id);
                    });
                });

                document.querySelectorAll('.eliminar-empleado-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        confirmarEliminarEmpleado(id);
                    });
                });
            }

            // Actualizar paginación
            actualizarPaginacion(totalPages);

            loading.style.display = 'none';
            container.style.display = 'block';
        }

        // Mostrar detalles del empleado en modal
        function mostrarDetallesEmpleado(id) {
            const empleado = empleadosData.find(e => e.id === id);
            if (!empleado) return;

            empleadoActual = empleado;

            // Llenar modal con datos del empleado
            document.getElementById('empleadoFoto').src = empleado.foto;
            document.getElementById('empleadoNombreCompleto').textContent = `${empleado.nombre} ${empleado.apellidos}`;
            document.getElementById('empleadoPuesto').textContent = obtenerTextoPuesto(empleado.puesto);
            document.getElementById('empleadoTelefono').textContent = empleado.telefono;
            document.getElementById('empleadoEmail').textContent = empleado.email;
            document.getElementById('empleadoDireccion').textContent = empleado.direccion;
            document.getElementById('empleadoPuestoCompleto').innerHTML = `<i class="fas ${obtenerIconoPuesto(empleado.puesto)} puesto-${empleado.puesto} me-1"></i> ${obtenerTextoPuesto(empleado.puesto)}`;
            document.getElementById('empleadoEstado').innerHTML = `<span class="status-badge ${obtenerClaseEstado(empleado.estado)}">${obtenerTextoEstado(empleado.estado)}</span>`;
            document.getElementById('empleadoFechaContratacion').textContent = formatearFecha(empleado.fechaContratacion);
            document.getElementById('empleadoAntiguedad').textContent = calcularAntiguedad(empleado.fechaContratacion);
            document.getElementById('empleadoSalario').textContent = `$${empleado.salario.toLocaleString('es-MX')}`;
            document.getElementById('empleadoHorasSemanales').textContent = empleado.horasSemanales;
            document.getElementById('empleadoDiasTrabajados').textContent = empleado.diasTrabajados;
            document.getElementById('cambiarEstadoEmpleado').value = empleado.estado;
            document.getElementById('turnosDisponibles').value = empleado.turno || '';

            // Mostrar modal
            const modal = new bootstrap.Modal(document.getElementById('detallesEmpleadoModal'));
            modal.show();
        }

        // Actualizar estadísticas
        function actualizarEstadisticas() {
            const totalEmpleados = empleadosData.length;
            const empleadosActivos = empleadosData.filter(e => e.estado === 'activo').length;
            const empleadosAdministradores = empleadosData.filter(e => e.puesto === 'administrador').length;
            const empleadosCajeros = empleadosData.filter(e => e.puesto === 'cajero').length;

            document.getElementById('totalEmpleados').textContent = totalEmpleados;
            document.getElementById('empleadosActivos').textContent = empleadosActivos;
            document.getElementById('empleadosAdministradores').textContent = empleadosAdministradores;
            document.getElementById('empleadosCajeros').textContent = empleadosCajeros;
        }

        // Inicializar event listeners
        function inicializarEventListeners() {
            // Botones de acción
            document.getElementById('refreshBtn').addEventListener('click', function() {
                currentPage = 1;
                cargarEmpleados();
                actualizarEstadisticas();
            });

            // Filtros
            document.getElementById('applyFilters').addEventListener('click', aplicarFiltros);
            document.getElementById('resetFilters').addEventListener('click', resetFiltros);

            // Modal
            document.getElementById('guardarEmpleadoBtn').addEventListener('click', guardarEmpleado);
            document.getElementById('actualizarEstadoEmpleadoBtn').addEventListener('click', actualizarEstadoEmpleado);
            document.getElementById('asignarTurnoBtn').addEventListener('click', asignarTurno);
        }

        // Aplicar filtros
        function aplicarFiltros() {
            const filtros = {
                estado: document.getElementById('estadoFilter').value,
                puesto: document.getElementById('puestoFilter').value,
                busqueda: document.getElementById('busquedaFilter').value,
                orden: document.getElementById('ordenFilter').value
            };

            currentPage = 1;
            cargarEmpleados(filtros);
        }

        // Resetear filtros
        function resetFiltros() {
            document.getElementById('estadoFilter').value = '';
            document.getElementById('puestoFilter').value = '';
            document.getElementById('busquedaFilter').value = '';
            document.getElementById('ordenFilter').value = 'nombre_asc';

            currentPage = 1;
            cargarEmpleados();
        }

        // Guardar nuevo empleado
        function guardarEmpleado() {
            const form = document.getElementById('formAgregarEmpleado');

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // En una aplicación real, aquí harías una petición POST a la API
            const nuevoEmpleado = {
                id: Math.max(...empleadosData.map(e => e.id)) + 1,
                nombre: document.getElementById('nombre').value,
                apellidos: document.getElementById('apellidos').value,
                telefono: document.getElementById('telefono').value,
                email: document.getElementById('email').value,
                puesto: document.getElementById('puesto').value,
                estado: document.getElementById('estado').value,
                salario: parseFloat(document.getElementById('salario').value),
                fechaContratacion: document.getElementById('fechaContratacion').value,
                direccion: document.getElementById('direccion').value,
                foto: "https://via.placeholder.com/150?text=Nuevo+Empleado",
                horasSemanales: 40,
                diasTrabajados: 0,
                turno: ""
            };

            empleadosData.push(nuevoEmpleado);

            const modal = bootstrap.Modal.getInstance(document.getElementById('agregarEmpleadoModal'));
            modal.hide();

            document.getElementById('formAgregarEmpleado').reset();

            cargarEmpleados();
            actualizarEstadisticas();

            alert('Empleado agregado correctamente');
        }

        // Actualizar estado del empleado
        function actualizarEstadoEmpleado() {
            if (!empleadoActual) return;

            const nuevoEstado = document.getElementById('cambiarEstadoEmpleado').value;

            // En una aplicación real, aquí harías una petición a la API
            empleadoActual.estado = nuevoEstado;

            // Actualizar la tabla
            cargarEmpleados();

            // Mostrar mensaje de éxito
            alert(`Estado del empleado actualizado a: ${obtenerTextoEstado(nuevoEstado)}`);

            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('detallesEmpleadoModal'));
            modal.hide();
        }

        // Asignar turno a empleado
        function asignarTurno() {
            if (!empleadoActual) return;

            const turno = document.getElementById('turnosDisponibles').value;
            if (!turno) {
                alert('Por favor selecciona un turno');
                return;
            }

            // En una aplicación real, aquí harías una petición a la API para asignar el turno
            empleadoActual.turno = turno;

            alert(`Turno ${obtenerTextoTurno(turno)} asignado a ${empleadoActual.nombre} ${empleadoActual.apellidos}`);

            // Actualizar la tabla
            cargarEmpleados();
        }

        // Confirmar eliminación de empleado
        function confirmarEliminarEmpleado(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este empleado? Esta acción no se puede deshacer.')) {
                // En una aplicación real, aquí harías una petición DELETE a la API
                const index = empleadosData.findIndex(e => e.id === id);
                if (index !== -1) {
                    empleadosData.splice(index, 1);
                    cargarEmpleados();
                    actualizarEstadisticas();
                    alert('Empleado eliminado correctamente');
                }
            }
        }

        // Funciones auxiliares
        function actualizarPaginacion(totalPages) {
            const pagination = document.getElementById('paginationEmpleados');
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
                    cargarEmpleados();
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

        function calcularAntiguedad(fechaContratacion) {
            const hoy = new Date();
            const fechaCont = new Date(fechaContratacion);
            const diferenciaMs = hoy - fechaCont;
            const dias = Math.floor(diferenciaMs / (1000 * 60 * 60 * 24));

            if (dias < 30) {
                return `${dias} días`;
            } else if (dias < 365) {
                const meses = Math.floor(dias / 30);
                return `${meses} ${meses === 1 ? 'mes' : 'meses'}`;
            } else {
                const años = Math.floor(dias / 365);
                const mesesRestantes = Math.floor((dias % 365) / 30);
                return `${años} ${años === 1 ? 'año' : 'años'} ${mesesRestantes > 0 ? `y ${mesesRestantes} meses` : ''}`;
            }
        }

        function obtenerClaseEstado(estado) {
            switch(estado) {
                case 'activo': return 'status-activo';
                case 'inactivo': return 'status-inactivo';
                case 'vacaciones': return 'status-vacaciones';
                case 'licencia': return 'status-licencia';
                default: return 'status-inactivo';
            }
        }

        function obtenerTextoEstado(estado) {
            switch(estado) {
                case 'activo': return 'Activo';
                case 'inactivo': return 'Inactivo';
                case 'vacaciones': return 'Vacaciones';
                case 'licencia': return 'Licencia';
                default: return estado;
            }
        }

        function obtenerIconoPuesto(puesto) {
            switch(puesto) {
                case 'administrador': return 'fa-user-shield';
                case 'repartidor': return 'fa-motorcycle';
                case 'cajero': return 'fa-cash-register';
                default: return 'fa-user';
            }
        }

        function obtenerTextoPuesto(puesto) {
            switch(puesto) {
                case 'administrador': return 'Administrador';
                case 'repartidor': return 'Repartidor';
                case 'cajero': return 'Cajero';
                default: return puesto;
            }
        }

        function obtenerTextoTurno(turno) {
            switch(turno) {
                case 'matutino': return 'Matutino (8:00 - 16:00)';
                case 'vespertino': return 'Vespertino (16:00 - 00:00)';
                case 'nocturno': return 'Nocturno (00:00 - 8:00)';
                default: return turno;
            }
        }
    </script>
</body>
</html>
