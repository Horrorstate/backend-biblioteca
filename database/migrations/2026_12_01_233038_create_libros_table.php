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
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('genero');
            $table->unsignedSmallInteger('paginas')->nullable();
            $table->text('portada')->nullable();
            $table->text('sinopsis')->nullable();
            $table->unsignedSmallInteger('anio')->nullable();
            $table->unsignedInteger('stock')->default(3);
            $table->foreignId('autor_id')->constrained('autores')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
