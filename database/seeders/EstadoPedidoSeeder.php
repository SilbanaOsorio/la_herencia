<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EstadoPedido;

class EstadoPedidoSeeder extends Seeder
{
    public function run()
    {
        $estados = [
            ['nombre_estado' => 'Pendiente'],
            ['nombre_estado' => 'En preparación'],
            ['nombre_estado' => 'En camino'],
            ['nombre_estado' => 'Completado'],
            ['nombre_estado' => 'Cancelado'],
        ];

        foreach ($estados as $estado) {
            EstadoPedido::create($estado);
        }
    }
}
