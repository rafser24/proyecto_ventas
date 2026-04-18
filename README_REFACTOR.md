# Sistema de Ventas POS — Guía de Refactorización

## Resumen del proceso
Este proyecto fue migrado desde un sistema de gestión de eventos hacia un
**Sistema de Punto de Venta (POS) para tienda de tecnología**, manteniendo
la arquitectura base de Laravel 12 + JWT + Spatie Permission.

---

## ⚠️ Cambio crítico: Autenticación

### Antes (sistema de eventos)
```json
POST /api/auth/login
{ "email": "admin@example.com", "password": "Admin123$" }
```

### Ahora (sistema POS)
```json
POST /api/auth/login
{ "usuario": "admin", "password": "Admin123$" }
```

El campo `email` **ya no es el identificador de login**.
El correo existe en la tabla `usuarios` solo como dato de contacto.

---

## ⚡ Instalación desde cero

```bash
# 1. Instalar dependencias
composer install

# 2. Copiar entorno
cp .env.example .env

# 3. Configurar .env
#    DB_DATABASE=sistema_ventas
#    DB_USERNAME=postgres
#    DB_PASSWORD=tu_password

# 4. Generar claves
php artisan key:generate
php artisan jwt:secret

# 5. Ejecutar migraciones + seeders
php artisan migrate --seed

# 6. Arrancar servidor
php artisan serve
```

---

## 👥 Usuarios semilla

| Usuario | Password | Rol |
|---------|----------|-----|
| superadmin | Admin123$ | Super Admin |
| admin | Admin123$ | admin |
| vendedor1 | Venta123$ | vendedor |
| bodeguero1 | Bode123$ | bodeguero |
| tecnico1 | Tec1123$ | tecnico |

---

## 🗂️ Archivos modificados

### Eliminados / Reemplazados
| Archivo original | Reemplazado por |
|---|---|
| `app/Models/User.php` | `app/Models/Usuario.php` |
| `database/factories/UserFactory.php` | Actualizado para `Usuario` |

### Migración de users reescrita
`database/migrations/0001_01_01_000000_create_users_table.php`
→ Ahora crea tabla `usuarios` con campos del SQL del sistema de ventas.

### Modificados (refactorizados)
- `app/Http/Controllers/auth/AuthenticationController.php` — login con `usuario`
- `app/Http/Controllers/auth/UserController.php` — usa modelo `Usuario`
- `app/Http/Requests/AuthLoginRequest.php` — valida `usuario` no `email`
- `app/Http/Middleware/RoleOrPermissionMiddleware.php` — verifica campo `activo`
- `config/auth.php` — provider apunta a `Usuario` en tabla `usuarios`
- `app/Providers/AppServiceProvider.php` — morphMap para Spatie
- `routes/api.php` — rutas completas del sistema POS
- `database/seeders/UserSeeder.php` — usa `Usuario` con campos correctos
- `database/seeders/RoleSeeder.php` — roles del POS
- `database/seeders/PermissionSeeder.php` — permisos del POS
- `database/seeders/DatabaseSeeder.php` — orden de seeders actualizado
- `tests/Feature/Auth/AuthenticationControllerTest.php` — pruebas con `usuario`

### Nuevos archivos
**Migraciones:**
- `*_100000_create_clientes_table.php`
- `*_100001_create_proveedores_table.php`
- `*_100002_create_metodo_pago_table.php`
- `*_100003_create_categorias_table.php`
- `*_100004_create_productos_table.php`
- `*_100005_create_ventas_table.php`
- `*_100006_create_detalle_venta_table.php`
- `*_100007_create_compras_table.php`
- `*_100008_create_detalle_compra_table.php`
- `*_100009_create_auditoria_logs_table.php`

