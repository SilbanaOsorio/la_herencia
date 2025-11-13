<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LA HERENCIA - Sabores con Historia</title>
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
            color: #333;
        }

        .hero-section {
            background: linear-gradient(rgba(139, 69, 19, 0.7), rgba(101, 67, 33, 0.8)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }

        .navbar {
            background-color: var(--dark-brown) !important;
        }

        .btn-primary {
            background-color: var(--primary-brown);
            border-color: var(--primary-brown);
        }

        .btn-primary:hover {
            background-color: var(--light-brown);
            border-color: var(--light-brown);
        }

        .section-title {
            color: var(--primary-brown);
            border-bottom: 2px solid var(--primary-brown);
            padding-bottom: 10px;
            margin-bottom: 30px;
            display: inline-block;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .custom-checkbox {
            margin-right: 10px;
            color: white;
        }

        .delivery-info {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
            color: white;
        }

        .step-icon {
            background-color: var(--primary-brown);
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .bg-light-brown {
            background-color: var(--beige);
        }

        footer {
            background-color: var(--dark-brown) !important;
        }

        .text-brown {
            color: var(--primary-brown);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: white !important;
        }

        .navbar-nav .nav-link:hover {
            color: var(--beige) !important;
        }

        .delivery-card {
            border-left: 4px solid var(--primary-brown);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-utensils"></i> LA HERENCIA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#como-ordenar">Cómo Ordenar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#nosotros">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#zona-entrega">Zona de Entrega</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    @auth
                        <!-- Usuario autenticado - mostrar menú según tipo de usuario -->
                        @if(auth()->user()->tipo_usuario === 'admin')
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a>
                        @elseif(auth()->user()->tipo_usuario === 'cliente')
                            <a class="nav-link" href="{{ route('cliente.dashboard') }}">Mi Cuenta</a>
                        @elseif(auth()->user()->tipo_usuario === 'repartidor')
                            <a class="nav-link" href="{{ route('repartidor.dashboard') }}">Panel Repartidor</a>
                        @elseif(auth()->user()->tipo_usuario === 'empleado')
                            <a class="nav-link" href="{{ route('cajero.dashboard') }}">Panel Cajero</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Cerrar Sesión</button>
                        </form>
                    @else
                        <!-- Usuario no autenticado -->
                        <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">SABORES CON HISTORIA</h1>
            <p class="lead">Disfruta de la auténtica cocina mexicana en la comodidad de tu hogar</p>

            <div class="delivery-info text-start d-inline-block p-4 rounded">
                <div class="mb-2">
                    <span class="custom-checkbox">□</span> Horario de pedidos: 9:00 AM - 8:00 PM
                </div>
                <div>
                    <span class="custom-checkbox">✓</span> Servicio solo en Centro de Valle de Bravo
                </div>
            </div>

            <div class="mt-4">
                @auth
                    @if(auth()->user()->tipo_usuario === 'cliente')
                        <a href="{{ route('cliente.menu') }}" class="btn btn-primary btn-lg">
                            VER MENÚ Y ORDENAR
                        </a>
                    @else
                        <a href="{{ route('cliente.menu') }}" class="btn btn-primary btn-lg">
                            VER MENÚ
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        INICIAR SESIÓN PARA ORDENAR
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Cómo Ordenar -->
    <section id="como-ordenar" class="py-5 bg-light-brown">
        <div class="container">
            <h2 class="text-center section-title">Cómo Ordenar</h2>
            <p class="text-center mb-5">Sigue estos sencillos pasos para recibir tu pedido</p>

            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <div class="card card-hover border-0 h-100">
                        <div class="card-body">
                            <div class="step-icon">
                                <i class="fas fa-sign-in-alt fa-2x"></i>
                            </div>
                            <h5>Inicia Sesión</h5>
                            <p class="text-muted">Regístrate o inicia sesión en tu cuenta para comenzar tu pedido</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="card card-hover border-0 h-100">
                        <div class="card-body">
                            <div class="step-icon">
                                <i class="fas fa-utensils fa-2x"></i>
                            </div>
                            <h5>Elige</h5>
                            <p class="text-muted">Selecciona tus platillos favoritos de nuestro menú en línea</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="card card-hover border-0 h-100">
                        <div class="card-body">
                            <div class="step-icon">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                            </div>
                            <h5>Agrega al Carrito</h5>
                            <p class="text-muted">Añade los productos a tu carrito y revisa tu pedido</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="card card-hover border-0 h-100">
                        <div class="card-body">
                            <div class="step-icon">
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                            <h5>Recibe tu Pedido</h5>
                            <p class="text-muted">Disfruta de tu comida en la comodidad de tu hogar</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nuestra Historia -->
    <section id="nosotros" class="py-5">
        <div class="container">
            <h2 class="section-title">Nuestra Historia</h2>
            <p class="lead">Más de tres generaciones dedicadas a la cocina tradicional mexicana</p>

            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="mb-3 text-brown">Una tradición familiar desde 1978</h3>
                    <p>
                        LA HERENCIA nació del sueño de la familia Mendoza por compartir los sabores auténticos de México con Valle de Bravo. Lo que comenzó como un pequeño comedor familiar, hoy es un referente de la gastronomía tradicional en la región.
                    </p>
                    <p>
                        Nuestras recetas han pasado de abuelas a madres y de madres a hijos, conservando siempre el sabor tradicional y el amor por los ingredientes frescos y locales. Cada platillo cuenta una historia y cada sabor evoca un recuerdo.
                    </p>
                    <p>
                        Hoy, continuamos honrando esta tradición mientras innovamos con nuevas propuestas que mantienen nuestra esencia.
                    </p>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                         alt="Nuestra Historia" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Zona de Entrega -->
    <section id="zona-entrega" class="py-5 bg-light-brown">
        <div class="container">
            <h2 class="text-center section-title">Zona de Entrega</h2>
            <p class="text-center mb-5">Verifica que te encuentres dentro de nuestra área de servicio</p>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card delivery-card">
                        <div class="card-body text-center p-4">
                            <h4 class="mb-4 text-brown">Servicio de Entrega a Domicilio</h4>
                            <p class="mb-4">Realizamos entregas exclusivamente en el centro de Valle de Bravo en un horario de 9:00 AM a 8:00 PM.</p>

                            <div class="row text-start">
                                <div class="col-md-4 mb-3">
                                    <h5 class="text-brown">Horario</h5>
                                    <p>9:00 AM - 8:00 PM</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <h5 class="text-brown">Zona de Entrega</h5>
                                    <p>Centro de Valle de Bravo</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <h5 class="text-brown">Tiempo de Entrega</h5>
                                    <p>30-45 minutos</p>
                                </div>
                            </div>

                            <div class="mt-4">
                                @auth
                                    @if(auth()->user()->tipo_usuario === 'cliente')
                                        <a href="{{ route('cliente.menu') }}" class="btn btn-primary btn-lg">Ordenar Ahora</a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar Sesión</a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar Sesión</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Contacto</h5>
                    <p>
                        Av. Principal #123, Centro, Valle de Bravo<br>
                        (722) 123 4567<br>
                        pedidos@laherencia.com
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Horarios</h5>
                    <p>
                        Pedidos en línea: 9:00 AM - 8:00 PM<br>
                        Restaurante: 8:00 AM - 10:00 PM<br>
                        Entrega a domicilio: 9:00 AM - 8:00 PM
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="#inicio" class="text-white text-decoration-none">Inicio</a></li>
                        <li><a href="#como-ordenar" class="text-white text-decoration-none">Cómo Ordenar</a></li>
                        <li><a href="#nosotros" class="text-white text-decoration-none">Nosotros</a></li>
                        <li><a href="#zona-entrega" class="text-white text-decoration-none">Zona de Entrega</a></li>
                        @auth
                            <li><a href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                   class="text-white text-decoration-none">Cerrar Sesión</a></li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <li><a href="{{ route('login') }}" class="text-white text-decoration-none">Iniciar Sesión</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} LA HERENCIA · Restaurante Valle de Bravo. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
