<?php
namespace App\Http\Requests\Catalogos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProveedorRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('id');
        return [
            'nombre'    => 'required|string|min:2|max:100',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'correo'    => 'nullable|email|max:100|unique:proveedores,correo' . ($id ? ",$id,id_proveedor" : ''),
            'nit'       => 'nullable|string|max:20|unique:proveedores,nit' . ($id ? ",$id,id_proveedor" : ''),
        ];
    }
    public function messages(): array {
        return [
            'nombre.required' => 'El nombre del proveedor es obligatorio.',
            'correo.unique'   => 'Este correo ya está registrado.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
