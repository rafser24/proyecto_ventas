<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detalle_venta', function (Blueprint $table) {
            $table->id('id_detalle');
            $table->foreignId('id_venta')->constrained('ventas', 'id_venta')->cascadeOnDelete();
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->restrictOnDelete();
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            // subtotal es columna generada en PostgreSQL; Eloquent la lee como virtual
            $table->decimal('subtotal', 12, 2)->virtualAs('cantidad * precio_unitario');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('detalle_venta'); }
};
