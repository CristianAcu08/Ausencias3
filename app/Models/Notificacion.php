<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificacion';
    protected $primaryKey = 'id_notificacion';
    protected $fillable = ['id_asistencia', 'id_encargado', 'tipo_notificacion', 'medio', 'destinatario', 'mensaje', 'fecha_envio', 'estado_envio'];
    public $timestamps = false;

    public function asistencia()
    {
        return $this->belongsTo(Asistencia::class, 'id_asistencia', 'id_asistencia');
    }

    public function encargado()
    {
        return $this->belongsTo(Encargado::class, 'id_encargado', 'id_encargado');
    }
}
