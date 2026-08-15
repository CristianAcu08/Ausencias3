<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    protected $table = 'secciones';
    protected $primaryKey = 'id_seccion';
    protected $fillable = ['nombre_seccion', 'nivel', 'anio_lectivo', 'estado', 'guia_encargado'];
    public $timestamps = false;
}
