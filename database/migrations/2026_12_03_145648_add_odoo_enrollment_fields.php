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
        Schema::table('alumnos', function (Blueprint $table) {
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->unsignedBigInteger('odoo_partner_id')->nullable();
        });

        Schema::table('familiares', function (Blueprint $table) {
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->unsignedBigInteger('odoo_partner_id')->nullable();
        });

        Schema::table('cursos', function (Blueprint $table) {
            $table->string('nombre')->nullable();
        });

        Schema::table('grupos', function (Blueprint $table) {
            $table->foreignId('curso_id')->nullable()->constrained('cursos')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grupos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('curso_id');
        });

        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn('nombre');
        });

        Schema::table('familiares', function (Blueprint $table) {
            $table->dropConstrainedForeignId('usuario_id');
            $table->dropColumn('odoo_partner_id');
        });

        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('usuario_id');
            $table->dropColumn('odoo_partner_id');
        });
    }
};
