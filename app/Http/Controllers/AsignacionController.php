<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Seccion;
use App\Models\AsignacionDocente;
use App\Models\PeriodoLectivo;
use App\Models\Materia;

class AsignacionController extends Controller
{
    public function index()
    {
        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        
        // Listado de profesores
        $profesores = Usuario::where('id_rol', 2)->where('estado', true)->get();
        
        // Listado de secciones
        $secciones = Seccion::where('estado', true)->get();

        // Obtener asignaciones actuales agrupadas para fácil búsqueda en la vista
        $asignaciones = AsignacionDocente::where('id_periodo', $activePeriod->id_periodo ?? 0)->get();

        // Materia por defecto
        $materiaDefault = Materia::first();
        if (!$materiaDefault) {
            $materiaDefault = Materia::create([
                'nombre' => 'Asistencia General',
                'area_academica' => 'General',
                'codigo' => 'ASIST-GEN',
                'estado' => true
            ]);
        }

        return view('asignaciones.index', compact('profesores', 'secciones', 'asignaciones', 'activePeriod', 'materiaDefault'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_seccion' => 'required|exists:secciones,id_seccion',
            'assigned' => 'required|boolean',
        ]);

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        if (!$activePeriod) {
            return response()->json(['error' => 'No hay período lectivo activo'], 422);
        }

        $materiaDefault = Materia::first();

        if ($request->assigned) {
            AsignacionDocente::updateOrCreate([
                'id_usuario' => $request->id_usuario,
                'id_seccion' => $request->id_seccion,
                'id_periodo' => $activePeriod->id_periodo,
                'id_materia' => $materiaDefault->id_materia,
            ], [
                'estado' => true
            ]);
        } else {
            AsignacionDocente::where([
                'id_usuario' => $request->id_usuario,
                'id_seccion' => $request->id_seccion,
                'id_periodo' => $activePeriod->id_periodo,
            ])->delete();
        }

        return response()->json(['success' => true]);
    }
}
