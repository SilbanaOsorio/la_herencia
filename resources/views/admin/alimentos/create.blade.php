@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar (MISMO DISEÑO CAFÉ, COPIADO EXACTO DE TU MENÚ) -->
        <div class="col-md-3 col-lg-2 p-0" style="background-color:#5A2D0C; min-height:100vh;">
            <div class="d-flex flex-column p-3 text-white" style="height:100%;">
                <h4 class="text-white mb-4">LA HERENCIA</h4>

                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu') }}" class="nav-link text-white">
                            <i class="fas fa-utensils me-2"></i> Menú
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.pedidos') }}" class="nav-link text-white">
                            <i class="fas fa-clipboard-list me-2"></i> Pedidos
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.clientes') }}" class="nav-link text-white">
                            <i class="fas fa-users me-2"></i> Clientes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.repartidores') }}" class="nav-link text-white">
                            <i class="fas fa-motorcycle me-2"></i> Repartidores
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.empleados') }}" class="nav-link text-white">
                            <i class="fas fa-user-tie me-2"></i> Empleados
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reportes') }}" class="nav-link text-white">
                            <i class="fas fa-chart-bar me-2"></i> Reportes
                        </a>
                    </li>
                </ul>

                <div class="mt-auto">
                    <a href="{{ route('logout') }}" class="btn btn-outline-light w-100">
                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="col-md-9 col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="color:#5A2D0C;">Agregar Nuevo Alimento</h2>
                <a href="{{ route('admin.alimentos') }}" class="btn"
                   style="background-color:#A66A3F; color:white;">
                    <i class="fas fa-arrow-left me-2"></i> Volver
                </a>
            </div>

            <div class="card border-0 shadow" style="border-left:5px solid #5A2D0C;">
                <div class="card-body">

                    <form action="{{ route('admin.alimentos.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color:#5A2D0C;">Nombre del Alimento</label>
                                <input type="text" class="form-control border-dark" name="nombre" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color:#5A2D0C;">Precio</label>
                                <input type="number" step="0.01" class="form-control border-dark" name="precio" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color:#5A2D0C;">Categoría</label>
                            <select class="form-select border-dark" name="categoria_id" required>
                                <option value="">Seleccionar categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color:#5A2D0C;">Descripción</label>
                            <textarea class="form-control border-dark" name="descripcion" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn px-4"
                                style="background-color:#5A2D0C; color:white;">
                            <i class="fas fa-save me-2"></i> Guardar Alimento
                        </button>

                    </form>

                </div>
            </div>

        </main>
    </div>
</div>
@endsection
