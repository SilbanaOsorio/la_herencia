<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'persona_id',
        'tipo_empleado_id',
    ];

    // Relación con Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    // Relación con TipoEmpleado
    public function tipoEmpleado()
    {
        return $this->belongsTo(TipoEmpleado::class, 'tipo_empleado_id');
    }

    // Relación con clientes validados
    public function clientesValidados()
    {
        return $this->hasMany(Cliente::class, 'validado_por');
    }

    // Scope para administradores
    public function scopeAdministradores($query)
    {
        return $query->whereHas('tipoEmpleado', function($q) {
            $q->where('puesto', 'Administrador');
        });
    }

    // Scope para cajeros
    public function scopeCajeros($query)
    {
        return $query->whereHas('tipoEmpleado', function($q) {
            $q->where('puesto', 'Cajero');
        });
    }

    // Accesor para el puesto
    public function getPuestoAttribute()
    {
        return $this->tipoEmpleado ? $this->tipoEmpleado->puesto : 'Sin puesto';
    }
}
