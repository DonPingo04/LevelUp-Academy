<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();   
            $table->string('telefono', 30)->nullable();
            $table->string('password');                       // hash, nunca en claro
            $table->enum('rol', ['SECRETARIA', 'PROFESOR', 'FAMILIAR', 'ESTUDIANTE']);
            $table->enum('tipo_documento', ['DNI', 'NIE', 'PASAPORTE'])->nullable();
            $table->string('documento_identidad', 30)->nullable()->unique();
            $table->boolean('activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // Solo el alumno puede no tener email
        DB::statement("ALTER TABLE usuarios ADD CONSTRAINT ck_usuarios_email
                       CHECK (rol = 'alumno' OR email IS NOT NULL)");

        // Si hay número de documento, tiene que haber tipo
        DB::statement("ALTER TABLE usuarios ADD CONSTRAINT ck_usuarios_documento
                       CHECK (documento_identidad IS NULL OR tipo_documento IS NOT NULL)");

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('usuarios');
    }
};