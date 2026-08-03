<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignacionDocente extends Model
{
    protected $table = 'asignacion_docente';
    protected $primaryKey = 'id_asignacion';
    protected $fillable = ['id_usuario', 'id_materia', 'id_seccion', 'id_periodo', 'estado'];
    public $timestamps = false;

    public function docente()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia', 'id_materia');
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function periodoLectivo()
    {
        return $this->belongsTo(PeriodoLectivo::class, 'id_periodo', 'id_periodo');
    }
}
