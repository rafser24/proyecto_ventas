<?php

namespace App\Models\Compras;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;
use App\Models\Catalogos\Proveedor;
use App\Models\Usuario;

/**
 * Model: Compra
 * Tabla: compras
 *
 * Cabecera de cada orden de compra a un proveedor.
 * Al registrar una compra, el stock de los productos se incrementa
 * y el precio_compra se actualiza (lógica en CompraController).
 *
 * Estados posibles: pendiente | completada | anulada
 * Al anular, el stock incrementado se revierte.
 */
class Compra extends Model
{
    use Auditable;

    protected $table      = 'compras';
    protected $primaryKey = 'id_compra';

    protected $fillable = [
        'fecha',
        'id_proveedor',
        'id_usuario',
        'total',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'total' => 'decimal:2',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Proveedor al que se realizó la compra */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    /** Usuario (bodeguero/admin) que registró la compra */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    /** Líneas de detalle con los productos y cantidades compradas */
    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'id_compra', 'id_compra');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    /** Filtra solo compras completadas */
    public function scopeCompletadas(Builder $query): Builder
    {
        return $query->where('estado', 'completada');
    }

    /** Filtra compras de un mes y año específico */
    public function scopeDelMes(Builder $query, int $mes, int $anio): Builder
    {
        return $query->whereMonth('fecha', $mes)->whereYear('fecha', $anio);
    }

    // ─── Accessor ─────────────────────────────────────────────────────

    public function getPuedeAnularseAttribute(): bool
    {
        return $this->estado !== 'anulada';
    }
}
