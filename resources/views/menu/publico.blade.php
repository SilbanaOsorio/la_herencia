<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - LA HERENCIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
            --dark-brown: #654321;
        }
        .categoria {
            margin: 30px 0;
            padding: 20px;
            border: 2px solid var(--primary-brown);
            border-radius: 10px;
            background: #fffaf0;
        }
        .platillo {
            margin: 15px 0;
            padding: 15px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid var(--primary-brown);
        }
        .precio {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.2em;
        }
        .btn-agregar {
            background: var(--primary-brown);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-agregar:hover {
            background: var(--dark-brown);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #8B4513;">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">LA HERENCIA</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ url('/') }}">Inicio</a>
                <a class="nav-link active" href="{{ route('menu.publico') }}">Menú</a>
                <a class="nav-link" href="{{ url('/login') }}">Iniciar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h1 class="text-center mb-4" style="color: #8B4513;">LA HERENCIA - Menú Completo</h1>
        <p class="text-center text-muted mb-5">Descubre los sabores auténticos de LA HERENCIA</p>

        <!-- Bebidas -->
        <div class="categoria">
            <h2 class="mb-4" style="color: #8B4513; border-bottom: 2px solid #8B4513; padding-bottom: 10px;">
                <i class="fas fa-glass-whiskey me-2"></i>Bebidas
            </h2>

            @foreach($bebidas as $bebida)
            <div class="platillo">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="mb-1" style="color: #333;">{{ $bebida->nombre }}</h5>
                        <p class="mb-1 text-muted">{{ $bebida->descripcion }}</p>
                        <p class="precio mb-0">${{ number_format($bebida->precio, 2) }}</p>
                    </div>
                    <button class="btn-agregar ms-3" onclick="agregarAlPedido({{ $bebida->id }})">
                        <i class="fas fa-plus me-1"></i>Agregar
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Desayunos -->
        <div class="categoria">
            <h2 class="mb-4" style="color: #8B4513; border-bottom: 2px solid #8B4513; padding-bottom: 10px;">
                <i class="fas fa-egg me-2"></i>Desayunos
            </h2>

            @foreach($desayunos as $desayuno)
            <div class="platillo">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="mb-1" style="color: #333;">{{ $desayuno->nombre }}</h5>
                        <p class="mb-1 text-muted">{{ $desayuno->descripcion }}</p>
                        <p class="precio mb-0">${{ number_format($desayuno->precio, 2) }}</p>
                    </div>
                    <button class="btn-agregar ms-3" onclick="agregarAlPedido({{ $desayuno->id }})">
                        <i class="fas fa-plus me-1"></i>Agregar
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Almuerzos -->
        <div class="categoria">
            <h2 class="mb-4" style="color: #8B4513; border-bottom: 2px solid #8B4513; padding-bottom: 10px;">
                <i class="fas fa-utensils me-2"></i>Almuerzos
            </h2>

            @foreach($almuerzos as $almuerzo)
            <div class="platillo">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="mb-1" style="color: #333;">{{ $almuerzo->nombre }}</h5>
                        <p class="mb-1 text-muted">{{ $almuerzo->descripcion }}</p>
                        <p class="precio mb-0">${{ number_format($almuerzo->precio, 2) }}</p>
                    </div>
                    <button class="btn-agregar ms-3" onclick="agregarAlPedido({{ $almuerzo->id }})">
                        <i class="fas fa-plus me-1"></i>Agregar
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Cenas -->
        <div class="categoria">
            <h2 class="mb-4" style="color: #8B4513; border-bottom: 2px solid #8B4513; padding-bottom: 10px;">
                <i class="fas fa-moon me-2"></i>Cenas
            </h2>

            @foreach($cenas as $cena)
            <div class="platillo">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="mb-1" style="color: #333;">{{ $cena->nombre }}</h5>
                        <p class="mb-1 text-muted">{{ $cena->descripcion }}</p>
                        <p class="precio mb-0">${{ number_format($cena->precio, 2) }}</p>
                    </div>
                    <button class="btn-agregar ms-3" onclick="agregarAlPedido({{ $cena->id }})">
                        <i class="fas fa-plus me-1"></i>Agregar
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function agregarAlPedido(platilloId) {
            // Redirigir al login si intentan agregar al carrito sin estar autenticados
            alert('Para realizar pedidos, por favor inicia sesión.');
            window.location.href = '{{ url("/login") }}';
        }
    </script>
</body>
</html>
