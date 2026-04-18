<?php
namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * UserSeeder — REFACTORIZADO
 * Usa App\Models\Usuario con la tabla 'usuarios'.
 * Login: campo 'usuario' (alias), NO 'email'.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['nombre'=>'Super Administrador', 'usuario'=>'superadmin', 'correo'=>'superadmin@tienda.com', 'password'=>'Admin123$', 'rol'=>'admin',      'role'=>'Super Admin'],
            ['nombre'=>'Administrador',       'usuario'=>'admin',      'correo'=>'admin@tienda.com',      'password'=>'Admin123$', 'rol'=>'admin',      'role'=>'admin'],
            ['nombre'=>'Vendedor Demo',       'usuario'=>'vendedor1',  'correo'=>'vendedor@tienda.com',   'password'=>'Venta123$', 'rol'=>'vendedor',   'role'=>'vendedor'],
            ['nombre'=>'Bodeguero Demo',      'usuario'=>'bodeguero1', 'correo'=>'bodega@tienda.com',     'password'=>'Bode123$',  'rol'=>'bodeguero',  'role'=>'bodeguero'],
            ['nombre'=>'Técnico Demo',        'usuario'=>'tecnico1',   'correo'=>'tecnico@tienda.com',    'password'=>'Tec1123$',  'rol'=>'tecnico',    'role'=>'tecnico'],
        ];

        foreach ($usuarios as $u) {
            $usuario = Usuario::firstOrCreate(
                ['usuario' => $u['usuario']],
                [
                    'nombre'     => $u['nombre'],
                    'correo'     => $u['correo'],
                    'contrasena' => Hash::make($u['password']),
                    'rol'        => $u['rol'],
                    'activo'     => true,
                ]
            );
            // Asignar rol en Spatie (para permisos granulares)
            if (!$usuario->hasRole($u['role'])) {
                $usuario->assignRole($u['role']);
            }
        }
    }
}
