<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TipoEmpleado;

class TipoEmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        // SOLO Cajero y Administrador
        $tiposPermitidos = ['Administrador', 'Cajero'];

        // Eliminar cualquier tipo que no esté en la lista permitida
        TipoEmpleado::whereNotIn('puesto', $tiposPermitidos)->delete();

        // Crear solo los permitidos si no existen
        foreach ($tiposPermitidos as $puesto) {
            TipoEmpleado::firstOrCreate([
                'puesto' => $puesto
            ]);
        }

        $this->command->info('Tipos de empleado creados: ' . implode(', ', $tiposPermitidos));
    }
}
