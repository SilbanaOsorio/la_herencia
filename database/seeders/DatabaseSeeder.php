<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriaAlimentoSeeder::class,
            EstadoPedidoSeeder::class,
            EstadoRepartidorSeeder::class,
            TipoEmpleadoSeeder::class,
            MetodoPagoSeeder::class,
            PersonaSeeder::class,
        ]);
    }
}
