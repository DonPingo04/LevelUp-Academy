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
    Schema::create('grupos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
        $table->foreignId('periodo_id')->constrained('periodos')->restrictOnDelete();
        $table->foreignId('profesor_id')->constrained('profesores')->restrictOnDelete();
        $table->enum('nivel', ['ESO', 'BACHILLERATO', 'FP_MEDIO', 'FP_SUPERIOR']);
        $table->string('nombre', 50);
        $table->unsignedSmallInteger('capacidad')->default(10);
        $table->boolean('activo')->default(true);
        $table->timestamps();

        $table->unique(['curso_id', 'periodo_id', 'nombre']);
    });

    // Laravel no tiene método propio para CHECK: se añade con SQL
    DB::statement('ALTER TABLE grupos ADD CONSTRAINT ck_grupos_capacidad CHECK (capacidad > 0)');
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupos');
    }
};
