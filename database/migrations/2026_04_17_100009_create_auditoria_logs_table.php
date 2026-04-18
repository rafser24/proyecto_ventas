<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('auditoria_logs', function (Blueprint $table) {
            $table->id();
            $table->string('tabla', 60);
            $table->unsignedBigInteger('id_registro')->nullable();
            $table->enum('accion', ['CREATE', 'UPDATE', 'DELETE']);
            $table->jsonb('datos_antes')->nullable();
            $table->jsonb('datos_despues')->nullable();
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->nullOnDelete();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
            $table->index(['tabla', 'id_registro']);
        });
    }
    public function down(): void { Schema::dropIfExists('auditoria_logs'); }
};
