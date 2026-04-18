<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

/**
 * PermissionSeeder
 * Permisos granulares del sistema de ventas POS.
 */
class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Sistema
            'ver_dashboard', 'ver_reportes', 'ver_auditoria', 'ver_stock_bajo',
            // Ventas
            'crear_venta', 'ver_venta', 'anular_venta',
            // Compras
            'crear_compra', 'ver_compra', 'anular_compra',
            // Productos
            'crear_producto', 'editar_producto', 'ver_producto', 'toggle_producto',
            // Clientes
            'crear_cliente', 'editar_cliente', 'ver_cliente', 'toggle_cliente',
            // Proveedores
            'crear_proveedor', 'editar_proveedor', 'ver_proveedor', 'toggle_proveedor',
            // Categorías
            'crear_categoria', 'editar_categoria', 'ver_categoria', 'toggle_categoria',
            // Métodos de pago
            'crear_metodo_pago', 'editar_metodo_pago', 'ver_metodo_pago',
            // Usuarios
            'create_user', 'edit_user', 'delete_user', 'view_user',
            'create_role', 'edit_role', 'delete_role', 'view_role',
            'create_permission', 'edit_permission', 'delete_permission', 'view_permission',
        ];

        foreach ($permissions as $permission) {
            foreach (['web', 'api'] as $guard) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => $guard]);
            }
        }
    }
}
