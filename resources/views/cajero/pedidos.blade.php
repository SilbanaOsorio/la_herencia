@extends('layouts.cajero')

@section('title', 'Gestión de Pedidos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-brown">Gestión de Pedidos</h2>
        <a href="{{ route('cajero.crear-pedido') }}" class="btn btn-brown">
            <i class="fas fa-plus-circle me-2"></i>Nuevo Pedido
        </a>
    </div>

    <!-- Filtros -->
    <div class="card card-custom mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select">
                        <option>Todos</option>
                        <option>Pendiente</option>
                        <option>Preparando</option>
                        <option>Listo</option>
                        <option>Entregado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipo</label>
                    <select class="form-select">
                        <option>Todos</option>
                        <option>Mostrador</option>
                        <option>Domicilio</option>
                        <option>Mesa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha</label>
                    <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-brown w-100">
                        <i class="fas fa-filter me-2"></i>Filtrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Pedidos -->
    <div class="card card-custom">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Pedidos del Día
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-brown text-white">
                        <tr>
                            <th># Pedido</th>
                            <th>Cliente</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Tipo</th>
                            <th>Hora</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">#10025</td>
                            <td>Juan Pérez</td>
                            <td>3 productos</td>
                            <td>$245.00</td>
                            <td><span class="badge bg-warning">Preparando</span></td>
                            <td><span class="badge bg-info">Domicilio</span></td>
                            <td>14:30</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-success" title="Marcar listo">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-outline-danger" title="Cancelar">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">#10024</td>
                            <td>María García</td>
                            <td>2 productos</td>
                            <td>$180.00</td>
                            <td><span class="badge bg-success">Entregado</span></td>
                            <td><span class="badge bg-secondary">Mostrador</span></td>
                            <td>13:45</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-info" title="Reimprimir">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">#10023</td>
                            <td>Mesa 4</td>
                            <td>4 productos</td>
                            <td>$320.00</td>
                            <td><span class="badge bg-primary">Pagado</span></td>
                            <td><span class="badge bg-warning">Mesa</span></td>
                            <td>12:15</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-primary" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-outline-info" title="Reimprimir">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

<style>
    .table-brown {
        background-color: var(--primary-brown) !important;
    }
</style>
