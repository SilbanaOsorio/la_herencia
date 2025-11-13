<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsignaPedido extends Model
{
    use HasFactory;

    protected $table = 'asigna_pedidos';

    protected $fillable = [
        'pedido_id',
        'repartidor_id',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function repartidor()
    {
        return $this->belongsTo(Repartidor::class, 'repartidor_id');
    }

    public function detallesPedido()
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id', 'pedido_id');
    }

    // 🔹 Calcular total del pedido asignado
    public function getTotalAttribute()
    {
        return $this->detallesPedido->sum(function ($detalle) {
            return $detalle->cantidad * $detalle->alimento->precio;
        });
    }
}
