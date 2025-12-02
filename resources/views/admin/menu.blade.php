@extends('layouts.admin')

@section('title', 'Gestión del Menú')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-brown">Gestión del Menú</h2>
        <div>
            <a href="{{ route('admin.alimentos.create') }}" class="btn btn-brown">
                <i class="fas fa-plus me-2"></i>Agregar Alimento
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Resumen de Categorías -->
    <div class="row mb-4">
        <div class="col-md-2 mb-3">
            <div class="card bg-primary text-white text-center">
                <div class="card-body py-3">
                    <i class="fas fa-glass-whiskey fa-2x mb-2"></i>
                    <h5>Bebidas</h5>
                    <h3>{{ $alimentos->where('categoria_id', 1)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-success text-white text-center">
                <div class="card-body py-3">
                    <i class="fas fa-egg fa-2x mb-2"></i>
                    <h5>Desayunos</h5>
                    <h3>{{ $alimentos->where('categoria_id', 2)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-info text-white text-center">
                <div class="card-body py-3">
                    <i class="fas fa-utensils fa-2x mb-2"></i>
                    <h5>Almuerzos</h5>
                    <h3>{{ $alimentos->where('categoria_id', 3)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-warning text-white text-center">
                <div class="card-body py-3">
                    <i class="fas fa-moon fa-2x mb-2"></i>
                    <h5>Cenas</h5>
                    <h3>{{ $alimentos->where('categoria_id', 4)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-danger text-white text-center">
                <div class="card-body py-3">
                    <i class="fas fa-ice-cream fa-2x mb-2"></i>
                    <h5>Postres</h5>
                    <h3>{{ $alimentos->where('categoria_id', 5)->count() ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card bg-secondary text-white text-center">
                <div class="card-body py-3">
                    <i class="fas fa-utensil-spoon fa-2x mb-2"></i>
                    <h5>Total</h5>
                    <h3>{{ $alimentos->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-utensils me-2"></i>Lista de Alimentos
            </h5>
        </div>
        <div class="card-body">
            @if($alimentos->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-brown text-white">
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alimentos as $alimento)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="product-icon bg-light-brown text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-utensil-spoon"></i>
                                    </div>
                                    <div>
                                        <strong>{{ $alimento->nombre }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" style="background-color: {{ $alimento->categoria->color ?? '#6c757d' }};">
                                    {{ $alimento->categoria->categoria ?? 'Sin categoría' }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ Str::limit($alimento->descripcion, 50) }}</small>
                            </td>
                            <td>
                                <strong class="text-success">${{ number_format($alimento->precio, 2) }}</strong>
                            </td>
                            <td>
                                @if($alimento->disponible)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Disponible
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>No disponible
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.alimentos.edit', $alimento->id) }}"
                                       class="btn btn-outline-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.alimentos.destroy', $alimento->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger"
                                                title="Eliminar"
                                                onclick="return confirm('¿Eliminar {{ $alimento->nombre }}?')">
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
            @else
            <div class="text-center py-5">
                <i class="fas fa-utensils fa-4x text-muted mb-3"></i>
                <h4>No hay alimentos en el menú</h4>
                <p class="text-muted">Comienza agregando nuevos productos al menú.</p>
                <a href="{{ route('admin.alimentos.create') }}" class="btn btn-brown">
                    <i class="fas fa-plus me-2"></i>Agregar Primer Producto
                </a>
            </div>
            @endif
        </div>
    </div>
@endsection

<style>
    .table-brown {
        background-color: var(--primary-brown) !important;
    }
    .product-icon {
        background-color: var(--light-brown) !important;
    }
    .bg-light-brown {
        background-color: var(--light-brown) !important;
    }
</style>c
