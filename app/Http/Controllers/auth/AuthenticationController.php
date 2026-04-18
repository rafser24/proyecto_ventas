<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthLoginRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * AuthenticationController — REFACTORIZADO
 *
 * Cambio principal: autenticación por 'usuario' + 'password'.
 * El campo 'email' dejó de ser el identificador de login.
 * JWT usa el modelo App\Models\Usuario con la tabla 'usuarios'.
 */
class AuthenticationController extends Controller
{
    use ApiResponse;

    /**
     * POST /api/auth/login
     * Body: { "usuario": "admin", "password": "Admin123$" }
     */
    public function login(AuthLoginRequest $request)
    {
        try {
            // JWT intenta match contra 'usuario' y 'contrasena' (el campo
            // getAuthPassword() del modelo Usuario retorna $this->contrasena)
            $credentials = [
                'usuario'   => $request->usuario,
                'password'  => $request->password,   // JWT usa 'password' internamente
            ];

            if (!$token = auth('api')->attempt($credentials)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Credenciales inválidas',
                ], 401);
            }

            /** @var \App\Models\Usuario $user */
            $user = auth('api')->user();

            $roles       = [];
            $permissions = [];
            try {
                $roles       = $user->roles()->pluck('name')->toArray();
                $permissions = $user->getAllPermissions()->pluck('name')->toArray();
            } catch (\Throwable) {}

            return $this->success('Inicio de sesión exitoso', 200, [
                'access_token' => $token,
                'token_type'   => 'bearer',
                'expires_in'   => auth('api')->factory()->getTTL() * 60,
                'user' => [
                    'id'      => $user->id_usuario,
                    'nombre'  => $user->nombre,
                    'usuario' => $user->usuario,
                    'rol'     => $user->rol,
                    'activo'  => $user->activo,
                ],
                'roles'       => $roles,
                'permissions' => $permissions,
            ]);

        } catch (\Throwable $th) {
            Log::error('Login error: ' . $th->getMessage(), ['exception' => $th]);
            return $this->error('Error al iniciar sesión: ' . $th->getMessage(), 500);
        }
    }

    /**
     * POST /api/auth/refresh
     */
    public function refresh()
    {
        try {
            if (!$token = auth('api')->refresh()) {
                return response()->json(['status' => false, 'message' => 'No se pudo refrescar el token'], 401);
            }

            $user = auth('api')->user();
            return $this->success('Token refrescado exitosamente', 200, [
                'access_token' => $token,
                'token_type'   => 'bearer',
                'expires_in'   => auth('api')->factory()->getTTL() * 60,
                'user'         => [
                    'id'      => $user->id_usuario,
                    'nombre'  => $user->nombre,
                    'usuario' => $user->usuario,
                    'rol'     => $user->rol,
                ],
                'roles'       => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name'),
            ]);
        } catch (\Throwable) {
            return $this->error('Error al refrescar el token', 401);
        }
    }

    /**
     * POST /api/auth/logout
     */
    public function logout()
    {
        try {
            auth('api')->logout();
            return $this->success('Sesión cerrada correctamente', 200);
        } catch (\Throwable) {
            return $this->error('Error al cerrar sesión', 500);
        }
    }

    /**
     * POST /api/auth/validate-token
     */
    public function validatedToken(Request $request)
    {
        try {
            $user = JWTAuth::setToken($request->token)->authenticate();
            if (!$user) {
                return $this->error('Token válido pero usuario no encontrado', 404);
            }
            return $this->success('Token válido', 200, ['user' => $user]);
        } catch (JWTException) {
            return $this->error('Token inválido o expirado', 401);
        } catch (\Throwable) {
            return $this->error('Error inesperado', 500);
        }
    }
}
