<?php
namespace App\Http\Requests\Catalogos;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductoRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('id');
        return [
            'nombre_producto' => 'required|string|min:2|max:150',
            'descripcion'     => 'nullable|string',
            'marca'           => 'nullable|string|max:60',
            'modelo'          => 'nullable|string|max:100',
            'numero_serie'    => 'nullable|string|max:100|unique:productos,numero_serie' . ($id ? ",$id,id_producto" : ''),
            'stock'           => 'required|integer|min:0',
            'stock_minimo'    => 'required|integer|min:0',
            'precio_compra'   => 'required|numeric|min:0',
            'precio_venta'    => 'required|numeric|min:0',
            'id_categoria'    => 'required|exists:categorias,id_categoria',
            'id_proveedor'    => 'required|exists:proveedores,id_proveedor',
        ];
    }
    public function messages(): array {
        return [
            'nombre_producto.required' => 'El nombre del producto es obligatorio.',
            'precio_venta.required'    => 'El precio de venta es obligatorio.',
            'id_categoria.exists'      => 'La categoría seleccionada no existe.',
            'id_proveedor.exists'      => 'El proveedor seleccionado no existe.',
            'numero_serie.unique'      => 'Este número de serie ya está registrado.',
        ];
    }
    protected function failedValidation(Validator $v) {
        throw new HttpResponseException(response()->json(['status'=>false,'errors'=>$v->errors()],422));
    }
}