**Modelos:**
- `app/Models/Usuario.php`
- `app/Models/Catalogos/Categoria.php`
- `app/Models/Catalogos/Cliente.php`
- `app/Models/Catalogos/Proveedor.php`
- `app/Models/Catalogos/MetodoPago.php`
- `app/Models/Catalogos/Producto.php`
- `app/Models/Ventas/Venta.php`
- `app/Models/Ventas/DetalleVenta.php`
- `app/Models/Compras/Compra.php`
- `app/Models/Compras/DetalleCompra.php`
- `app/Models/Logs/AuditoriaLog.php`

**Traits:**
- `app/Traits/Auditable.php`

**Controllers:**
- `app/Http/Controllers/Api/catalogos/CategoriaController.php`
- `app/Http/Controllers/Api/catalogos/ClienteController.php`
- `app/Http/Controllers/Api/catalogos/ProveedorController.php`
- `app/Http/Controllers/Api/catalogos/ProductoController.php`
- `app/Http/Controllers/Api/catalogos/MetodoPagoController.php`
- `app/Http/Controllers/Api/ventas/VentaController.php`
- `app/Http/Controllers/Api/compras/CompraController.php`
- `app/Http/Controllers/Api/dashboard/DashboardController.php`
- `app/Http/Controllers/Api/auditoria/AuditoriaController.php`

**Requests:**
- `app/Http/Requests/Usuarios/UsuarioCreateRequest.php`
- `app/Http/Requests/Catalogos/CategoriaRequest.php`
- `app/Http/Requests/Catalogos/ClienteRequest.php`
- `app/Http/Requests/Catalogos/ProveedorRequest.php`
- `app/Http/Requests/Catalogos/ProductoRequest.php`
- `app/Http/Requests/Catalogos/MetodoPagoRequest.php`
- `app/Http/Requests/Ventas/VentaRequest.php`
- `app/Http/Requests/Compras/CompraRequest.php`

**Seeders:**
- `database/seeders/SistemaVentasSeeder.php`

---

## 🔑 Cómo funciona el login con JWT + campo 'usuario'

### Flujo técnico
1. El request llega con `{ "usuario": "admin", "password": "Admin123$" }`.
2. `AuthLoginRequest` valida que `usuario` existe en `usuarios.usuario`.
3. `auth('api')->attempt(['usuario' => ..., 'password' => ...])` busca en
   la tabla `usuarios` por el campo `usuario`.
4. JWT llama `getAuthPassword()` en el modelo `Usuario`, que retorna
   `$this->contrasena` (el hash bcrypt).
5. Si el hash coincide, se genera el token JWT.
6. El token incluye claims personalizados: `id`, `nombre`, `usuario`, `rol`.

### Configuración en config/auth.php
```php
'providers' => [
    'usuarios' => [
        'driver' => 'eloquent',
        'model'  => App\Models\Usuario::class,
    ],
],
'guards' => [
    'api' => [
        'driver'   => 'jwt',
        'provider' => 'usuarios',
    ],
],
```

---

## ⚠️ Riesgos y notas importantes

1. **Spatie morphMap**: Se definió en `AppServiceProvider` para que las tablas
   `model_has_roles` y `model_has_permissions` usen `'usuario'` como
   `model_type`. Si existen datos previos en la BD con `model_type =
   'App\Models\User'`, deben migrarse manualmente.

2. **Campo password interno de JWT**: `auth()->attempt()` siempre busca el
   campo con key `'password'` en las credenciales, pero el valor real lo
   obtiene de `getAuthPassword()`. No renombrar esa key en las credenciales.

3. **Tabla 'users' de Laravel**: La migración original fue reemplazada.
   Si el proyecto se despliega sobre una BD existente con tabla `users`,
   ejecutar `php artisan migrate:fresh --seed` para partir limpio.

4. **Cache de roles**: Si se modifica un rol o permiso, limpiar con:
   `php artisan cache:clear` y `php artisan permission:cache-reset`.

5. **subtotal como columna generada**: En PostgreSQL funciona nativamente.
   En SQLite (para tests) puede requerir calcular el subtotal manualmente
   antes de insertar.

---

## 🧪 Ejecutar tests

```bash
php artisan test
# o con pest:
./vendor/bin/pest
```
