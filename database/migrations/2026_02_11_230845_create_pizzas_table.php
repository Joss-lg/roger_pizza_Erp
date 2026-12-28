<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Pizzas', function (Blueprint $table) {
            $table->integer('id_pizza')->autoIncrement();
            $table->integer('id_esp');
            $table->integer('id_tamano_pizza');
            $table->integer('id_cat');
            $table->foreign('id_esp')->references('id_esp')->on('Especialidades');
            $table->foreign('id_tamano_pizza')->references('id_tamano_pizza')->on('TamanosPizza');
            $table->foreign('id_cat')->references('id_cat')->on('CategoriasProd');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Pizzas');
    }
};