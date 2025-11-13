<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaAlimentoSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['categoria' => 'Bebidas', 'created_at' => now(), 'updated_at' => now()],
            ['categoria' => 'Desayunos', 'created_at' => now(), 'updated_at' => now()],
            ['categoria' => 'Almuerzos', 'created_at' => now(), 'updated_at' => now()],
            ['categoria' => 'Cenas', 'created_at' => now(), 'updated_at' => now()],
            ['categoria' => 'Postres', 'created_at' => now(), 'updated_at' => now()],
            ['categoria' => 'Aperitivos', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categorias_alimentos')->insert($categorias);
    }
}
