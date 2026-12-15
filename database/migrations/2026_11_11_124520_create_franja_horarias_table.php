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
        Schema::create('franjas_horarias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_id')->constrained('grupos', 'id')->restrictOnDelete();
            $table->foreignId('aula_id')->constrained('aulas', 'id')->restrictOnDelete();
            $table->integer('dia_semana');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->timestamps();

            DB::statement('ALTER TABLE franjas_horarias ADD CONSTRAINT ck_dia_semana CHECK (dia_semama > 0) && (dia_semana < 8)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('franja_horarias');
    }
};
