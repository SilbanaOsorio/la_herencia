<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'persona_id',
        'direccion',
        'validado',
        'fecha_validacion',
        'validado_por',
    ];

    protected $casts = [
        'validado' => 'boolean',
        'fecha_validacion' => 'datetime',
    ];

    // Relación con Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // Relación con el empleado que validó
    public function validador()
    {
        return $this->belongsTo(Empleado::class, 'validado_por');
    }

    // Relación con Pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    // Accesor para estado de validación
    public function getEstadoValidacionAttribute()
    {
        return $this->validado ? 'Validado' : 'Pendiente';
    }

    // Scope para clientes validados
    public function scopeValidados($query)
    {
        return $query->where('validado', true);
    }

    // Scope para clientes pendientes
    public function scopePendientes($query)
    {
        return $query->where('validado', false);
    }
}
