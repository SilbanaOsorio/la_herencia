<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alimento extends Model
{
    use HasFactory;

    protected $table = 'alimentos';

    protected $fillable = [
        'nombre',
        'precio',
        'descripcion',
        'categoria_id',
        'disponible', // Agregar este campo
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaAlimento::class, 'categoria_id');
    }

    public function detallePedidos()
    {
        return $this->hasMany(DetallePedido::class, 'alimento_id');
    }

    // Scope para alimentos disponibles
    public function scopeDisponible($query)
    {
        return $query->where('disponible', true);
    }
}
