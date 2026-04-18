<?php

namespace App\Models;

/**
 * @deprecated Este modelo ya no se usa en el sistema de ventas POS.
 *
 * Fue reemplazado por App\Models\Usuario que mapea a la tabla 'usuarios'
 * con autenticación por campo 'usuario' + 'contrasena'.
 *
 * Conservado para no romper referencias en código del sistema de eventos
 * que aún esté presente en el proyecto.
 *
 * @see App\Models\Usuario
 */
class User extends Usuario
{
    // Alias hacia el modelo refactorizado.
    // Si algún código antiguo referencia App\Models\User,
    // heredará el comportamiento correcto del nuevo modelo.
}
