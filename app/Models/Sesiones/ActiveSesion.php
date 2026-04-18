<?php

namespace App\Models\Sesiones;

use MongoDB\Laravel\Eloquent\Model;

/**
 * Model: ActiveSesion
 * Colección: active_sessions (MongoDB)
 * Registra sesiones activas de usuarios con sus roles y permisos cacheados.
 * Refactorizado: campo 'user_id' renombrado a 'id_usuario' para consistencia
 * con la tabla 'usuarios' del sistema de ventas.
 *
 * Nota: Solo se usa si USE_MONGO=true en .env
 */
class ActiveSesion extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'active_sessions';

    protected $fillable = [
        'id_usuario',     // antes 'user_id' — actualizado para coincidir con PK de 'usuarios'
        'nombre_usuario', // alias de login
        'roles',
        'permissions',
        'last_activity',
    ];

    protected $casts = [
        'roles'         => 'array',
        'permissions'   => 'array',
        'last_activity' => 'datetime',
    ];
}
