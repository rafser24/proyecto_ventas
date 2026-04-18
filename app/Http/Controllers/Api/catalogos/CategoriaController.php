<?php
namespace App\Http\Controllers\Api\catalogos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalogos\CategoriaRequest;
use App\Models\Catalogos\Categoria;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = Categoria::query();
            if ($request->filled('nombre')) $q->where('nombre_categoria', 'ilike', "%{$request->nombre}%");
            if ($request->filled('activo'))  $q->where('activo', filter_var($request->activo, FILTER_VALIDATE_BOOLEAN));

            $items    = $q->orderBy('nombre_categoria')->paginate(20);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Lista de categorías', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error al obtener categorías: ' . $th->getMessage());
        }
    }

    public function store(CategoriaRequest $request)
    {
        try {
            \DB::beginTransaction();
            $item = Categoria::create($request->validated());
            \DB::commit();
            return $this->success('Categoría creada exitosamente', 201, $item);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error al crear: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Categoría encontrada', 200, Categoria::withCount('productos')->findOrFail($id));
        } catch (\Throwable) {
            return $this->error('Categoría no encontrada', 404);
        }
    }

    public function update(CategoriaRequest $request, $id)
    {
        try {
            $item = Categoria::findOrFail($id);
            \DB::beginTransaction();
            $item->update($request->validated());
            \DB::commit();
            return $this->success('Categoría actualizada', 200, $item);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error al actualizar: ' . $th->getMessage());
        }
    }

    public function toggleActivo($id)
    {
        try {
            $item = Categoria::findOrFail($id);
            $item->update(['activo' => !$item->activo]);
            return $this->success('Estado actualizado', 200, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
