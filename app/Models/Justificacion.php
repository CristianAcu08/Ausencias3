<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Justificacion extends Model
{
    protected $table = 'justificacion';
    protected $primaryKey = 'id_justificacion';
    protected $fillable = ['id_asistencia', 'id_usuario', 'motivo', 'tipo', 'documento_respaldo', 'fecha_justificacion'];
    public $timestamps = false;

    public function asistencia()
    {
        return $this->belongsTo(Asistencia::class, 'id_asistencia', 'id_asistencia');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
