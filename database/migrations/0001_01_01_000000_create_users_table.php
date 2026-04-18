<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN
 * Tabla: usuarios (renombrada desde 'users')
 * Cambio principal: login por 'usuario' (alias) en lugar de 'email'.
 * Se añaden: usuario, correo, rol, activo — según el script SQL del sistema de ventas.
 * Se eliminan: email_verified_at, remember_token (no aplican a un POS local).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Tabla principal de usuarios del POS ──────────────────────────────
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre', 100);
            $table->string('usuario', 50)->unique();          // campo de login
            $table->string('correo', 100)->nullable()->unique(); // solo contacto
            $table->string('contrasena', 255);                // campo de password (bcrypt)
            $table->string('rol', 30)->default('vendedor');   // admin|vendedor|tecnico|bodeguero
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // ── Tablas de infraestructura Laravel (se mantienen) ─────────────────
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('usuarios');
    }
};
