<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EstadoRepartidor;

class EstadoRepartidorSeeder extends Seeder
{
    public function run(): void
    {
        $estados = [
            ['nombre_estado' => 'Disponible'],
            ['nombre_estado' => 'Ocupado'],
            ['nombre_estado' => 'No disponible'],
        ];

        foreach ($estados as $estado) {
            EstadoRepartidor::create($estado);
        }
    }
}
