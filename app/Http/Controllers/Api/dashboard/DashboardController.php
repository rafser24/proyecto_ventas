<?php
namespace App\Http\Controllers\Api\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Ventas\Venta;
use App\Models\Compras\Compra;
use App\Models\Catalogos\{Producto, Cliente};
use App\Models\Usuario;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use ApiResponse;

    public function resumen()
    {
        try {
            $hoy  = now()->toDateString();
            $mes  = now()->month;
            $anio = now()->year;

            $vHoy = Venta::whereDate('fecha', $hoy)->where('estado', 'completada');
            $vMes = Venta::whereMonth('fecha', $mes)->whereYear('fecha', $anio)->where('estado', 'completada');
            $cMes = Compra::whereMonth('fecha', $mes)->whereYear('fecha', $anio)->where('estado', 'completada');

            $ingresos = $vMes->sum('total');
            $egresos  = $cMes->sum('total');

            return $this->success('Resumen del dashboard', 200, [
                'ventas'               => ['hoy'=>['cantidad'=>$vHoy->count(),'total'=>$vHoy->sum('total')],'mes'=>['cantidad'=>$vMes->count(),'total'=>$ingresos]],
                'compras'              => ['mes'=>['cantidad'=>$cMes->count(),'total'=>$egresos]],
                'margen_mes'           => round($ingresos - $egresos, 2),
                'total_clientes'       => Cliente::where('activo', true)->count(),
                'total_productos'      => Producto::where('activo', true)->count(),
                'total_usuarios'       => Usuario::where('activo', true)->count(),
                'productos_stock_bajo' => Producto::where('activo', true)->whereRaw('stock <= stock_minimo')->count(),
            ]);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function ventasPorPeriodo()
    {
        try {
            $ventas = DB::select("
                SELECT TO_CHAR(fecha, 'YYYY-MM') AS periodo,
                       COUNT(*) AS cantidad, SUM(total) AS total
                FROM ventas
                WHERE estado = 'completada' AND fecha >= NOW() - INTERVAL '12 months'
                GROUP BY periodo ORDER BY periodo ASC
            ");
            return $this->success('Ventas por período', 200, $ventas);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function productosMasVendidos()
    {
        try {
            $productos = DB::select("
                SELECT p.id_producto, p.nombre_producto, p.marca,
                       SUM(dv.cantidad) AS unidades_vendidas, SUM(dv.subtotal) AS total_generado
                FROM detalle_venta dv
                JOIN ventas v ON v.id_venta = dv.id_venta AND v.estado = 'completada'
                JOIN productos p ON p.id_producto = dv.id_producto
                WHERE v.fecha >= NOW() - INTERVAL '30 days'
                GROUP BY p.id_producto, p.nombre_producto, p.marca
                ORDER BY unidades_vendidas DESC LIMIT 10
            ");
            return $this->success('Top 10 productos más vendidos', 200, $productos);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function topClientes()
    {
        try {
            $clientes = DB::select("
                SELECT c.id_cliente, c.nombre, c.telefono,
                       COUNT(v.id_venta) AS total_compras, SUM(v.total) AS total_gastado
                FROM clientes c
                JOIN ventas v ON v.id_cliente = c.id_cliente AND v.estado = 'completada'
                WHERE v.fecha >= NOW() - INTERVAL '30 days'
                GROUP BY c.id_cliente, c.nombre, c.telefono
                ORDER BY total_gastado DESC LIMIT 10
            ");
            return $this->success('Top 10 clientes del mes', 200, $clientes);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function stockBajo()
    {
        try {
            $productos = Producto::with(['categoria','proveedor'])
                ->where('activo', true)->whereRaw('stock <= stock_minimo')->orderBy('stock')->get()
                ->map(fn($p) => [
                    'id_producto'     => $p->id_producto,
                    'nombre_producto' => $p->nombre_producto,
                    'marca'           => $p->marca,
                    'stock_actual'    => $p->stock,
                    'stock_minimo'    => $p->stock_minimo,
                    'diferencia'      => $p->stock_minimo - $p->stock,
                    'categoria'       => $p->categoria?->nombre_categoria,
                    'proveedor'       => $p->proveedor?->nombre,
                ]);
            return $this->success('Alertas de stock bajo', 200, $productos);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function reporteVentas()
    {
        try {
            $mes  = request('mes',  now()->month);
            $anio = request('anio', now()->year);
            $ventas = Venta::with(['cliente','usuario','metodoPago','detalles.producto'])
                ->whereMonth('fecha', $mes)->whereYear('fecha', $anio)
                ->where('estado', 'completada')->orderBy('fecha','desc')->get();
            return $this->success("Reporte ventas {$mes}/{$anio}", 200, [
                'mes'=>$mes,'anio'=>$anio,'cantidad'=>$ventas->count(),
                'total'=>$ventas->sum('total'),
                'promedio'=>$ventas->count() > 0 ? round($ventas->sum('total')/$ventas->count(),2) : 0,
                'ventas'=>$ventas,
            ]);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function reporteCompras()
    {
        try {
            $mes  = request('mes',  now()->month);
            $anio = request('anio', now()->year);
            $compras = Compra::with(['proveedor','usuario','detalles.producto'])
                ->whereMonth('fecha', $mes)->whereYear('fecha', $anio)
                ->where('estado', 'completada')->orderBy('fecha','desc')->get();
            return $this->success("Reporte compras {$mes}/{$anio}", 200, [
                'mes'=>$mes,'anio'=>$anio,'cantidad'=>$compras->count(),
                'total'=>$compras->sum('total'),'compras'=>$compras,
            ]);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }
}
