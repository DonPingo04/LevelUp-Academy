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
        Schema::create('alumno_familiar', function (Blueprint $table) {
            $table->foreignId('alumno_id')->constrained('alumnos', 'id')->restrictOnDelete();
            $table->foreignId('familiar_id')->constrained('familiares', 'id')->restrictOnDelete();
            $table->enum('parentesco', ['PADRE', 'MADRE', 'TUTOR']);
            $table->boolean('autoriza_acceso')->nullable();
            $table->date('fecha_autorizacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('alumno_familiar');
    }
};
