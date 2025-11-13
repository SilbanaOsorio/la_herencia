<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Persona extends Authenticatable
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'telefono',
        'correo',
        'contrasena',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    protected $appends = [
        'nombre_completo',
        'tipo_usuario',
    ];

    // Relación con Cliente
    public function cliente()
    {
        return $this->hasOne(Cliente::class);
    }

    // Relación con Repartidor
    public function repartidor()
    {
        return $this->hasOne(Repartidor::class);
    }

    // Relación con Empleado
    public function empleado()
    {
        return $this->hasOne(Empleado::class);
    }

    // Método para obtener la contraseña para autenticación
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    // Accesor para el nombre completo
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}";
    }

    // Accesor para el tipo de usuario
    public function getTipoUsuarioAttribute()
    {
        if ($this->empleado) {
            return 'empleado';
        } elseif ($this->cliente) {
            return 'cliente';
        } elseif ($this->repartidor) {
            return 'repartidor';
        }

        return 'sin_tipo';
    }

    // Método para verificar si es administrador
    public function esAdministrador()
    {
        return $this->empleado &&
               $this->empleado->tipoEmpleado &&
               $this->empleado->tipoEmpleado->puesto === 'Administrador';
    }

    // Método para verificar si es cajero
    public function esCajero()
    {
        return $this->empleado &&
               $this->empleado->tipoEmpleado &&
               $this->empleado->tipoEmpleado->puesto === 'Cajero';
    }

    // Método para verificar si es cliente validado
    public function esClienteValidado()
    {
        return $this->cliente && $this->cliente->validado;
    }
}
