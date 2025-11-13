<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repartidor extends Model
{
    use HasFactory;

    protected $table = 'repartidores';

    protected $fillable = [
        'persona_id',
        'estado_repartidor_id',
    ];

    // Relación con Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // Relación con EstadoRepartidor
    public function estadoRepartidor()
    {
        return $this->belongsTo(EstadoRepartidor::class, 'estado_repartidor_id');
    }

    // Relación con pedidos asignados
    public function pedidosAsignados()
    {
        return $this->hasMany(AsignaPedido::class);
    }

    // Accesor para el estado actual
    public function getEstadoActualAttribute()
    {
        return $this->estadoRepartidor ? $this->estadoRepartidor->nombre_estado : 'Sin estado';
    }

    // Scope para repartidores disponibles
    public function scopeDisponibles($query)
    {
        return $query->whereHas('estadoRepartidor', function($q) {
            $q->where('nombre_estado', 'Disponible');
        });
    }
}
