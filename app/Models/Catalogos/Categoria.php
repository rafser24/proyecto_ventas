<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\Auditable;

/**
 * Model: Categoria
 * Tabla: categorias
 *
 * Catálogo de categorías de productos tecnológicos.
 * Ejemplos: Laptops, Procesadores, Memorias RAM, etc.
 * Usa soft-activo (campo 'activo') en lugar de soft delete.
 */
class Categoria extends Model
{
    use Auditable;

    protected $table      = 'categorias';
    protected $primaryKey = 'id_categoria';

    protected $fillable = [
        'nombre_categoria',
        'descripcion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────

    /** Productos que pertenecen a esta categoría */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'id_categoria', 'id_categoria');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    /** Filtra solo categorías activas */
    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}
