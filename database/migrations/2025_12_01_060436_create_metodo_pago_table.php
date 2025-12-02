<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('metodo_pago', function (Blueprint $table) {
            $table->id('id_metodo_pago');
            $table->string('nombre', 50);
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Insertar datos iniciales
        DB::table('metodo_pago')->insert([
            ['nombre' => 'efectivo', 'descripcion' => 'Pago en efectivo', 'activo' => true],
            ['nombre' => 'tarjeta', 'descripcion' => 'Pago con tarjeta', 'activo' => true],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('metodo_pago');
    }
};
