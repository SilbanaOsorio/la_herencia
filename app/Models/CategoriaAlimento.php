<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriaAlimento extends Model
{
    use HasFactory;

    protected $table = 'categorias_alimentos'; // Nombre correcto de la tabla

    protected $fillable = [
        'categoria'
    ];

    public function alimentos()
    {
        return $this->hasMany(Alimento::class);
    }
}
