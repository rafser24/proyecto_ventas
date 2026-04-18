<?php

namespace App\Http\Requests\Usuarios;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Request refactorizado para crear usuarios del sistema POS.
 * Campo de login: 'usuario' (alias único), NO 'email'.
 * Roles disponibles: admin | vendedor | tecnico | bodeguero.
 */
class UsuarioCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'   => 'required|string|min:2|max:100',
            'usuario'  => 'required|string|min:3|max:50|unique:usuarios,usuario|alpha_dash',
            'correo'   => 'nullable|email|max:100|unique:usuarios,correo',
            'password' => 'required|string|min:8|confirmed',
            'rol'      => 'required|string|in:admin,vendedor,tecnico,bodeguero',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'    => 'El nombre completo es obligatorio.',
            'usuario.required'   => 'El nombre de usuario es obligatorio.',
            'usuario.unique'     => 'Este nombre de usuario ya está en uso.',
            'usuario.alpha_dash' => 'El usuario solo puede contener letras, números, guiones y guiones bajos.',
            'correo.email'       => 'El correo no tiene un formato válido.',
            'correo.unique'      => 'Este correo ya está registrado.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'rol.required'       => 'El rol es obligatorio.',
            'rol.in'             => 'Rol inválido. Valores permitidos: admin, vendedor, tecnico, bodeguero.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 422));
    }
}
