<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catalogos\Producto;

/**
 * Model: DetalleCompra
 * Tabla: detalle_compra
 *
 * Línea de detalle de una orden de compra.
 * Registra el producto, cantidad adquirida y precio de compra.
 *
 * El campo 'subtotal' es columna generada en PostgreSQL: cantidad * precio.
 * No se incluye en $fillable porque la BD lo calcula automáticamente.
 */
class DetalleCompra extends Model
{
    protected $table      = 'detalle_compra';
    protected $primaryKey = 'id_detalle_compra';

    protected $fillable = [
        'id_compra',
        'id_producto',
        'cantidad',
        'precio',
        // 'subtotal' no se incluye: columna generada
    ];

    protected $casts = [
        'precio'   => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Compra a la que pertenece este detalle */
    public function compra()
    {
        return $this->belongsTo(Compra::class, 'id_compra', 'id_compra');
    }

    /** Producto comprado en esta línea */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    // ─── Accessor ─────────────────────────────────────────────────────

    public function getSubtotalCalculadoAttribute(): float
    {
        return $this->cantidad * $this->precio;
    }
}
