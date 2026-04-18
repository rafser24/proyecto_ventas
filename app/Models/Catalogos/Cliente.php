<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;
use App\Models\Ventas\Venta;

/**
 * Model: Cliente
 * Tabla: clientes
 *
 * Clientes de la tienda. El NIT/DUI se usa para comprobantes fiscales.
 * Un cliente puede tener múltiples ventas asociadas.
 * Usa soft-activo (campo 'activo') en lugar de soft delete.
 */
class Cliente extends Model
{
    use Auditable;

    protected $table      = 'clientes';
    protected $primaryKey = 'id_cliente';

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

    /** Historial de ventas realizadas por este cliente */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_cliente', 'id_cliente');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    // ─── Accessors ────────────────────────────────────────────────────

    /** Total gastado por el cliente en ventas completadas */
    public function getTotalGastadoAttribute(): float
    {
        return $this->ventas()
            ->where('estado', 'completada')
            ->sum('total');
    }
}
