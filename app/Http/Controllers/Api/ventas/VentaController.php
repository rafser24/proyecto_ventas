<?php
namespace App\Http\Controllers\Api\ventas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ventas\VentaRequest;
use App\Models\Ventas\Venta;
use App\Models\Catalogos\Producto;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = Venta::with(['cliente','usuario','metodoPago','detalles.producto']);
            if ($request->filled('id_cliente'))  $q->where('id_cliente', $request->id_cliente);
            if ($request->filled('estado'))      $q->where('estado', $request->estado);
            if ($request->filled('fecha_desde')) $q->whereDate('fecha','>=', $request->fecha_desde);
            if ($request->filled('fecha_hasta')) $q->whereDate('fecha','<=', $request->fecha_hasta);

            $items    = $q->orderBy('id_venta','desc')->paginate(15);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Lista de ventas', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function store(VentaRequest $request)
    {
        try {
            \DB::beginTransaction();

            $total  = 0;
            $lineas = [];

            foreach ($request->detalles as $detalle) {
                /** @var Producto $producto */
                $producto = Producto::lockForUpdate()->findOrFail($detalle['id_producto']);

                if (!$producto->activo) {
                    throw new \Exception("El producto '{$producto->nombre_producto}' no está activo.");
                }
                if ($producto->stock < $detalle['cantidad']) {
                    throw new \Exception("Stock insuficiente para '{$producto->nombre_producto}'. Disponible: {$producto->stock}.");
                }

                $subtotal = $detalle['cantidad'] * $producto->precio_venta;
                $total   += $subtotal;
                $lineas[] = [
                    'id_producto'     => $producto->id_producto,
                    'cantidad'        => $detalle['cantidad'],
                    'precio_unitario' => $producto->precio_venta,
                ];

                $producto->decrement('stock', $detalle['cantidad']);
            }

            $venta = Venta::create([
                'id_cliente'  => $request->id_cliente,
                'id_usuario'  => auth('api')->id(),
                'id_metodo'   => $request->id_metodo,
                'total'       => $total,
                'estado'      => 'completada',
                'observacion' => $request->observacion,
            ]);

            foreach ($lineas as $linea) {
                $venta->detalles()->create($linea);
            }

            \DB::commit();
            return $this->success('Venta registrada exitosamente', 201,
                $venta->load(['cliente','metodoPago','detalles.producto'])
            );
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error al registrar la venta: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Venta encontrada', 200,
                Venta::with(['cliente','usuario','metodoPago','detalles.producto'])->findOrFail($id)
            );
        } catch (\Throwable) {
            return $this->error('Venta no encontrada', 404);
        }
    }

    public function anular(Request $request, $id)
    {
        try {
            $venta = Venta::with('detalles.producto')->findOrFail($id);

            if ($venta->estado === 'anulada') {
                return $this->error('Esta venta ya está anulada', 422);
            }

            \DB::beginTransaction();

            foreach ($venta->detalles as $detalle) {
                $detalle->producto->increment('stock', $detalle->cantidad);
            }

            $venta->update([
                'estado'      => 'anulada',
                'observacion' => $request->input('observacion', 'Anulada manualmente'),
            ]);

            \DB::commit();
            return $this->success('Venta anulada y stock revertido correctamente', 200, $venta);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return $this->error('Error al anular la venta: ' . $th->getMessage());
        }
    }
}
