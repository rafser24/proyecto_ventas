<?php
namespace App\Http\Controllers\Api\catalogos;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Catalogos\ProveedorRequest;
use App\Models\Catalogos\Proveedor;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = Proveedor::query();
            if ($request->filled('nombre')) $q->where('nombre', 'ilike', "%{$request->nombre}%");
            if ($request->filled('activo')) $q->where('activo', filter_var($request->activo, FILTER_VALIDATE_BOOLEAN));
            $items    = $q->orderBy('id_proveedor','desc')->paginate(15);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Lista de proveedores', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function store(ProveedorRequest $request)
    {
        try {
            \DB::beginTransaction();
            $item = Proveedor::create($request->validated());
            \DB::commit();
            return $this->success('Proveedor creado', 201, $item);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Proveedor encontrado', 200, Proveedor::with('productos')->findOrFail($id));
        } catch (\Throwable) {
            return $this->error('Proveedor no encontrado', 404);
        }
    }

    public function update(ProveedorRequest $request, $id)
    {
        try {
            $item = Proveedor::findOrFail($id);
            \DB::beginTransaction();
            $item->update($request->validated());
            \DB::commit();
            return $this->success('Proveedor actualizado', 200, $item);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function toggleActivo($id)
    {
        try {
            $item = Proveedor::findOrFail($id);
            $item->update(['activo' => !$item->activo]);
            return $this->success('Estado actualizado', 200, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
