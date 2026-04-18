<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/**
 
 * Roles del sistema POS: admin, vendedor, 
 * Los roles de Spatie se usan en paralelo al campo 'rol' de la tabla usuarios
 * para el control granular de permisos.
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles  = ['Super Admin', 'admin', 'vendedor', 'tecnico', 'bodeguero'];
        $guards = ['web', 'api'];

        foreach ($roles as $role) {
            foreach ($guards as $guard) {
                Role::firstOrCreate(['name' => $role, 'guard_name' => $guard]);
            }
        }

        // Permisos para admin
        $permisosAdmin = [
            'ver_dashboard', 'ver_reportes',
            'crear_venta', 'ver_venta', 'anular_venta',
            'crear_compra', 'ver_compra', 'anular_compra',
            'crear_producto', 'editar_producto', 'ver_producto', 'toggle_producto',
            'crear_cliente', 'editar_cliente', 'ver_cliente',
            'crear_proveedor', 'editar_proveedor', 'ver_proveedor',
            'crear_categoria', 'editar_categoria', 'ver_categoria',
            'crear_metodo_pago', 'editar_metodo_pago', 'ver_metodo_pago',
            'ver_auditoria', 'ver_stock_bajo',
            'create_user', 'edit_user', 'delete_user', 'view_user',
        ];

        $permisosVendedor = [
            'ver_dashboard', 'crear_venta', 'ver_venta',
            'ver_producto', 'ver_cliente', 'crear_cliente',
            'ver_metodo_pago', 'ver_stock_bajo',
        ];

        $permisosBodeguero = [
            'ver_dashboard', 'ver_stock_bajo',
            'crear_compra', 'ver_compra',
            'ver_producto', 'editar_producto', 'ver_proveedor',
        ];

        $permisosTecnico = [
            'ver_dashboard', 'ver_producto', 'ver_stock_bajo',
        ];

        foreach ($guards as $guard) {
            Role::where('name', 'admin')->where('guard_name', $guard)->first()?->syncPermissions($permisosAdmin);
            Role::where('name', 'Super Admin')->where('guard_name', $guard)->first()?->syncPermissions($permisosAdmin);
            Role::where('name', 'vendedor')->where('guard_name', $guard)->first()?->syncPermissions($permisosVendedor);
            Role::where('name', 'bodeguero')->where('guard_name', $guard)->first()?->syncPermissions($permisosBodeguero);
            Role::where('name', 'tecnico')->where('guard_name', $guard)->first()?->syncPermissions($permisosTecnico);
        }
    }
}
