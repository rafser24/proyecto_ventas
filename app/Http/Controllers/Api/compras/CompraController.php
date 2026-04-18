<?php
namespace App\Http\Controllers\Api\compras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Compras\CompraRequest;
use App\Models\Compras\Compra;
use App\Models\Catalogos\Producto;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CompraController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = Compra::with(['proveedor','usuario','detalles.producto']);
            if ($request->filled('id_proveedor')) $q->where('id_proveedor', $request->id_proveedor);
            if ($request->filled('estado'))       $q->where('estado', $request->estado);
            if ($request->filled('fecha_desde'))  $q->whereDate('fecha','>=', $request->fecha_desde);
            if ($request->filled('fecha_hasta'))  $q->whereDate('fecha','<=', $request->fecha_hasta);

            $items    = $q->orderBy('id_compra','desc')->paginate(15);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Lista de compras', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function store(CompraRequest $request)
    {
        try {
            \DB::beginTransaction();

            $total  = 0;
            $lineas = [];

            foreach ($request->detalles as $detalle) {
                $producto  = Producto::findOrFail($detalle['id_producto']);
                $subtotal  = $detalle['cantidad'] * $detalle['precio'];
                $total    += $subtotal;
                $lineas[]  = [
                    'id_producto' => $producto->id_producto,
                    'cantidad'    => $detalle['cantidad'],
                    'precio'      => $detalle['precio'],
                ];
                $producto->increment('stock', $detalle['cantidad']);
                $producto->update(['precio_compra' => $detalle['precio']]);
            }

            $compra = Compra::create([
                'id_proveedor' => $request->id_proveedor,
                'id_usuario'   => auth('api')->id(),
                'total'        => $total,
                'estado'       => 'completada',
                'observacion'  => $request->observacion,
            ]);

            foreach ($lineas as $linea) {
                $compra->detalles()->create($linea);
            }

            \DB::commit();
            return $this->success('Compra registrada exitosamente', 201,
                $compra->load(['proveedor','detalles.producto'])
            );
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Compra encontrada', 200,
                Compra::with(['proveedor','usuario','detalles.producto'])->findOrFail($id)
            );
        } catch (\Throwable) {
            return $this->error('Compra no encontrada', 404);
        }
    }

    public function anular(Request $request, $id)
    {
        try {
            $compra = Compra::with('detalles.producto')->findOrFail($id);

            if ($compra->estado === 'anulada') {
                return $this->error('Esta compra ya está anulada', 422);
            }

            \DB::beginTransaction();

            foreach ($compra->detalles as $detalle) {
                $nuevoStock = $detalle->producto->stock - $detalle->cantidad;
                $detalle->producto->update(['stock' => max(0, $nuevoStock)]);
            }

            $compra->update([
                'estado'      => 'anulada',
                'observacion' => $request->input('observacion', 'Anulada manualmente'),
            ]);

            \DB::commit();
            return $this->success('Compra anulada correctamente', 200, $compra);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
