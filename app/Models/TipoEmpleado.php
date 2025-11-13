<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoEmpleado extends Model
{
    use HasFactory;

    protected $table = 'tipo_empleado';

    protected $fillable = [
        'puesto',
    ];

    // Relación con empleados
    public function empleados()
    {
        return $this->hasMany(Empleado::class);
    }

    // Método estático para obtener ID por puesto
    public static function getIdPorPuesto($puesto)
    {
        $tipo = self::where('puesto', $puesto)->first();
        return $tipo ? $tipo->id : null;
    }
}
