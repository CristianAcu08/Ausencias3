<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatriculaEstudiante extends Model
{
    protected $table = 'matricula_estudiante';
    protected $primaryKey = 'id_matricula';
    protected $fillable = ['id_estudiante', 'id_seccion', 'id_periodo', 'fecha_matricula'];
    public $timestamps = false;

    public function seccion()
    {
        return $this->belongsTo(Seccion::class, 'id_seccion', 'id_seccion');
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante', 'id_estudiante');
    }
}
