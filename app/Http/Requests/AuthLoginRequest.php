<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Request refactorizado: login con 'usuario' + 'password'.
 * El campo 'email' fue eliminado. El alias de usuario es
 * el identificador único para autenticación en el POS.
 */
class AuthLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'usuario'  => 'required|string|exists:usuarios,usuario',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages(): array
    {
        return [
            'usuario.required' => 'El nombre de usuario es obligatorio.',
            'usuario.exists'   => 'El usuario no está registrado en el sistema.',
            'password.required'=> 'La contraseña es obligatoria.',
            'password.min'     => 'La contraseña debe tener al menos 8 caracteres.',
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
