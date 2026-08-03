<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstudianteEncargado extends Model
{
    protected $table = 'estudiante_encargado';
    protected $primaryKey = 'id_estudiante_encargado';
    protected $fillable = ['id_estudiante', 'id_encargado'];
    public $timestamps = false;
}
