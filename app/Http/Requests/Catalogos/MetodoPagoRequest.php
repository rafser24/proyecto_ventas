<?php
namespace App\Http\Requests\Catalogos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class MetodoPagoRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('id');
        return [
            'nombre_metodo' => 'required|string|min:2|max:50|unique:metodo_pago,nombre_metodo' . ($id ? ",$id,id_metodo" : ''),
            'descripcion'   => 'nullable|string|max:255',
        ];
    }
    public function messages(): array {
        return [
            'nombre_metodo.required' => 'El nombre del método de pago es obligatorio.',
            'nombre_metodo.unique'   => 'Este método de pago ya existe.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
