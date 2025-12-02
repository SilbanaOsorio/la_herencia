@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Detalles del Pedido #{{ $pedido->id }}</h2>

    <p><strong>Fecha:</strong> {{ $pedido->created_at }}</p>
    <p><strong>Total:</strong> ${{ number_format($pedido->total, 2) }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($pedido->estado) }}</p>

    <h4 class="mt-4">Platillos</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Platillo</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Importe</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedido->detalles as $detalle)
            <tr>
                <td>{{ $detalle->alimento->nombre }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td>${{ number_format($detalle->precio, 2) }}</td>
                <td>${{ number_format($detalle->precio * $detalle->cantidad, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ url('/cliente/dashboard') }}" class="btn btn-primary mt-3">Volver al menú</a>
</div>
@endsection
