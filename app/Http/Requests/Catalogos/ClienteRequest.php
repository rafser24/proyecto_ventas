<?php
namespace App\Http\Requests\Catalogos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ClienteRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('id');
        return [
            'nombre'    => 'required|string|min:2|max:100',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'correo'    => 'nullable|email|max:100|unique:clientes,correo' . ($id ? ",$id,id_cliente" : ''),
            'nit'       => 'nullable|string|max:20|unique:clientes,nit' . ($id ? ",$id,id_cliente" : ''),
        ];
    }
    public function messages(): array {
        return [
            'nombre.required' => 'El nombre del cliente es obligatorio.',
            'correo.unique'   => 'Este correo ya está registrado.',
            'nit.unique'      => 'Este NIT/DUI ya está registrado.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
