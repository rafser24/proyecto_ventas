<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id('id_venta');
            $table->timestamp('fecha')->useCurrent();
            $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente')->restrictOnDelete();
            $table->unsignedBigInteger('id_usuario');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->restrictOnDelete();
            $table->foreignId('id_metodo')->constrained('metodo_pago', 'id_metodo')->restrictOnDelete();
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('estado', ['pendiente', 'completada', 'anulada'])->default('completada');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ventas'); }
};
