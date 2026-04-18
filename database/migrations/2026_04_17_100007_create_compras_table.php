<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('compras', function (Blueprint $table) {
            $table->id('id_compra');
            $table->timestamp('fecha')->useCurrent();
            $table->foreignId('id_proveedor')->constrained('proveedores', 'id_proveedor')->restrictOnDelete();
            $table->unsignedBigInteger('id_usuario');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->restrictOnDelete();
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('estado', ['pendiente', 'completada', 'anulada'])->default('completada');
            $table->text('observacion')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('compras'); }
};
