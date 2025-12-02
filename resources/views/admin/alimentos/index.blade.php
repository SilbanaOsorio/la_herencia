@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR CAFÉ -->
        <div class="col-md-3 col-lg-2 p-0" style="background-color:#5A2D0C; min-height:100vh;">
            <div class="d-flex flex-column p-3 text-white">
                <h4 class="mb-4">LA HERENCIA</h4>

                <ul class="nav nav-pills flex-column mb-auto">
                    <li><a href="{{ route('admin.dashboard') }}" class="nav-link text-white"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                    <li><a href="{{ route('admin.menu') }}" class="nav-link text-white"><i class="fas fa-utensils me-2"></i>Menú</a></li>
                    <li><a href="{{ route('admin.pedidos') }}" class="nav-link text-white"><i class="fas fa-clipboard-list me-2"></i>Pedidos</a></li>
                    <li><a href="{{ route('admin.clientes') }}" class="nav-link text-white"><i class="fas fa-users me-2"></i>Clientes</a></li>
                    <li><a href="{{ route('admin.repartidores') }}" class="nav-link text-white"><i class="fas fa-motorcycle me-2"></i>Repartidores</a></li>
                    <li><a href="{{ route('admin.empleados') }}" class="nav-link text-white"><i class="fas fa-user-tie me-2"></i>Empleados</a></li>
                    <li><a href="{{ route('admin.reportes') }}" class="nav-link text-white"><i class="fas fa-chart-bar me-2"></i>Reportes</a></li>
                </ul>

                <div class="mt-auto">
                    <a href="{{ route('logout') }}" class="btn btn-outline-light w-100">
                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <main class="col-md-9 col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 style="color:#5A2D0C;">Gestión de Alimentos</h2>
                <a href="{{ route('admin.alimentos.create') }}" class="btn" style="background-color:#5A2D0C; color:white;">
                    <i class="fas fa-plus me-1"></i> Agregar Alimento
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow" style="border-left:5px solid #5A2D0C;">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background-color:#7A3E10; color:white;">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Precio</th>
                                    <th>Precio IVA</th> {{-- NUEVA COLUMNA --}}
                                    <th>Categoría</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($alimentos as $alimento)
                                <tr>
                                    <td>{{ $alimento->nombre }}</td>

                                    <td>${{ number_format($alimento->precio, 2) }}</td>

                                    <td>
                                        ${{ number_format($alimento->precio_iva, 2) }}
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $alimento->categoria->categoria ?? 'Sin categoría' }}
                                        </span>
                                    </td>

                                    <td>{{ Str::limit($alimento->descripcion, 50) }}</td>

                                    <td>
                                        <a href="{{ route('admin.alimentos.edit', $alimento->id) }}"
                                           class="btn btn-warning btn-sm me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.alimentos.destroy', $alimento->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Eliminar este alimento?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>
@endsection
