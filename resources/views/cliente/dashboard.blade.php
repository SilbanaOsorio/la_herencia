<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LA HERENCIA - Cliente</title>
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

        .text-brown {
            color: var(--primary-brown);
        }

        .bg-brown {
            background-color: var(--primary-brown);
        }

        .hero-section {
            background: linear-gradient(rgba(139, 69, 19, 0.8), rgba(101, 67, 33, 0.9)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }

        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .category-badge {
            background-color: var(--light-brown);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-brown);
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1050;
            overflow-y: auto;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
        }

        .cart-overlay.show {
            display: block;
        }

        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .platillo-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }

        .section-title {
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary-brown);
        }

        .filter-btn {
            border: 1px solid var(--primary-brown);
            color: var(--primary-brown);
            background: white;
            margin: 5px;
            border-radius: 20px;
        }

        .filter-btn.active {
            background-color: var(--primary-brown);
            color: white;
        }

        .footer {
            background-color: var(--dark-brown);
            color: white;
            padding: 40px 0;
        }

        @media (max-width: 768px) {
            .cart-sidebar {
                width: 100%;
                right: -100%;
            }

            .hero-section {
                padding: 60px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-utensils"></i> LA HERENCIA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menú</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pedidos">Mis Pedidos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <button class="btn btn-outline-light position-relative me-3" id="cartButton">
                        <i class="fas fa-shopping-cart"></i> Carrito
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">0</span>
                    </button>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> Mi Cuenta
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#perfil"><i class="fas fa-user me-2"></i> Mi Perfil</a></li>
                            <li><a class="dropdown-item" href="#direcciones"><i class="fas fa-map-marker-alt me-2"></i> Mis Direcciones</a></li>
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
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center" id="inicio">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Bienvenido a LA HERENCIA</h1>
            <p class="lead mb-4">Sabores tradicionales que perduran en el tiempo</p>
            <a href="#menu" class="btn btn-primary btn-lg">
                <i class="fas fa-utensils me-2"></i> Ver Menú Completo
            </a>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="py-5" id="menu">
        <div class="container">
            <h2 class="section-title">Nuestro Menú</h2>

            <!-- Filtros de Categorías -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center">
                        <button class="filter-btn active" data-category="todas">Todas</button>
                        <button class="filter-btn" data-category="bebidas">Bebidas</button>
                        <button class="filter-btn" data-category="desayunos">Desayunos</button>
                        <button class="filter-btn" data-category="almuerzos">Almuerzos</button>
                        <button class="filter-btn" data-category="cenas">Cenas</button>
                        <button class="filter-btn" data-category="postres">Postres</button>
                    </div>
                </div>
            </div>

            <!-- Búsqueda -->
            <div class="row mb-4">
                <div class="col-md-6 mx-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Buscar platillo..." id="searchInput">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Grid de Platillos -->
            <div class="row" id="platillosGrid">
                <!-- Los platillos se cargarán dinámicamente con JavaScript -->
            </div>
        </div>
    </section>

    <!-- Pedidos Recientes -->
    <section class="py-5 bg-light" id="pedidos">
        <div class="container">
            <h2 class="section-title">Mis Pedidos Recientes</h2>
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID Pedido</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="pedidosTable">
                                <!-- Los pedidos se cargarán dinámicamente -->
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-outline-primary">Ver Todos Mis Pedidos</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section class="py-5" id="contacto">
        <div class="container">
            <h2 class="section-title">Contacto</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-map-marker-alt text-brown me-2"></i>Dirección</h5>
                            <p class="card-text">Av. Principal #123, Valle de Bravo, México</p>

                            <h5 class="card-title mt-4"><i class="fas fa-phone text-brown me-2"></i>Teléfono</h5>
                            <p class="card-text">+52 123 456 7890</p>

                            <h5 class="card-title mt-4"><i class="fas fa-envelope text-brown me-2"></i>Email</h5>
                            <p class="card-text">info@laherencia.com</p>

                            <h5 class="card-title mt-4"><i class="fas fa-clock text-brown me-2"></i>Horario</h5>
                            <p class="card-text">Lunes a Domingo: 8:00 AM - 10:00 PM</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Envíanos un Mensaje</h5>
                            <form>
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email">
                                </div>
                                <div class="mb-3">
                                    <label for="mensaje" class="form-label">Mensaje</label>
                                    <textarea class="form-control" id="mensaje" rows="4"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-utensils me-2"></i>LA HERENCIA</h5>
                    <p>Sabores tradicionales que honran nuestra herencia culinaria.</p>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5>Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="#inicio" class="text-white-50">Inicio</a></li>
                        <li><a href="#menu" class="text-white-50">Menú</a></li>
                        <li><a href="#pedidos" class="text-white-50">Mis Pedidos</a></li>
                        <li><a href="#contacto" class="text-white-50">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Métodos de Pago</h5>
                    <div class="payment-methods">
                        <i class="fab fa-cc-visa fa-2x text-white-50 me-2"></i>
                        <i class="fab fa-cc-mastercard fa-2x text-white-50 me-2"></i>
                        <i class="fab fa-cc-paypal fa-2x text-white-50 me-2"></i>
                        <i class="fas fa-money-bill-wave fa-2x text-white-50"></i>
                    </div>
                    <p class="mt-3 text-white-50">© 2023 LA HERENCIA. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header p-3 bg-brown text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Mi Carrito</h5>
            <button class="btn btn-sm btn-light" id="closeCart">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-body p-3">
            <div id="cartItems">
                <!-- Los items del carrito se mostrarán aquí -->
            </div>
            <div class="cart-total p-3 border-top">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span id="cartSubtotal">$0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Envío:</span>
                    <span id="cartShipping">$25.00</span>
                </div>
                <div class="d-flex justify-content-between mb-3 fw-bold">
                    <span>Total:</span>
                    <span id="cartTotal">$0.00</span>
                </div>
                <button class="btn btn-primary w-100" id="checkoutBtn">
                    <i class="fas fa-credit-card me-2"></i> Proceder al Pago
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para los platillos
        const platillos = [
            {
                id: 1,
                nombre: "Jugo de Naranja Natural",
                categoria: "bebidas",
                descripcion: "Jugo de naranja recién exprimido - 8 onzas",
                precio: 50,
                imagen: "https://via.placeholder.com/300x200?text=Jugo+Naranja",
                disponible: true
            },
            {
                id: 2,
                nombre: "Limonada Natural",
                categoria: "bebidas",
                descripcion: "Limonada refrescante - 8 onzas",
                precio: 60,
                imagen: "https://via.placeholder.com/300x200?text=Limonada",
                disponible: true
            },
            {
                id: 3,
                nombre: "Huevos Rancheros",
                categoria: "desayunos",
                descripcion: "Huevos fritos con salsa ranchera y frijoles",
                precio: 120,
                imagen: "https://via.placeholder.com/300x200?text=Huevos+Rancheros",
                disponible: true
            },
            {
                id: 4,
                nombre: "Pollo a la Plancha",
                categoria: "almuerzos",
                descripcion: "Pechuga de pollo a la plancha con vegetales",
                precio: 180,
                imagen: "https://via.placeholder.com/300x200?text=Pollo+Plancha",
                disponible: true
            },
            {
                id: 5,
                nombre: "Filete Mignon",
                categoria: "cenas",
                descripcion: "Corte premium de res con guarnición",
                precio: 280,
                imagen: "https://via.placeholder.com/300x200?text=Filete+Mignon",
                disponible: true
            },
            {
                id: 6,
                nombre: "Flan Casero",
                categoria: "postres",
                descripcion: "Delicioso flan casero con caramelo",
                precio: 80,
                imagen: "https://via.placeholder.com/300x200?text=Flan+Casero",
                disponible: true
            }
        ];

        // Datos de ejemplo para pedidos
        const pedidos = [
            {
                id: 1001,
                fecha: "2023-10-15",
                total: 230,
                estado: "entregado"
            },
            {
                id: 1002,
                fecha: "2023-10-16",
                total: 120,
                estado: "en_camino"
            }
        ];

        // Carrito de compras
        let carrito = [];
        let filtroCategoria = 'todas';
        let busqueda = '';

        // Inicializar la aplicación
        document.addEventListener('DOMContentLoaded', function() {
            cargarPlatillos();
            cargarPedidos();
            inicializarEventListeners();
        });

        // Cargar platillos en la grid
        function cargarPlatillos() {
            const grid = document.getElementById('platillosGrid');
            grid.innerHTML = '';

            const platillosFiltrados = platillos.filter(platillo => {
                const coincideCategoria = filtroCategoria === 'todas' || platillo.categoria === filtroCategoria;
                const coincideBusqueda = platillo.nombre.toLowerCase().includes(busqueda.toLowerCase()) ||
                                       platillo.descripcion.toLowerCase().includes(busqueda.toLowerCase());
                return coincideCategoria && coincideBusqueda && platillo.disponible;
            });

            if (platillosFiltrados.length === 0) {
                grid.innerHTML = `
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No se encontraron platillos</h4>
                        <p class="text-muted">Intenta con otros filtros o términos de búsqueda</p>
                    </div>
                `;
                return;
            }

            platillosFiltrados.forEach(platillo => {
                const col = document.createElement('div');
                col.className = 'col-md-6 col-lg-4 mb-4';
                col.innerHTML = `
                    <div class="card h-100">
                        <img src="${platillo.imagen}" class="card-img-top" alt="${platillo.nombre}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">${platillo.nombre}</h5>
                                <span class="category-badge">${platillo.categoria}</span>
                            </div>
                            <p class="card-text flex-grow-1">${platillo.descripcion}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="price-tag">$${platillo.precio}</span>
                                <button class="btn btn-primary btn-sm agregar-carrito" data-id="${platillo.id}">
                                    <i class="fas fa-plus me-1"></i> Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.appendChild(col);
            });

            // Agregar event listeners a los botones de agregar al carrito
            document.querySelectorAll('.agregar-carrito').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    agregarAlCarrito(id);
                });
            });
        }

        // Cargar pedidos en la tabla
        function cargarPedidos() {
            const tbody = document.getElementById('pedidosTable');
            tbody.innerHTML = '';

            if (pedidos.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-2x text-muted mb-2"></i>
                            <p class="text-muted">No tienes pedidos recientes</p>
                        </td>
                    </tr>
                `;
                return;
            }

            pedidos.forEach(pedido => {
                const fila = document.createElement('tr');
                fila.innerHTML = `
                    <td>#${pedido.id}</td>
                    <td>${new Date(pedido.fecha).toLocaleDateString()}</td>
                    <td>$${pedido.total}</td>
                    <td><span class="badge ${obtenerClaseEstado(pedido.estado)}">${obtenerTextoEstado(pedido.estado)}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i> Ver
                        </button>
                    </td>
                `;
                tbody.appendChild(fila);
            });
        }

        // Inicializar event listeners
        function inicializarEventListeners() {
            // Filtros de categoría
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    filtroCategoria = this.getAttribute('data-category');
                    cargarPlatillos();
                });
            });

            // Búsqueda
            document.getElementById('searchInput').addEventListener('input', function() {
                busqueda = this.value;
                cargarPlatillos();
            });

            // Carrito
            document.getElementById('cartButton').addEventListener('click', abrirCarrito);
            document.getElementById('closeCart').addEventListener('click', cerrarCarrito);
            document.getElementById('cartOverlay').addEventListener('click', cerrarCarrito);
            document.getElementById('checkoutBtn').addEventListener('click', procederPago);
        }

        // Funciones del carrito
        function agregarAlCarrito(id) {
            const platillo = platillos.find(p => p.id === id);
            if (!platillo) return;

            const itemExistente = carrito.find(item => item.id === id);
            if (itemExistente) {
                itemExistente.cantidad++;
            } else {
                carrito.push({
                    ...platillo,
                    cantidad: 1
                });
            }

            actualizarCarrito();
            mostrarNotificacion(`${platillo.nombre} agregado al carrito`);
        }

        function actualizarCarrito() {
            const cartItems = document.getElementById('cartItems');
            const cartCount = document.getElementById('cartCount');
            const cartSubtotal = document.getElementById('cartSubtotal');
            const cartTotal = document.getElementById('cartTotal');

            cartItems.innerHTML = '';
            let subtotal = 0;

            if (carrito.length === 0) {
                cartItems.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tu carrito está vacío</p>
                    </div>
                `;
            } else {
                carrito.forEach(item => {
                    const itemTotal = item.precio * item.cantidad;
                    subtotal += itemTotal;

                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'cart-item';
                    itemDiv.innerHTML = `
                        <div class="d-flex align-items-center">
                            <img src="${item.imagen}" alt="${item.nombre}" class="platillo-img me-3">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">${item.nombre}</h6>
                                <p class="text-muted mb-1">$${item.precio}</p>
                                <div class="quantity-controls">
                                    <button class="quantity-btn disminuir-cantidad" data-id="${item.id}">-</button>
                                    <span>${item.cantidad}</span>
                                    <button class="quantity-btn aumentar-cantidad" data-id="${item.id}">+</button>
                                    <button class="btn btn-sm btn-outline-danger ms-2 eliminar-item" data-id="${item.id}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="text-end">
                                <strong>$${itemTotal}</strong>
                            </div>
                        </div>
                    `;
                    cartItems.appendChild(itemDiv);
                });

                // Agregar event listeners a los controles de cantidad
                document.querySelectorAll('.disminuir-cantidad').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        disminuirCantidad(id);
                    });
                });

                document.querySelectorAll('.aumentar-cantidad').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        aumentarCantidad(id);
                    });
                });

                document.querySelectorAll('.eliminar-item').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const id = parseInt(this.getAttribute('data-id'));
                        eliminarDelCarrito(id);
                    });
                });
            }

            const envio = 25;
            const total = subtotal + envio;

            cartCount.textContent = carrito.reduce((sum, item) => sum + item.cantidad, 0);
            cartSubtotal.textContent = `$${subtotal.toFixed(2)}`;
            cartTotal.textContent = `$${total.toFixed(2)}`;
        }

        function disminuirCantidad(id) {
            const item = carrito.find(item => item.id === id);
            if (item && item.cantidad > 1) {
                item.cantidad--;
            } else {
                eliminarDelCarrito(id);
            }
            actualizarCarrito();
        }

        function aumentarCantidad(id) {
            const item = carrito.find(item => item.id === id);
            if (item) {
                item.cantidad++;
                actualizarCarrito();
            }
        }

        function eliminarDelCarrito(id) {
            carrito = carrito.filter(item => item.id !== id);
            actualizarCarrito();
        }

        function abrirCarrito() {
            document.getElementById('cartSidebar').classList.add('open');
            document.getElementById('cartOverlay').classList.add('show');
        }

        function cerrarCarrito() {
            document.getElementById('cartSidebar').classList.remove('open');
            document.getElementById('cartOverlay').classList.remove('show');
        }

        function procederPago() {
            if (carrito.length === 0) {
                alert('Tu carrito está vacío');
                return;
            }
            alert('Redirigiendo al proceso de pago...');
            // Aquí iría la lógica para redirigir al proceso de pago
        }

        function mostrarNotificacion(mensaje) {
            // Crear notificación toast
            const toast = document.createElement('div');
            toast.className = 'position-fixed bottom-0 end-0 p-3';
            toast.style.zIndex = '11';
            toast.innerHTML = `
                <div class="toast show" role="alert">
                    <div class="toast-header">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong class="me-auto">LA HERENCIA</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        ${mensaje}
                    </div>
                </div>
            `;
            document.body.appendChild(toast);

            // Auto-eliminar después de 3 segundos
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }

        // Funciones auxiliares
        function obtenerClaseEstado(estado) {
            switch(estado) {
                case 'entregado': return 'bg-success';
                case 'en_camino': return 'bg-info';
                case 'preparando': return 'bg-warning';
                case 'pendiente': return 'bg-secondary';
                default: return 'bg-secondary';
            }
        }

        function obtenerTextoEstado(estado) {
            switch(estado) {
                case 'entregado': return 'Entregado';
                case 'en_camino': return 'En Camino';
                case 'preparando': return 'Preparando';
                case 'pendiente': return 'Pendiente';
                default: return estado;
            }
        }

        // Smooth scroll para enlaces internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
