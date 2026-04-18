<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder 
 * Orden de ejecución respeta dependencias.
 * Se eliminaron seeders del sistema de eventos (no aplican al POS).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            SistemaVentasSeeder::class,
        ]);
    }
}
