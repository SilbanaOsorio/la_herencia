<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id', // ¡Esta es la columna correcta!
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'disponible'
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaAlimento::class, 'categoria_id');
    }
}
