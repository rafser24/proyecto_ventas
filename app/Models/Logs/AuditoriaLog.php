<?php

namespace App\Models\Logs;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;

class AuditoriaLog extends Model
{
    protected $table = 'auditoria_logs';

    protected $fillable = [
        'tabla', 'id_registro', 'accion',
        'datos_antes', 'datos_despues',
        'id_usuario', 'ip', 'user_agent',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
