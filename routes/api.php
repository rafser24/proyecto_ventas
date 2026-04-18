<?php

use App\Http\Controllers\Api\auditoria\AuditoriaController;
use App\Http\Controllers\Api\catalogos\CategoriaController;
use App\Http\Controllers\Api\catalogos\ClienteController;
use App\Http\Controllers\Api\catalogos\MetodoPagoController;
use App\Http\Controllers\Api\catalogos\ProductoController;
use App\Http\Controllers\Api\catalogos\ProveedorController;
use App\Http\Controllers\Api\compras\CompraController;
use App\Http\Controllers\Api\dashboard\DashboardController;
use App\Http\Controllers\Api\ventas\VentaController;
use App\Http\Controllers\auth\AuthenticationController;
use App\Http\Controllers\auth\RolPermissionController;
use App\Http\Controllers\auth\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Sistema de Ventas POS
|--------------------------------------------------------------------------
| Autenticación: JWT con campo 'usuario' + 'password' (NO email).
| Guard: api → driver jwt → provider usuarios → model App\Models\Usuario
*/

// ═══════════════════════════════════════════════════════════════════════════
//  AUTENTICACIÓN — rutas públicas
// ═══════════════════════════════════════════════════════════════════════════
Route::prefix('auth')->group(function () {
    // POST { "usuario": "admin", "password": "Admin123$" }
    Route::post('/login',          [AuthenticationController::class, 'login']);
    Route::post('/validate-token', [AuthenticationController::class, 'validatedToken']);

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout',  [AuthenticationController::class, 'logout']);
        Route::post('/refresh', [AuthenticationController::class, 'refresh']);
    });
});

