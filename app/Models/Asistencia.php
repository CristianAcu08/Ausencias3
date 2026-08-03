<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencia';
    protected $primaryKey = 'id_asistencia';
    protected $fillable = ['id_estudiante', 'id_asignacion', 'id_leccion', 'fecha', 'estado_asistencia', 'observacion'];
    public $timestamps = false;

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }

    public function asignacion()
    {
        return $this->belongsTo(AsignacionDocente::class, 'id_asignacion', 'id_asignacion');
    }

    public function leccion()
    {
        return $this->belongsTo(Leccion::class, 'id_leccion', 'id_leccion');
    }
}
