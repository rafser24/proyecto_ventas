<?php
namespace App\Http\Requests\Ventas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class VentaRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'id_cliente'              => 'required|exists:clientes,id_cliente',
            'id_metodo'               => 'required|exists:metodo_pago,id_metodo',
            'observacion'             => 'nullable|string',
            'detalles'                => 'required|array|min:1',
            'detalles.*.id_producto'  => 'required|exists:productos,id_producto',
            'detalles.*.cantidad'     => 'required|integer|min:1',
        ];
    }
    public function messages(): array {
        return [
            'id_cliente.required'            => 'Debe seleccionar un cliente.',
            'id_cliente.exists'              => 'El cliente seleccionado no existe.',
            'id_metodo.required'             => 'Debe seleccionar un método de pago.',
            'detalles.required'              => 'La venta debe tener al menos un producto.',
            'detalles.*.id_producto.exists'  => 'Uno de los productos seleccionados no existe.',
            'detalles.*.cantidad.min'        => 'La cantidad debe ser mayor a 0.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
