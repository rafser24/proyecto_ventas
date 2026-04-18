<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleOrPermissionMiddleware — compatible con App\Models\Usuario
 * No requiere cambio de lógica: Spatie usa el contrato Authenticatable
 * independientemente del modelo concreto.
 */
class RoleOrPermissionMiddleware
{
    public function handle(Request $request, Closure $next, ...$rolesPermissions): Response
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado. Token requerido.'], 401);
        }

        // Verificar que el usuario esté activo
        if (isset($user->activo) && !$user->activo) {
            return response()->json(['message' => 'Usuario inactivo. Contacte al administrador.'], 403);
        }

        $rolesPermissions = collect($rolesPermissions)
            ->flatMap(fn($item) => explode(',', $item))
            ->map(fn($item) => trim($item))
            ->filter()
            ->all();

        $hasAccess = false;
        foreach ($rolesPermissions as $roleOrPermission) {
            if ($user->hasRole($roleOrPermission) || $user->can($roleOrPermission)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            return response()->json([
                'message' => 'No tienes permisos para acceder a esta ruta.',
            ], 403);
        }

        return $next($request);
    }
}
