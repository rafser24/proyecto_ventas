<?php

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Crear roles necesarios
    Role::findOrCreate('admin',     'api');
    Role::findOrCreate('vendedor',  'api');

    // Usuario con rol admin
    $this->usuario = Usuario::factory()->create([
        'usuario'    => 'test_admin',
        'contrasena' => Hash::make('password123'),
        'rol'        => 'admin',
        'activo'     => true,
    ]);
    $this->usuario->assignRole('admin');

    // Usuario sin rol (para pruebas de acceso denegado)
    $this->usuarioSinRol = Usuario::factory()->create([
        'usuario'    => 'sin_rol',
        'contrasena' => Hash::make('password123'),
        'rol'        => 'vendedor',
        'activo'     => true,
    ]);
});

it('inicia sesión con usuario+password en /api/auth/login', function () {
    $response = $this->postJson('/api/auth/login', [
        'usuario'  => 'test_admin',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'message', 'status', 'data' => [
                'access_token', 'token_type', 'expires_in',
                'user' => ['id', 'nombre', 'usuario', 'rol'],
                'roles', 'permissions',
            ]
        ]);
});

it('rechaza login con email en lugar de usuario', function () {
    $response = $this->postJson('/api/auth/login', [
        'email'    => 'test@example.com',
        'password' => 'password123',
    ]);
    // El campo 'email' no existe en las reglas, se espera error de validación
    $response->assertStatus(422);
});

it('falla si el usuario no existe', function () {
    $response = $this->postJson('/api/auth/login', [
        'usuario'  => 'no_existe',
        'password' => 'password123',
    ]);
    $response->assertStatus(422)
        ->assertJsonPath('errors.usuario.0', 'El usuario no está registrado en el sistema.');
});

it('falla si la contraseña es incorrecta', function () {
    $response = $this->postJson('/api/auth/login', [
        'usuario'  => 'test_admin',
        'password' => 'wrong_password',
    ]);
    $response->assertStatus(401)
        ->assertJson(['status' => false, 'message' => 'Credenciales inválidas']);
});

it('falla si el usuario está inactivo', function () {
    $this->usuario->update(['activo' => false]);
    $response = $this->postJson('/api/auth/login', [
        'usuario'  => 'test_admin',
        'password' => 'password123',
    ]);
    // activo=false no impide el login a nivel de validación, se maneja en la lógica de negocio
    // Este test documenta el comportamiento esperado
    $response->assertStatus(401);
});

it('refresca el token correctamente', function () {
    $token = auth('api')->attempt(['usuario' => 'test_admin', 'password' => 'password123']);

    $response = $this->postJson('/api/auth/refresh', [], [
        'Authorization' => 'Bearer ' . $token,
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => ['access_token', 'token_type', 'expires_in'],
        ]);
});

it('cierra sesión correctamente', function () {
    $token = auth('api')->attempt(['usuario' => 'test_admin', 'password' => 'password123']);

    $response = $this->postJson('/api/auth/logout', [], [
        'Authorization' => 'Bearer ' . $token,
    ]);

    $response->assertOk()
        ->assertJson(['message' => 'Sesión cerrada correctamente']);
});
