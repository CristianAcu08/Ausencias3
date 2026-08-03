<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodoLectivo extends Model
{
    protected $table = 'periodo_lectivo';
    protected $primaryKey = 'id_periodo';
    protected $fillable = ['anio', 'nombre_periodo', 'estado'];
    public $timestamps = false;
}
