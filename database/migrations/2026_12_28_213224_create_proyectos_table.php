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
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->string(column: 'titulo', length:150);
            $table->date(column: 'fecha')->nullable();
            $table->string(column: 'lenguaje', length:150)->nullable();
            $table->string(column: 'repositorio', length:255)->nullable();
            $table->text(column: 'descripcion');
            $table->string(column: 'imagen', length: 255);
            $table->string(column: 'gallery', length: 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
