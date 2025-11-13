<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - Cliente - LA HERENCIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
        }
        .navbar-custom { background-color: var(--primary-brown) !important; }
        .categoria-card { border-left: 4px solid var(--primary-brown); }
        .btn-custom { background-color: var(--primary-brown); color: white; }
        .btn-custom:hover { background-color: var(--light-brown); }
        .platillo-card { transition: transform 0.2s; }
        .platillo-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
    <!-- Navbar (igual que en dashboard) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('cliente.dashboard') }}">
                <i class="fas fa-utensils me-2"></i>LA HERENCIA
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('cliente.dashboard') }}">Inicio</a>
                <a class="nav-link active" href="{{ route('cliente.menu') }}">Menú</a>
                <a class="nav-link" href="{{ route('cliente.mis-pedidos') }}">Mis Pedidos</a>
                <a class="nav-link" href="{{ route('cliente.perfil') }}">Mi Perfil</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link">Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-center" style="color: var(--primary-brown);">
                    <i class="fas fa-utensils me-2"></i>Nuestro Menú Completo
                </h1>
                <p class="text-center text-muted">Descubre los sabores auténticos de LA HERENCIA</p>
            </div>
        </div>

        @if($categorias && $categorias->count() > 0)
            @foreach($categorias as $categoria)
                @if($categoria->alimentos->count() > 0)
                <div class="card categoria-card mb-4">
                    <div class="card-header bg-white">
                        <h3 class="mb-0" style="color: var(--primary-brown);">
                            <i class="fas fa-{{ $categoria->icono ?? 'circle' }} me-2"></i>
                            {{ $categoria->categoria }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($categoria->alimentos as $alimento)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card platillo-card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $alimento->nombre }}</h5>
                                        <p class="card-text text-muted small">{{ $alimento->descripcion }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 text-success mb-0">${{ number_format($alimento->precio, 2) }}</span>
                                            <button class="btn btn-custom btn-sm"
                                                    onclick="agregarAlCarrito({{ $alimento->id }})">
                                                <i class="fas fa-cart-plus me-1"></i>Agregar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        @else
            <div class="alert alert-info text-center">
                <h4>¡Próximamente!</h4>
                <p>Estamos preparando nuestro menú. Vuelve pronto para ver nuestras deliciosas opciones.</p>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function agregarAlCarrito(alimentoId) {
            // Aquí irá la lógica para agregar al carrito
            alert('Producto agregado al carrito. ID: ' + alimentoId);
            console.log('Agregando alimento ID:', alimentoId);

            // En el futuro, esto se conectará con el sistema de pedidos
            // fetch('/cliente/agregar-al-carrito', {
            //     method: 'POST',
            //     headers: {
            //         'Content-Type': 'application/json',
            //         'X-CSRF-TOKEN': '{{ csrf_token() }}'
            //     },
            //     body: JSON.stringify({ alimento_id: alimentoId, cantidad: 1 })
            // })
        }
    </script>
</body>
</html>
