<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    use HasFactory;

    protected $table = 'detalle_pedidos';

    protected $fillable = [
        'asigna_pedido_id',
        'alimento_id',
        'cantidad',
    ];

    public function alimento()
    {
        return $this->belongsTo(Alimento::class, 'alimento_id');
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'asigna_pedido_id');
    }
}
