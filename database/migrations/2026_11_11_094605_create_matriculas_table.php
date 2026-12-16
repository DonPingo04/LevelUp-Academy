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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->restrictOnDelete();
            $table->foreignId('grupo_id')->constrained('grupos')->restrictOnDelete();
            $table->foreignId('pagador_id'); 
            $table->date('fecha_matricula');
            $table->enum('estado', ['CONFIRMADA', 'BAJA']);
            $table->unsignedBigInteger('odoo_invoice_id')->nullable();
            $table->boolean('estado_sincronizacion')->nullable();
            $table->timestamps();

            $table->unique(['alumno_id', 'grupo_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
