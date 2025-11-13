@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-0">
            <div class="d-flex flex-column p-3">
                <h4 class="text-white mb-4">LA HERENCIA</h4>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.alimentos') }}" class="nav-link active">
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
            </div>
        </div>

        <!-- Main Content -->
        <main class="col-md-9 col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-brown">Gestión de Alimentos</h2>
                <a href="{{ route('admin.alimentos.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Agregar Alimento
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Precio</th>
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
                                        <span class="badge bg-secondary">{{ $alimento->categoria->categoria ?? 'Sin categoría' }}</span>
                                    </td>
                                    <td>{{ Str::limit($alimento->descripcion, 50) }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.alimentos.edit', $alimento->id) }}"
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.alimentos.destroy', $alimento->id) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Estás seguro de eliminar este alimento?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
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
