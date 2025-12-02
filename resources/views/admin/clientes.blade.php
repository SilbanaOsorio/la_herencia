@extends('layouts.admin')

@section('title', 'Gestión de Clientes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-brown">Gestión de Clientes</h2>
        <div class="d-flex align-items-center">
            <span class="badge bg-brown me-3">Total: {{ $clientes->count() }} clientes</span>
            <span class="badge bg-success me-2">Validados: {{ $clientes->where('validado', true)->count() }}</span>
            <span class="badge bg-warning">Pendientes: {{ $clientes->where('validado', false)->count() }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Lista de Clientes Registrados
            </h5>
        </div>
        <div class="card-body">
            @if($clientes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-brown text-white">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> No.</th>
                            <th><i class="fas fa-user"></i> Cliente</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> Teléfono</th>
                            <th><i class="fas fa-map-marker-alt"></i> Dirección</th>
                            <th><i class="fas fa-check-circle"></i> Estado</th>
                            <th><i class="fas fa-cog"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clientes as $cliente)
                        <tr>
                            <td class="fw-bold">#{{ $cliente->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-brown text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        {{ substr($cliente->persona->nombre, 0, 1) }}{{ substr($cliente->persona->apellido_paterno, 0, 1) }}
                                    </div>
                                    <div>
                                        <strong>{{ $cliente->persona->nombre }} {{ $cliente->persona->apellido_paterno }}</strong>
                                        @if($cliente->persona->apellido_materno)
                                        <br><small class="text-muted">{{ $cliente->persona->apellido_materno }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-envelope text-muted me-2"></i>
                                {{ $cliente->persona->correo }}
                            </td>
                            <td>
                                <i class="fas fa-phone text-muted me-2"></i>
                                {{ $cliente->persona->telefono }}
                            </td>
                            <td>
                                <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                <small>{{ Str::limit($cliente->direccion, 30) }}</small>
                            </td>
                            <td>
                                @if($cliente->validado)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Validado
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Pendiente
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if(!$cliente->validado)
                                        <form action="{{ route('admin.validar-cliente', $cliente->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm"
                                                    data-bs-toggle="tooltip" title="Validar cliente"
                                                    onclick="return confirm('¿Validar a {{ $cliente->persona->nombre }}?')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.invalidar-cliente', $cliente->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm"
                                                    data-bs-toggle="tooltip" title="Invalidar cliente"
                                                    onclick="return confirm('¿Invalidar a {{ $cliente->persona->nombre }}?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <button class="btn btn-info btn-sm" data-bs-toggle="tooltip" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h4>No hay clientes registrados</h4>
                    <p class="text-muted">Los clientes aparecerán aquí una vez que se registren en el sistema.</p>
                    <div class="mt-4">
                        <i class="fas fa-info-circle text-info me-2"></i>
                        <small class="text-muted">Los clientes nuevos requieren validación para acceder al sistema.</small>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Confirmación para todas las acciones
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('¿Estás seguro de realizar esta acción?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>

<style>
    .table-brown {
        background-color: var(--primary-brown) !important;
    }
    .avatar-circle {
        font-weight: bold;
        font-size: 14px;
    }
    .bg-brown {
        background-color: var(--primary-brown) !important;
    }
    .empty-state {
        max-width: 400px;
        margin: 0 auto;
    }
</style>
@endpush
