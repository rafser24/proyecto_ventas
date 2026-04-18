<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;
use App\Models\Ventas\DetalleVenta;
use App\Models\Compras\DetalleCompra;

/**
 * Model: Producto
 * Tabla: productos
 *
 * Inventario de la tienda de tecnología.
 * Cada producto pertenece a una categoría y a un proveedor principal.
 *
 * Control de stock:
 *   - 'stock'         → cantidad disponible actual (no puede ser negativo)
 *   - 'stock_minimo'  → umbral de alerta de reabastecimiento
 *   - Al vender       → stock se decrementa (VentaController)
 *   - Al comprar      → stock se incrementa (CompraController)
 *   - Al anular venta → stock se revierte
 *
 * Precios:
 *   - 'precio_compra' → costo actualizado al registrar cada compra
 *   - 'precio_venta'  → precio de venta al público
 */
class Producto extends Model
{
    use Auditable;

    protected $table      = 'productos';
    protected $primaryKey = 'id_producto';

    protected $fillable = [
        'nombre_producto',
        'descripcion',
        'marca',
        'modelo',
        'numero_serie',
        'stock',
        'stock_minimo',
        'precio_compra',
        'precio_venta',
        'id_categoria',
        'id_proveedor',
        'activo',
    ];

    protected $casts = [
        'activo'        => 'boolean',
        'precio_compra' => 'decimal:2',
        'precio_venta'  => 'decimal:2',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Categoría a la que pertenece el producto */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    /** Proveedor principal del producto */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    /** Líneas de ventas en las que ha aparecido este producto */
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto', 'id_producto');
    }

    /** Líneas de compras en las que ha aparecido este producto */
    public function detallesCompra()
    {
        return $this->hasMany(DetalleCompra::class, 'id_producto', 'id_producto');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    /** Solo productos activos */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    /** Solo productos con stock bajo o agotado */
    public function scopeStockBajo(Builder $query): Builder
    {
        return $query->whereRaw('stock <= stock_minimo');
    }

    /** Solo productos de una categoría específica */
    public function scopeDeCategoria(Builder $query, int $idCategoria): Builder
    {
        return $query->where('id_categoria', $idCategoria);
    }

    /** Solo productos de un proveedor específico */
    public function scopeDeProveedor(Builder $query, int $idProveedor): Builder
    {
        return $query->where('id_proveedor', $idProveedor);
    }

    // ─── Accessors ────────────────────────────────────────────────────

    /** Indica si el producto tiene stock por debajo del mínimo */
    public function getTieneStockBajoAttribute(): bool
    {
        return $this->stock <= $this->stock_minimo;
    }

    /** Indica si el producto está agotado */
    public function getAgotadoAttribute(): bool
    {
        return $this->stock === 0;
    }

    /** Margen de ganancia en porcentaje */
    public function getMargenPorcentajeAttribute(): float
    {
        if ($this->precio_compra <= 0) return 0;
        return round((($this->precio_venta - $this->precio_compra) / $this->precio_compra) * 100, 2);
    }

    /** Ganancia bruta por unidad */
    public function getGananciaUnitariaAttribute(): float
    {
        return round($this->precio_venta - $this->precio_compra, 2);
    }
}
