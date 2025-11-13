<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - LA HERENCIA</title>
    <style>
        .categoria {
            margin: 30px 0;
            padding: 20px;
            border: 2px solid #8B4513;
            border-radius: 10px;
            background: #fffaf0;
        }
        .platillo {
            margin: 15px 0;
            padding: 15px;
            background: white;
            border-radius: 8px;
            border-left: 4px solid #8B4513;
        }
        .precio {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.2em;
        }
        .btn-agregar {
            background: #8B4513;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-agregar:hover {
            background: #654321;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav style="background: #8B4513; color: white; padding: 15px; display: flex; justify-content: space-between;">
        <div>
            <a href="{{ url('/') }}" style="color: white; text-decoration: none; margin: 0 15px;">Inicio</a>
            <a href="{{ route('menu') }}" style="color: white; text-decoration: none; margin: 0 15px;">Menú</a>
            <a href="{{ url('/bebidas') }}" style="color: white; text-decoration: none; margin: 0 15px;">Bebidas</a>
            <a href="{{ url('/desayunos') }}" style="color: white; text-decoration: none; margin: 0 15px;">Desayunos</a>
            <a href="{{ url('/almuerzos') }}" style="color: white; text-decoration: none; margin: 0 15px;">Almuerzos</a>
            <a href="{{ url('/cenas') }}" style="color: white; text-decoration: none; margin: 0 15px;">Cenas</a>
        </div>
        <div>
            <a href="{{ url('/login') }}" style="color: white; text-decoration: none; margin: 0 15px;">Iniciar Sesión</a>
        </div>
    </nav>

    <div style="padding: 20px; max-width: 1200px; margin: 0 auto;">
        <h1 style="text-align: center; color: #8B4513;">LA HERENCIA - Menú Completo</h1>
        <p style="text-align: center;">Descubre los sabores auténticos de LA HERENCIA</p>

        @foreach($categorias as $categoria)
        @if($categoria->alimentos->count() > 0)
        <div class="categoria">
            <h2 style="color: #8B4513; border-bottom: 2px solid #8B4513; padding-bottom: 10px;">
                {{ $categoria->categoria }}
            </h2>

            @foreach($categoria->alimentos as $alimento)
            <div class="platillo">
                <div style="display: flex; justify-content: between; align-items: center;">
                    <div style="flex: 1;">
                        <h3 style="margin: 0; color: #333;">{{ $alimento->nombre }}</h3>
                        <p style="margin: 5px 0; color: #666;">{{ $alimento->descripcion }}</p>
                        <p class="precio">${{ number_format($alimento->precio, 2) }}</p>
                    </div>
                    <button class="btn-agregar" onclick="agregarAlPedido({{ $alimento->id }})">
                        Agregar al Pedido
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        @endforeach
    </div>

    <script>
        function agregarAlPedido(platilloId) {
            // Aquí iría la lógica para agregar al carrito
            alert('Producto agregado al pedido. ID: ' + platilloId);
            // En el futuro, esto se conectará con el sistema de pedidos
        }
    </script>
</body>
</html>
