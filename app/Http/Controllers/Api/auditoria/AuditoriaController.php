<?php
namespace App\Http\Controllers\Api\auditoria;

use App\Http\Controllers\Controller;
use App\Models\Logs\AuditoriaLog;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        try {
            $q = AuditoriaLog::with('usuario');
            if ($request->filled('tabla'))       $q->where('tabla', $request->tabla);
            if ($request->filled('accion'))      $q->where('accion', strtoupper($request->accion));
            if ($request->filled('id_usuario'))  $q->where('id_usuario', $request->id_usuario);
            if ($request->filled('fecha_desde')) $q->whereDate('created_at','>=', $request->fecha_desde);
            if ($request->filled('fecha_hasta')) $q->whereDate('created_at','<=', $request->fecha_hasta);

            $items    = $q->orderBy('id','desc')->paginate(20);
            $paginate = ['perPage'=>$items->perPage(),'currentPage'=>$items->currentPage(),'lastPage'=>$items->lastPage(),'total'=>$items->total()];
            return $this->success('Historial de auditoría', 200, $items->items(), $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return $this->success('Registro de auditoría', 200, AuditoriaLog::with('usuario')->findOrFail($id));
        } catch (\Throwable) {
            return $this->error('Registro no encontrado', 404);
        }
    }
}
