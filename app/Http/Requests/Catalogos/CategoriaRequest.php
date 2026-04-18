<?php
namespace App\Http\Requests\Catalogos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CategoriaRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('id');
        return [
            'nombre_categoria' => 'required|string|min:2|max:80|unique:categorias,nombre_categoria' . ($id ? ",$id,id_categoria" : ''),
            'descripcion'      => 'nullable|string|max:255',
        ];
    }
    public function messages(): array {
        return [
            'nombre_categoria.required' => 'El nombre de la categoría es obligatorio.',
            'nombre_categoria.unique'   => 'Esta categoría ya existe.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
