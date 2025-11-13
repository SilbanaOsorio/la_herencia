<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersonaSeeder extends Seeder
{
    public function run(): void
    {
        // No crear ningún dato - dejar vacío para que crees desde tu página
        $this->command->info('PersonaSeeder: No se crearon datos. Debes crear usuarios desde la página de registro.');
    }
}
