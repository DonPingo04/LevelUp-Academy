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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_id')->constrained('sesiones', 'id')->restrictOnDelete();
            $table->foreignId('matriculas')->constrained('matriculas', 'id')->restrictOnDelete();
            $table->enum('estado', ['PRESENTE', 'FALTA', 'JUSTIFICADA', 'RESTRASO']);
            $table->string('justificacion', 255);
            $table->timestamps();

            $table->unique(['sesion_id', 'matricula_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
