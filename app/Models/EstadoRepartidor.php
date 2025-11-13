<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoRepartidor extends Model
{
    use HasFactory;

    protected $table = 'estado_repartidor';

    protected $fillable = [
        'nombre_estado',
    ];

    // Relación con repartidores
    public function repartidores()
    {
        return $this->hasMany(Repartidor::class);
    }

    // Método estático para obtener ID por nombre de estado
    public static function getIdPorEstado($estado)
    {
        $estadoRepartidor = self::where('nombre_estado', $estado)->first();
        return $estadoRepartidor ? $estadoRepartidor->id : null;
    }
}
