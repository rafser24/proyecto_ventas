<?php

return [

    'defaults' => [
        'guard'     => env('AUTH_GUARD', 'api'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'usuarios'),
    ],

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'usuarios',
        ],
        'api' => [
            'driver'   => 'jwt',
            'provider' => 'usuarios',   // ← apunta al provider con el modelo Usuario
        ],
    ],

    /**
     * Provider actualizado:
     *   - model:    App\Models\Usuario  (tabla 'usuarios', PK 'id_usuario')
     *   - username: 'usuario'         
     */
    'providers' => [
        'usuarios' => [
            'driver' => 'eloquent',
            'model'  => env('AUTH_MODEL', App\Models\Usuario::class),
        ],
    ],

    'passwords' => [
        'usuarios' => [
            'provider' => 'usuarios',
            'table'    => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
