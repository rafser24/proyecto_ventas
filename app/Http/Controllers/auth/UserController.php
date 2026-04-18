<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuarios\UsuarioCreateRequest;
use App\Http\Requests\RolesOrPermission\AsignarPermisosUsuarioRequest;
use App\Http\Requests\RolesOrPermission\AsignarRolUsuarioRequest;
use App\Http\Requests\RolesOrPermission\RevocarPermisoUsuarioRequest;
use App\Http\Requests\RolesOrPermission\RevocarRolUsuarioRequest;
use App\Models\Usuario;
use App\Traits\ApiResponse;
use App\Helpers\CacheHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * UserController — REFACTORIZADO
 *
 * Cambios:
 *  - Usa App\Models\Usuario en lugar de App\Models\User.
 *  - Campo de login: 'usuario' (alias único).
 *  - Campos: nombre, usuario, correo (nullable), contrasena, rol, activo.
 *  - PK: id_usuario (en lugar de id).
 *  - Usa UsuarioCreateRequest con las nuevas validaciones.
 */
class UserController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/users
     * Lista paginada con cache.
     */
    public function index(Request $request)
    {
        try {
            $page     = $request->get('page', 1);
            $cacheKey = "api_usuarios_page_{$page}";

            $usuarios = CacheHelper::remember($cacheKey, 600, function () {
                return Usuario::with(['roles'])->paginate(10);
            });

            $pagination = [
                'lastPage'    => $usuarios->lastPage(),
                'currentPage' => $usuarios->currentPage(),
                'perPage'     => $usuarios->perPage(),
                'total'       => $usuarios->total(),
            ];

            $data = $usuarios->map(fn($u) => [
                'id_usuario' => $u->id_usuario,
                'nombre'     => $u->nombre,
                'usuario'    => $u->usuario,
                'correo'     => $u->correo,
                'rol'        => $u->rol,
                'activo'     => $u->activo,
                'roles'      => $u->roles->pluck('name'),
            ]);

            return $this->success('Lista de usuarios', 200, $data, $pagination);
        } catch (\Exception $e) {
            return $this->error('Error al cargar los usuarios: ' . $e->getMessage());
        }
    }

    /**
     * POST /api/users
     * Crea un usuario con rol asignado.
     */
    public function createUser(UsuarioCreateRequest $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validated();

            $usuario = Usuario::create([
                'nombre'     => $validated['nombre'],
                'usuario'    => $validated['usuario'],
                'correo'     => $validated['correo'] ?? null,
                'contrasena' => Hash::make($validated['password']),
                'rol'        => $validated['rol'],
                'activo'     => true,
            ]);

            // Asignar rol en Spatie para control de permisos granulares
            $usuario->assignRole($validated['rol']);

            DB::commit();
            return $this->success('Usuario creado correctamente', 201, [
                'id_usuario' => $usuario->id_usuario,
                'nombre'     => $usuario->nombre,
                'usuario'    => $usuario->usuario,
                'rol'        => $usuario->rol,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Error al crear el usuario: ' . $e->getMessage());
        }
    }

    /**
     * POST /api/users/agregar-permisos/{userId}
     */
    public function AgregarPermisoUsuario(AsignarPermisosUsuarioRequest $request, $userId)
    {
        try {
            DB::beginTransaction();
            $validated = $request->validated();
            $usuario   = Usuario::findOrFail($userId);

            foreach ($validated['permisos'] as $permiso) {
                if (!$usuario->hasPermissionTo($permiso)) {
                    $usuario->givePermissionTo($permiso);
                }
            }

            DB::commit();
            return $this->success('Permisos asignados correctamente', 200, $usuario);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->error('Error al asignar permisos: ' . $th->getMessage());
        }
    }

    /**
     * POST /api/users/revocar-permisos/{userId}
     */
    public function RevocarPermisoUsuario(RevocarPermisoUsuarioRequest $request, $userId)
    {
        try {
            DB::beginTransaction();
            $validated = $request->validated();
            $usuario   = Usuario::findOrFail($userId);

            foreach ($validated['permisos'] as $permiso) {
                $usuario->revokePermissionTo($permiso);
            }

            DB::commit();
            return $this->success('Permisos revocados correctamente', 200, $usuario);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->error('Error al revocar permisos: ' . $th->getMessage());
        }
    }

    /**
     * POST /api/users/asignar-rol/{userId}
     */
    public function AsignarRolUsuario(AsignarRolUsuarioRequest $request, $userId)
    {
        try {
            DB::beginTransaction();
            $validated = $request->validated();
            $usuario   = Usuario::findOrFail($userId);
            $usuario->assignRole($validated['rol']);
            DB::commit();
            return $this->success('Rol asignado correctamente', 200, $usuario);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->error('Error al asignar rol: ' . $th->getMessage());
        }
    }

    /**
     * POST /api/users/revocar-rol/{userId}
     */
    public function RevocarRolUsuario(RevocarRolUsuarioRequest $request, $userId)
    {
        try {
            DB::beginTransaction();
            $validated = $request->validated();
            $usuario   = Usuario::findOrFail($userId);
            $usuario->removeRole($validated['rol']);
            DB::commit();
            return $this->success('Rol revocado correctamente', 200, $usuario);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->error('Error al revocar rol: ' . $th->getMessage());
        }
    }

    /**
     * PATCH /api/users/{userId}/toggle
     * Activa o desactiva un usuario.
     */
    public function toggleActivo($userId)
    {
        try {
            $usuario = Usuario::findOrFail($userId);
            $usuario->update(['activo' => !$usuario->activo]);
            $estado = $usuario->activo ? 'activado' : 'desactivado';
            return $this->success("Usuario {$estado} correctamente", 200, $usuario);
        } catch (\Throwable $th) {
            return $this->error('Error al cambiar estado del usuario: ' . $th->getMessage());
        }
    }
}
