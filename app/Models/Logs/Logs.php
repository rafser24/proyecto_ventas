<?php

namespace App\Models\Logs;

use MongoDB\Laravel\Eloquent\Model as MongoModel;

/**
 * Model: Logs
 * Colección: logs (MongoDB)
 * Registra acciones del sistema en MongoDB cuando USE_MONGO=true.
 * Si MongoDB no está configurado, este modelo no debe instanciarse.
 *
 * Uso seguro:
 *   if (config('database.default') === 'mongodb' || env('USE_MONGO') === 'true') {
 *       Logs::create([...]);
 *   }
 */
class Logs extends MongoModel
{
    protected $connection = 'mongodb';
    protected $collection = 'logs';

    protected $fillable = [
        'action',
        'ip',
        'data',
        'id_usuario',
        'created_at',
    ];
}
