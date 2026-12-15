<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')->constrained('evaluaciones', 'id')->onDelete('cascade');
            $table->foreignId('matricula_id')->constrained('matriculas', 'id')->onDelete('cascade');
            $table->integer('nota');
            $table->string('comentario', 255);
            $table->timestamps();

            $table->unique('evaluacion_id', 'matricula_id');

            DB::statement('ALTER TABLE calificaciones ADD CONSTRAINT ck_nota CHECK (nota >= 0) && (nota <= 10)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calificacions');
    }
};
