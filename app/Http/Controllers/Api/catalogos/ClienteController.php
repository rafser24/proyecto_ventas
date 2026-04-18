<?php
namespace App\Http\Controllers\Api\catalogos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalogos\ClienteRequest;
use App\Models\Catalogos\Cliente;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = Cliente::query();
            if ($request->filled('nombre')) $q->where('nombre', 'ilike', "%{$request->nombre}%");
            if ($request->filled('nit'))    $q->where('nit', 'ilike', "%{$request->nit}%");
            if ($request->filled('activo')) $q->where('activo', filter_var($request->activo, FILTER_VALIDATE_BOOLEAN));

            $items    = $q->orderBy('id_cliente','desc')->paginate(15);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Lista de clientes', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error al obtener clientes: ' . $th->getMessage());
        }
    }

    public function store(ClienteRequest $request)
    {
        try {
            \DB::beginTransaction();
            $item = Cliente::create($request->validated());
            \DB::commit();
            return $this->success('Cliente creado exitosamente', 201, $item);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error al crear cliente: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Cliente encontrado', 200, Cliente::findOrFail($id));
        } catch (\Throwable) {
            return $this->error('Cliente no encontrado', 404);
        }
    }

    public function update(ClienteRequest $request, $id)
    {
        try {
            $item = Cliente::findOrFail($id);
            \DB::beginTransaction();
            $item->update($request->validated());
            \DB::commit();
            return $this->success('Cliente actualizado', 200, $item);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error al actualizar: ' . $th->getMessage());
        }
    }

    public function toggleActivo($id)
    {
        try {
            $item = Cliente::findOrFail($id);
            $item->update(['activo' => !$item->activo]);
            return $this->success('Estado actualizado', 200, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
