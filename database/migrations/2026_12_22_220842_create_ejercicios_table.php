<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ejercicios', function (Blueprint $table) {
            $table->id();
            $table->string(column:'titulo', length:150);
            $table->string(column:'imagen', length:255);
            $table->string(column:'lenguaje', length:150);
            $table->text(column:'descripcion');
            $table->text(column:'pseudocodigo');
            $table->text(column:'solucion');
            $table->string(column:'respuesta', length:150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ejercicios');
    }
};
