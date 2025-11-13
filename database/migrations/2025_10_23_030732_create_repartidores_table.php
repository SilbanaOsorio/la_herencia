<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repartidores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');
            $table->foreignId('estado_repartidor_id')->constrained('estado_repartidor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repartidores');
    }
};
