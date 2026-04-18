<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;
use App\Models\Compras\Compra;

/**
 * Model: Proveedor
 * Tabla: proveedores
 *
 * Proveedores que abastecen los productos tecnológicos.
 * Un proveedor puede tener múltiples productos y compras asociadas.
 * El NIT se usa para control fiscal de facturas de compra.
 */
class Proveedor extends Model
{
    use Auditable;

    protected $table      = 'proveedores';
    protected $primaryKey = 'id_proveedor';

    protected $fillable = [
        'nombre',
        'telefono',
        'direccion',
        'correo',
        'nit',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Productos que suministra este proveedor */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_proveedor', 'id_proveedor');
    }

    /** Órdenes de compra realizadas a este proveedor */
    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_proveedor', 'id_proveedor');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}
