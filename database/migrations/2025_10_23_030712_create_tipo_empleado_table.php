<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tipos_empleado', function (Blueprint $table) {
            $table->id();
            $table->string('puesto');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // Insertar datos básicos
        DB::table('tipos_empleado')->insert([
            ['puesto' => 'Administrador', 'descripcion' => 'Administrador del sistema'],
            ['puesto' => 'Cajero', 'descripcion' => 'Cajero de la tienda'],
            ['created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('tipos_empleado');
    }
};
