<?php
namespace App\Http\Controllers\Api\catalogos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalogos\MetodoPagoRequest;
use App\Models\Catalogos\MetodoPago;
use App\Traits\ApiResponse;

class MetodoPagoController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            return $this->success('Métodos de pago', 200, MetodoPago::where('activo',true)->orderBy('nombre_metodo')->get());
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function store(MetodoPagoRequest $request)
    {
        try {
            $item = MetodoPago::create($request->validated());
            return $this->success('Método de pago creado', 201, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function update(MetodoPagoRequest $request, $id)
    {
        try {
            $item = MetodoPago::findOrFail($id);
            $item->update($request->validated());
            return $this->success('Método actualizado', 200, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function toggleActivo($id)
    {
        try {
            $item = MetodoPago::findOrFail($id);
            $item->update(['activo' => !$item->activo]);
            return $this->success('Estado actualizado', 200, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
