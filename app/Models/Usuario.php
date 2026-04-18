<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\Ventas\Venta;
use App\Models\Compras\Compra;
use App\Models\Logs\AuditoriaLog;

/**
 * Model: Usuario
 * Tabla: usuarios
 *
 * Modelo central de autenticación del sistema POS.
 * Reemplaza a App\Models\User del sistema de eventos heredado.
 *
 * AUTENTICACIÓN: campo 'usuario' (alias único) + 'contrasena' (hash bcrypt).
 *   NO usa 'email' para login. El correo es solo dato de contacto.
 *
 * ROLES (Spatie): admin | vendedor | tecnico | bodeguero | Super Admin
 *   Se usa en paralelo al campo 'rol' para control granular de permisos.
 */
class Usuario extends Authenticatable implements JWTSubject
{
    use Notifiable, HasRoles;

    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombre',
        'usuario',      // campo de login — único, sin espacios
        'correo',       // solo contacto, NO se usa para autenticar
        'contrasena',   // hash bcrypt
        'rol',          // admin | vendedor | tecnico | bodeguero
        'activo',
    ];

    protected $hidden = [
        'contrasena',
    ];

    protected function casts(): array
    {
        return [
            'activo'     => 'boolean',
            'contrasena' => 'hashed',
        ];
    }

    /**
     * Sobrescribe el campo de password para JWT.
     * JWT llama a getAuthPassword() para obtener el hash a comparar.
     * Sin esto, intentaría leer $this->password que no existe.
     */
    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    // ─── JWT ────────────────────────────────────────────────────────────────

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        $claims = [
            'id'      => $this->id_usuario,
            'nombre'  => $this->nombre,
            'usuario' => $this->usuario,
            'rol'     => $this->rol,
        ];
        try {
            $claims['roles']       = $this->roles()->pluck('name')->toArray();
            $claims['permissions'] = $this->getAllPermissions()->pluck('name')->toArray();
        } catch (\Throwable) {
            $claims['roles']       = [];
            $claims['permissions'] = [];
        }
        return $claims;
    }

    // ═══════════════════════════════════════════════════════════════════
    // RELACIONES — Sistema de Ventas POS
    // ═══════════════════════════════════════════════════════════════════

    /** Ventas registradas por este usuario */
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'id_usuario', 'id_usuario');
    }

    /** Compras registradas por este usuario */
    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_usuario', 'id_usuario');
    }

    /** Registros de auditoría generados por este usuario */
    public function auditorias()
    {
        return $this->hasMany(AuditoriaLog::class, 'id_usuario', 'id_usuario');
    }

    // ═══════════════════════════════════════════════════════════════════
    // RELACIONES — Sistema de Eventos (heredado)
    // ═══════════════════════════════════════════════════════════════════

    /** Perfil personal del usuario */
    public function persona()
    {
        return $this->hasOne(MntPersona::class, 'id_usuario', 'id_usuario');
    }

    /** Eventos que este usuario organizó */
    public function eventosOrganizados()
    {
        return $this->hasMany(MntEvento::class, 'id_usuario', 'id_usuario');
    }

    /** Eventos a los que este usuario asiste */
    public function asistencias()
    {
        return $this->hasMany(MntAsisteEvento::class, 'id_usuario', 'id_usuario');
    }

    /** Archivos de eventos que este usuario subió */
    public function archivosSubidos()
    {
        return $this->hasMany(MntEventoArchivo::class, 'id_usuario_creacion', 'id_usuario');
    }

    // ─── Relaciones de auditoría en modelos heredados ────────────────

    /** Categorías de eventos que este usuario creó */
    public function categoriasCreadas()
    {
        return $this->hasMany(CtlCategoria::class, 'id_usuario_creacion', 'id_usuario');
    }

    /** Categorías de eventos que este usuario actualizó */
    public function categoriasActualizadas()
    {
        return $this->hasMany(CtlCategoria::class, 'id_usuario_actualizacion', 'id_usuario');
    }

    /** Géneros que este usuario creó */
    public function generosCreados()
    {
        return $this->hasMany(CtlGenero::class, 'id_usuario_creacion', 'id_usuario');
    }

    /** Personas que este usuario creó */
    public function personasCreadas()
    {
        return $this->hasMany(MntPersona::class, 'id_usuario_creacion', 'id_usuario');
    }

    /** Direcciones que este usuario creó */
    public function direccionesCreadas()
    {
        return $this->hasMany(MntDireccion::class, 'id_usuario_creacion', 'id_usuario');
    }

    /** Contactos que este usuario creó */
    public function contactosCreados()
    {
        return $this->hasMany(MntContacto::class, 'id_usuario_creacion', 'id_usuario');
    }
}
