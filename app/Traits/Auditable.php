<?php

namespace App\Traits;

use App\Models\Logs\AuditoriaLog;

/**
 * Trait Auditable
 * Agrega auditoría automática de CREATE / UPDATE / DELETE
 * a cualquier modelo que lo use.
 */
trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(fn($m) => self::log('CREATE', $m, null, $m->getAttributes()));
        static::updated(fn($m) => self::log('UPDATE', $m, $m->getOriginal(), $m->getChanges()));
        static::deleted(fn($m) => self::log('DELETE', $m, $m->getAttributes(), null));
    }

    private static function log(string $accion, $model, $antes, $despues): void
    {
        try {
            $userId = null;
            try { $userId = auth('api')->id(); } catch (\Throwable) {}

            AuditoriaLog::create([
                'tabla'         => $model->getTable(),
                'id_registro'   => $model->getKey(),
                'accion'        => $accion,
                'datos_antes'   => $antes   ? json_encode($antes)   : null,
                'datos_despues' => $despues ? json_encode($despues) : null,
                'id_usuario'    => $userId,
                'ip'            => request()?->ip(),
                'user_agent'    => request()?->userAgent(),
            ]);
        } catch (\Throwable) {
            // No interrumpir la operación principal si la auditoría falla
        }
    }
}
