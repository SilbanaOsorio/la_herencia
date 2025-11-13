<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - LA HERENCIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        :root {
            --primary-brown: #8B4513;
            --light-brown: #A0522D;
            --dark-brown: #654321;
            --cream: #F5F5DC;
            --beige: #F5DEB3;
        }

        body {
            background: linear-gradient(rgba(139, 69, 19, 0.7), rgba(101, 67, 33, 0.8)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .register-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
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

        .conditional-field {
            display: none;
        }

        .form-section {
            border-left: 4px solid var(--primary-brown);
            padding-left: 15px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: var(--primary-brown);
            box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
        }

        .alert ul {
            margin-bottom: 0;
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary-brown);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card register-card shadow">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-utensils fa-3x text-brown mb-3"></i>
                                <h2 class="text-brown">LA HERENCIA</h2>
                                <p class="text-muted">Crea tu cuenta para comenzar a realizar pedidos</p>
                            </div>

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register') }}" id="registerForm">
                                @csrf

                                <!-- Sección 1: Información Personal -->
                                <div class="form-section">
                                    <h5 class="text-brown mb-3">
                                        <i class="fas fa-user"></i> Información Personal
                                    </h5>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="nombre" class="form-label">Nombre *</label>
                                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Tu nombre" required autofocus maxlength="100">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="apellido_paterno" class="form-label">Apellido Paterno *</label>
                                                <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno') }}" placeholder="Apellido paterno" required maxlength="100">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="apellido_materno" class="form-label">Apellido Materno *</label>
                                                <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno') }}" placeholder="Apellido materno" required maxlength="100">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="telefono" class="form-label">Teléfono *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                    <input type="tel" class="form-control" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="10 dígitos" required maxlength="10" pattern="[0-9]{10}">
                                                </div>
                                                <small class="form-text text-muted">10 dígitos sin espacios</small>
                                                <div class="invalid-feedback" id="telefono-error"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="correo" class="form-label">Correo Electrónico *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                    <input type="email" class="form-control" id="correo" name="correo" value="{{ old('correo') }}" placeholder="tu@correo.com" required maxlength="100">
                                                </div>
                                                <div class="invalid-feedback" id="correo-error"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="tipo_usuario" class="form-label">Tipo de Usuario *</label>
                                                <select class="form-control" id="tipo_usuario" name="tipo_usuario" required>
                                                    <option value="">-- Selecciona un tipo --</option>
                                                    <option value="cliente" {{ old('tipo_usuario') == 'cliente' ? 'selected' : '' }}>Cliente</option>
                                                    <option value="repartidor" {{ old('tipo_usuario') == 'repartidor' ? 'selected' : '' }}>Repartidor</option>
                                                    <option value="empleado" {{ old('tipo_usuario') == 'empleado' ? 'selected' : '' }}>Empleado</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="contrasena" class="form-label">Contraseña *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                    <input type="password" class="form-control" id="contrasena" name="contrasena" placeholder="Crea una contraseña segura" required minlength="8" maxlength="100">
                                                </div>
                                                <small class="form-text text-muted">Mínimo 8 caracteres</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="contrasena_confirmation" class="form-label">Confirmar Contraseña *</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                    <input type="password" class="form-control" id="contrasena_confirmation" name="contrasena_confirmation" placeholder="Repite tu contraseña" required minlength="8" maxlength="100">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sección 2: Campos Condicionales -->
                                <div class="form-section">
                                    <!-- Campo para Cliente -->
                                    <div class="conditional-field" id="cliente-field">
                                        <h5 class="text-brown mb-3">
                                            <i class="fas fa-home"></i> Dirección de Entrega
                                        </h5>
                                        <div class="mb-3">
                                            <label for="direccion" class="form-label">Dirección de Entrega *</label>
                                            <textarea class="form-control" id="direccion" name="direccion" rows="3" placeholder="Ingresa tu dirección completa para entregas en Valle de Bravo" maxlength="255">{{ old('direccion') }}</textarea>
                                            <small class="form-text text-muted">Dirección completa para entregas en Valle de Bravo</small>
                                        </div>
                                    </div>

                                    <!-- Campo para Empleado -->
                                    <div class="conditional-field" id="empleado-field">
                                        <h5 class="text-brown mb-3">
                                            <i class="fas fa-briefcase"></i> Información de Empleado
                                        </h5>
                                        <div class="mb-3">
                                            <label for="tipo_empleado_id" class="form-label">Tipo de Empleado *</label>
                                            <select class="form-control" id="tipo_empleado_id" name="tipo_empleado_id">
                                                <option value="">-- Selecciona un puesto --</option>
                                                @foreach($tiposEmpleado as $tipo)
                                                    <option value="{{ $tipo->id }}" {{ old('tipo_empleado_id') == $tipo->id ? 'selected' : '' }}>
                                                        {{ $tipo->puesto }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Información para Repartidor -->
                                    <div class="conditional-field" id="repartidor-field">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            <strong>Información para Repartidores:</strong><br>
                                            Una vez registrado, tu cuenta estará activa y podrás comenzar a recibir pedidos inmediatamente.
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                                    <i class="fas fa-user-plus"></i>
                                    <span id="submitText">Registrarse</span>
                                    <div class="loading-spinner" id="loadingSpinner"></div>
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <p>¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-brown">Inicia sesión aquí</a></p>
                                <a href="{{ route('home') }}" class="text-muted">
                                    <i class="fas fa-arrow-left"></i> Volver al inicio
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tipoUsuario = document.getElementById('tipo_usuario');
            const clienteField = document.getElementById('cliente-field');
            const empleadoField = document.getElementById('empleado-field');
            const repartidorField = document.getElementById('repartidor-field');
            const direccionInput = document.getElementById('direccion');
            const tipoEmpleadoInput = document.getElementById('tipo_empleado_id');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const registerForm = document.getElementById('registerForm');

            // CSRF Token para AJAX
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            function toggleFields() {
                clienteField.style.display = 'none';
                empleadoField.style.display = 'none';
                repartidorField.style.display = 'none';

                direccionInput.removeAttribute('required');
                tipoEmpleadoInput.removeAttribute('required');

                direccionInput.disabled = true;
                tipoEmpleadoInput.disabled = true;

                switch(tipoUsuario.value) {
                    case 'cliente':
                        clienteField.style.display = 'block';
                        direccionInput.setAttribute('required', 'required');
                        direccionInput.disabled = false;
                        break;
                    case 'empleado':
                        empleadoField.style.display = 'block';
                        tipoEmpleadoInput.setAttribute('required', 'required');
                        tipoEmpleadoInput.disabled = false;
                        break;
                    case 'repartidor':
                        repartidorField.style.display = 'block';
                        break;
                }
            }

            // Validación en tiempo real de email
            document.getElementById('correo').addEventListener('blur', function() {
                const email = this.value;
                const emailError = document.getElementById('correo-error');

                if (email && isValidEmail(email)) {
                    fetch('/check-email', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ email: email })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            this.classList.add('is-invalid');
                            emailError.textContent = 'Este correo electrónico ya está registrado.';
                        } else {
                            this.classList.remove('is-invalid');
                            emailError.textContent = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                }
            });

            // Validación en tiempo real de teléfono
            document.getElementById('telefono').addEventListener('blur', function() {
                const phone = this.value;
                const phoneError = document.getElementById('telefono-error');

                if (phone && isValidPhone(phone)) {
                    fetch('/check-phone', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ phone: phone })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            this.classList.add('is-invalid');
                            phoneError.textContent = 'Este número de teléfono ya está registrado.';
                        } else {
                            this.classList.remove('is-invalid');
                            phoneError.textContent = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                }
            });

            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            function isValidPhone(phone) {
                const phoneRegex = /^[0-9]{10}$/;
                return phoneRegex.test(phone);
            }

            // Event listeners
            tipoUsuario.addEventListener('change', toggleFields);
            toggleFields();

            // Validación antes de enviar el formulario
            registerForm.addEventListener('submit', function(e) {
                const tipoUsuarioValue = tipoUsuario.value;
                let isValid = true;

                // Mostrar loading
                submitText.style.display = 'none';
                loadingSpinner.style.display = 'inline-block';
                submitBtn.disabled = true;

                if (tipoUsuarioValue === 'cliente' && !direccionInput.value.trim()) {
                    e.preventDefault();
                    showError('Por favor ingresa tu dirección');
                    isValid = false;
                }

                if (tipoUsuarioValue === 'empleado' && !tipoEmpleadoInput.value) {
                    e.preventDefault();
                    showError('Por favor selecciona un tipo de empleado');
                    isValid = false;
                }

                const contrasena = document.getElementById('contrasena').value;
                const contrasenaConfirmacion = document.getElementById('contrasena_confirmation').value;

                if (contrasena !== contrasenaConfirmacion) {
                    e.preventDefault();
                    showError('Las contraseñas no coinciden');
                    isValid = false;
                }

                // Si hay errores, ocultar loading
                if (!isValid) {
                    submitText.style.display = 'inline';
                    loadingSpinner.style.display = 'none';
                    submitBtn.disabled = false;
                }
            });

            function showError(message) {
                // Puedes implementar un toast o alert más elegante aquí
                alert(message);
            }
        });
    </script>
</body>
</html>
