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
        Schema::create('categorias', function (Blueprint $table) {
            $table->id(); // clave primaria auto-incremental
            $table->string('nombre')->unique(); // nombre de la categoría, único
            $table->text('descripcion')->nullable(); // descripción de la categoría, opcional
            $table->timestamps(); //requerido

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