// ═══════════════════════════════════════════════════════════════════════════
//  RUTAS PROTEGIDAS — requieren token JWT válido
// ═══════════════════════════════════════════════════════════════════════════
Route::middleware('auth:api')->group(function () {

    // ── Gestión de usuarios (solo Super Admin / admin) ───────────────────
    Route::prefix('users')->group(function () {
        Route::get('/',                           [UserController::class, 'index'])                ->middleware('rolePermission:Super Admin,admin');
        Route::post('/',                          [UserController::class, 'createUser'])           ->middleware('rolePermission:Super Admin,admin');
        Route::patch('/{userId}/toggle',          [UserController::class, 'toggleActivo'])         ->middleware('rolePermission:Super Admin,admin');
        Route::post('/agregar-permisos/{userId}', [UserController::class, 'AgregarPermisoUsuario'])->middleware('rolePermission:Super Admin');
        Route::post('/asignar-rol/{userId}',      [UserController::class, 'AsignarRolUsuario'])    ->middleware('rolePermission:Super Admin');
        Route::post('/revocar-rol/{userId}',      [UserController::class, 'RevocarRolUsuario'])    ->middleware('rolePermission:Super Admin');
        Route::post('/revocar-permisos/{userId}', [UserController::class, 'RevocarPermisoUsuario'])->middleware('rolePermission:Super Admin');
    });

    // ── Roles y permisos (solo Super Admin) ──────────────────────────────
    Route::prefix('rol-permisos')->middleware('rolePermission:Super Admin')->group(function () {
        Route::get('/lista-permisos',     [RolPermissionController::class, 'ListPermission']);
        Route::get('/lista-roles',        [RolPermissionController::class, 'ListRole']);
        Route::post('/create-permission', [RolPermissionController::class, 'createPermission']);
        Route::post('/create-rol',        [RolPermissionController::class, 'createRol']);
        Route::delete('/eliminar-rol/{id}',  [RolPermissionController::class, 'eliminarRol']);
        Route::delete('/eliminar-permiso',   [RolPermissionController::class, 'eliminarPermisos']);
    });

    // ── Dashboard y reportes ─────────────────────────────────────────────
    Route::prefix('dashboard')->middleware('rolePermission:Super Admin,admin,vendedor,bodeguero,tecnico')->group(function () {
        Route::get('/resumen',               [DashboardController::class, 'resumen']);
        Route::get('/ventas-por-periodo',    [DashboardController::class, 'ventasPorPeriodo']);
        Route::get('/productos-mas-vendidos',[DashboardController::class, 'productosMasVendidos']);
        Route::get('/top-clientes',          [DashboardController::class, 'topClientes']);
        Route::get('/stock-bajo',            [DashboardController::class, 'stockBajo']);
        Route::get('/reporte-ventas',        [DashboardController::class, 'reporteVentas'])  ->middleware('rolePermission:Super Admin,admin');
        Route::get('/reporte-compras',       [DashboardController::class, 'reporteCompras']) ->middleware('rolePermission:Super Admin,admin,bodeguero');
    });

    // ── Clientes ─────────────────────────────────────────────────────────
    Route::prefix('clientes')->group(function () {
        Route::get('/',              [ClienteController::class, 'index'])       ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::post('/',             [ClienteController::class, 'store'])       ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::get('/{id}',          [ClienteController::class, 'show'])        ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::put('/{id}',          [ClienteController::class, 'update'])      ->middleware('rolePermission:Super Admin,admin');
        Route::patch('/{id}/toggle', [ClienteController::class, 'toggleActivo'])->middleware('rolePermission:Super Admin,admin');
    });

    // ── Proveedores ───────────────────────────────────────────────────────
    Route::prefix('proveedores')->group(function () {
        Route::get('/',              [ProveedorController::class, 'index'])       ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::post('/',             [ProveedorController::class, 'store'])       ->middleware('rolePermission:Super Admin,admin');
        Route::get('/{id}',          [ProveedorController::class, 'show'])        ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::put('/{id}',          [ProveedorController::class, 'update'])      ->middleware('rolePermission:Super Admin,admin');
        Route::patch('/{id}/toggle', [ProveedorController::class, 'toggleActivo'])->middleware('rolePermission:Super Admin,admin');
    });

    // ── Categorías ────────────────────────────────────────────────────────
    Route::prefix('categorias')->group(function () {
        Route::get('/',              [CategoriaController::class, 'index'])       ->middleware('rolePermission:Super Admin,admin,vendedor,bodeguero');
        Route::post('/',             [CategoriaController::class, 'store'])       ->middleware('rolePermission:Super Admin,admin');
        Route::get('/{id}',          [CategoriaController::class, 'show'])        ->middleware('rolePermission:Super Admin,admin');
        Route::put('/{id}',          [CategoriaController::class, 'update'])      ->middleware('rolePermission:Super Admin,admin');
        Route::patch('/{id}/toggle', [CategoriaController::class, 'toggleActivo'])->middleware('rolePermission:Super Admin,admin');
    });

    // ── Métodos de pago ───────────────────────────────────────────────────
    Route::prefix('metodos-pago')->group(function () {
        Route::get('/',              [MetodoPagoController::class, 'index'])       ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::post('/',             [MetodoPagoController::class, 'store'])       ->middleware('rolePermission:Super Admin,admin');
        Route::put('/{id}',          [MetodoPagoController::class, 'update'])      ->middleware('rolePermission:Super Admin,admin');
        Route::patch('/{id}/toggle', [MetodoPagoController::class, 'toggleActivo'])->middleware('rolePermission:Super Admin,admin');
    });

    // ── Productos ─────────────────────────────────────────────────────────
    Route::prefix('productos')->group(function () {
        Route::get('/stock-bajo',    [ProductoController::class, 'stockBajo'])   ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::get('/',              [ProductoController::class, 'index'])       ->middleware('rolePermission:Super Admin,admin,vendedor,bodeguero,tecnico');
        Route::post('/',             [ProductoController::class, 'store'])       ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::get('/{id}',          [ProductoController::class, 'show'])        ->middleware('rolePermission:Super Admin,admin,vendedor,bodeguero,tecnico');
        Route::put('/{id}',          [ProductoController::class, 'update'])      ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::patch('/{id}/toggle', [ProductoController::class, 'toggleActivo'])->middleware('rolePermission:Super Admin,admin');
    });

    // ── Ventas ────────────────────────────────────────────────────────────
    Route::prefix('ventas')->group(function () {
        Route::get('/',              [VentaController::class, 'index'])  ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::post('/',             [VentaController::class, 'store'])  ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::get('/{id}',          [VentaController::class, 'show'])   ->middleware('rolePermission:Super Admin,admin,vendedor');
        Route::patch('/{id}/anular', [VentaController::class, 'anular']) ->middleware('rolePermission:Super Admin,admin');
    });

    // ── Compras ───────────────────────────────────────────────────────────
    Route::prefix('compras')->group(function () {
        Route::get('/',              [CompraController::class, 'index'])  ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::post('/',             [CompraController::class, 'store'])  ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::get('/{id}',          [CompraController::class, 'show'])   ->middleware('rolePermission:Super Admin,admin,bodeguero');
        Route::patch('/{id}/anular', [CompraController::class, 'anular']) ->middleware('rolePermission:Super Admin,admin');
    });

    // ── Auditoría (solo admin) ────────────────────────────────────────────
    Route::prefix('auditoria')->middleware('rolePermission:Super Admin,admin')->group(function () {
        Route::get('/',     [AuditoriaController::class, 'index']);
        Route::get('/{id}', [AuditoriaController::class, 'show']);
    });
});
