<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - LA HERENCIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
            --dark-brown: #654321;
        }
        .sidebar {
            background-color: var(--primary-brown) !important;
        }
        .card-custom {
            border-left: 4px solid var(--primary-brown);
        }
        .stat-card {
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .text-brown {
            color: var(--primary-brown) !important;
        }
        .btn-brown {
            background-color: var(--primary-brown);
            color: white;
        }
        .btn-brown:hover {
            background-color: var(--dark-brown);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Cajero -->
            <div class="col-md-3 col-lg-2 sidebar text-white min-vh-100 p-0">
                <div class="d-flex flex-column p-3">
                    <h4 class="text-white mb-4">LA HERENCIA<br><small class="fs-6">Cajero</small></h4>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="{{ route('cajero.dashboard') }}" class="nav-link text-white">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cajero.pedidos') }}" class="nav-link text-white">
                                <i class="fas fa-clipboard-list me-2"></i> Pedidos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cajero.crear-pedido') }}" class="nav-link text-white">
                                <i class="fas fa-plus-circle me-2"></i> Crear Pedido
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-link text-white">
                                <i class="fas fa-cash-register me-2"></i> Caja
                            </a>
                        </li>
                        <li>
                            <a href="#" class="nav-link text-white">
                                <i class="fas fa-history me-2"></i> Historial
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="mt-auto">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
