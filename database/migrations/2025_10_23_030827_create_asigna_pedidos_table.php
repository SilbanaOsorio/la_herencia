<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asigna_pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos');
            $table->foreignId('repartidor_id')->constrained('repartidores');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asigna_pedidos');
    }
};
