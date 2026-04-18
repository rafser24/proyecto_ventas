<?php
namespace App\Http\Controllers\Api\catalogos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Catalogos\ProductoRequest;
use App\Models\Catalogos\Producto;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = Producto::with(['categoria','proveedor']);
            if ($request->filled('nombre'))       $q->where('nombre_producto', 'ilike', "%{$request->nombre}%");
            if ($request->filled('marca'))        $q->where('marca', 'ilike', "%{$request->marca}%");
            if ($request->filled('id_categoria')) $q->where('id_categoria', $request->id_categoria);
            if ($request->filled('activo'))       $q->where('activo', filter_var($request->activo, FILTER_VALIDATE_BOOLEAN));
            if ($request->boolean('stock_bajo'))  $q->whereRaw('stock <= stock_minimo');

            $items    = $q->orderBy('id_producto','desc')->paginate(15);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Lista de productos', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function store(ProductoRequest $request)
    {
        try {
            \DB::beginTransaction();
            $item = Producto::create($request->validated());
            \DB::commit();
            return $this->success('Producto creado exitosamente', 201, $item->load(['categoria','proveedor']));
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Producto encontrado', 200, Producto::with(['categoria','proveedor'])->findOrFail($id));
        } catch (\Throwable) {
            return $this->error('Producto no encontrado', 404);
        }
    }

    public function update(ProductoRequest $request, $id)
    {
        try {
            $item = Producto::findOrFail($id);
            \DB::beginTransaction();
            $item->update($request->validated());
            \DB::commit();
            return $this->success('Producto actualizado', 200, $item->load(['categoria','proveedor']));
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function toggleActivo($id)
    {
        try {
            $item = Producto::findOrFail($id);
            $item->update(['activo' => !$item->activo]);
            return $this->success('Estado actualizado', 200, $item);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function stockBajo()
    {
        try {
            $productos = Producto::with(['categoria','proveedor'])
                ->whereRaw('stock <= stock_minimo')
                ->where('activo', true)
                ->orderBy('stock')
                ->get();
            return $this->success('Productos con stock bajo', 200, $productos);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
