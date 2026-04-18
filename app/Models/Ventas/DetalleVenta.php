<?php

namespace App\Models\Ventas;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catalogos\Producto;

/**
 * Model: DetalleVenta
 * Tabla: detalle_venta
 *
 * Línea de detalle de una venta. Registra el producto, cantidad y precio
 * unitario al momento de la venta.
 *
 * El campo 'subtotal' es una columna generada (GENERATED ALWAYS AS)
 * en PostgreSQL: cantidad * precio_unitario. Eloquent la lee como virtual.
 *
 * IMPORTANTE: No se debe modificar 'subtotal' directamente —
 * es calculado automáticamente por la base de datos.
 */
class DetalleVenta extends Model
{
    protected $table      = 'detalle_venta';
    protected $primaryKey = 'id_detalle';

    protected $fillable = [
        'id_venta',
        'id_producto',
        'cantidad',
        'precio_unitario',
        // 'subtotal' no se incluye: es columna generada por la BD
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'subtotal'        => 'decimal:2',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Venta a la que pertenece este detalle */
    public function venta()
    {
        return $this->belongsTo(Venta::class, 'id_venta', 'id_venta');
    }

    /** Producto vendido en esta línea */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    // ─── Accessor ─────────────────────────────────────────────────────

    /** Calcula el subtotal en PHP como respaldo (si la columna generada no está disponible) */
    public function getSubtotalCalculadoAttribute(): float
    {
        return $this->cantidad * $this->precio_unitario;
    }
}
