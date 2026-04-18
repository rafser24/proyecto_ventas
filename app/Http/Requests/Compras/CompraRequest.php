<?php
namespace App\Http\Requests\Compras;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CompraRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'id_proveedor'           => 'required|exists:proveedores,id_proveedor',
            'observacion'            => 'nullable|string',
            'detalles'               => 'required|array|min:1',
            'detalles.*.id_producto' => 'required|exists:productos,id_producto',
            'detalles.*.cantidad'    => 'required|integer|min:1',
            'detalles.*.precio'      => 'required|numeric|min:0',
        ];
    }
    public function messages(): array {
        return [
            'id_proveedor.required'         => 'Debe seleccionar un proveedor.',
            'id_proveedor.exists'           => 'El proveedor seleccionado no existe.',
            'detalles.required'             => 'La compra debe tener al menos un producto.',
            'detalles.*.id_producto.exists' => 'Uno de los productos no existe.',
            'detalles.*.precio.min'         => 'El precio no puede ser negativo.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
