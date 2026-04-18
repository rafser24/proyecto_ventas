<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;
use App\Models\Ventas\Venta;

/**
 * Model: MetodoPago
 * Tabla: metodo_pago
 *
 * Catálogo de métodos de pago aceptados en el POS.
 * Ejemplos: Efectivo, Tarjeta de crédito, Tarjeta de débito, Transferencia.
 */
class MetodoPago extends Model
{
    use Auditable;

    protected $table      = 'metodo_pago';
    protected $primaryKey = 'id_metodo';

    protected $fillable = [
        'nombre_metodo',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Ventas realizadas con este método de pago */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_metodo', 'id_metodo');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}
