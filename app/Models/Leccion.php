<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leccion extends Model
{
    protected $table = 'leccion';
    protected $primaryKey = 'id_leccion';
    protected $fillable = ['id_asignacion_docente', 'dia', 'numero', 'hora_inicio', 'hora_fin', 'estado'];
    public $timestamps = false;

    public function asignacionDocente()
    {
        return $this->belongsTo(AsignacionDocente::class, 'id_asignacion_docente', 'id_asignacion');
    }
}
