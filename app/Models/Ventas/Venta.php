<?php

namespace App\Models\Ventas;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;
use App\Models\Catalogos\{Cliente, MetodoPago};
use App\Models\Usuario;

/**
 * Model: Venta
 * Tabla: ventas
 *
 * Cabecera de cada transacción de venta en el POS.
 * Una venta pertenece a un cliente, un usuario (cajero) y un método de pago.
 * Sus líneas de detalle se gestionan a través de DetalleVenta.
 *
 * Estados posibles: pendiente | completada | anulada
 * Al anular, el stock de cada producto se revierte (lógica en VentaController).
 */
class Venta extends Model
{
    use Auditable;

    protected $table      = 'ventas';
    protected $primaryKey = 'id_venta';

    protected $fillable = [
        'fecha',
        'id_cliente',
        'id_usuario',
        'id_metodo',
        'total',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'total' => 'decimal:2',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Cliente que realizó la compra */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    /** Usuario (cajero/vendedor) que registró la venta */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    /** Método de pago utilizado: efectivo, tarjeta, etc. */
    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'id_metodo', 'id_metodo');
    }

    /** Líneas de detalle con los productos y cantidades vendidos */
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta', 'id_venta');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    /** Filtra solo ventas completadas */
    public function scopeCompletadas(Builder $query): Builder
    {
        return $query->where('estado', 'completada');
    }

    /** Filtra ventas de un mes y año específico */
    public function scopeDelMes(Builder $query, int $mes, int $anio): Builder
    {
        return $query->whereMonth('fecha', $mes)->whereYear('fecha', $anio);
    }

    /** Filtra ventas del día de hoy */
    public function scopeDeHoy(Builder $query): Builder
    {
        return $query->whereDate('fecha', now()->toDateString());
    }

    // ─── Accessors ────────────────────────────────────────────────────

    /** Indica si la venta puede ser anulada */
    public function getPuedeAnularseAttribute(): bool
    {
        return $this->estado !== 'anulada';
    }
}
