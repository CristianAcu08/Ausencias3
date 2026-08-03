<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'id_estudiante';
    protected $fillable = ['nombre', 'apellido', 'cedula', 'fecha_nacimiento', 'telefono', 'direccion', 'estado'];
    public $timestamps = false;

    public function encargados()
    {
        return $this->belongsToMany(Encargado::class, 'estudiante_encargado', 'id_estudiante', 'id_encargado');
    }

    public function matriculaActiva()
    {
        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        return $this->hasOne(MatriculaEstudiante::class, 'id_estudiante', 'id_estudiante')
            ->where('id_periodo', $activePeriod->id_periodo ?? 0);
    }
}
