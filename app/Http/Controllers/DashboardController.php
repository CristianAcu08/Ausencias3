<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Seccion;
use App\Models\PeriodoLectivo;
use App\Models\Asistencia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->id_rol == 2) {
            return redirect()->route('asistencia.secciones');
        }

        $activePeriod = PeriodoLectivo::where('estado', true)->first();
        $year = $activePeriod ? $activePeriod->anio : date('Y');

        // Contadores
        $totalEstudiantes = Estudiante::where('estado', true)->count();
        $totalSecciones = Seccion::where('estado', true)->count();

        // Estadísticas de Asistencia del Año Activo
        $totalAsistencias = Asistencia::whereYear('fecha', $year)->count();
        $presentes = Asistencia::whereYear('fecha', $year)->whereIn('estado_asistencia', ['Presente', 'P'])->count();
        $ausentes = Asistencia::whereYear('fecha', $year)->whereIn('estado_asistencia', ['Ausente', 'A'])->count();
        $tardias = Asistencia::whereYear('fecha', $year)->whereIn('estado_asistencia', ['Tarde', 'T', 'Tardía', 'Tardanza'])->count();
        $justificados = Asistencia::whereYear('fecha', $year)->whereIn('estado_asistencia', ['Justificada', 'J'])->count();

        // Porcentaje global de asistencia (Presentes + Tardías + Justificados)
        $porcentajeAsistencia = $totalAsistencias > 0 
            ? round((($presentes + $tardias + $justificados) / $totalAsistencias) * 100, 1) 
            : 0;

        // Porcentajes individuales para las barras de progreso
        $pctPresentes = $totalAsistencias > 0 ? round(($presentes / $totalAsistencias) * 100) : 0;
        $pctAusentes = $totalAsistencias > 0 ? round(($ausentes / $totalAsistencias) * 100) : 0;
        $pctTardias = $totalAsistencias > 0 ? round(($tardias / $totalAsistencias) * 100) : 0;
        $pctJustificados = $totalAsistencias > 0 ? round(($justificados / $totalAsistencias) * 100) : 0;

        // Alertas de Ausentismo Crítico (Ejemplo: Estudiantes con más de 3 ausencias)
        // En un caso real haríamos un query con JOIN, pero manejemos un cálculo dinámico simple
        $alertas = Asistencia::selectRaw('id_estudiante, count(*) as ausencias_count')
            ->whereYear('fecha', $year)
            ->whereIn('estado_asistencia', ['Ausente', 'A'])
            ->groupBy('id_estudiante')
            ->havingRaw('count(*) >= 3')
            ->with('estudiante')
            ->get();

        return view('dashboard', compact(
            'year',
            'totalEstudiantes',
            'totalSecciones',
            'porcentajeAsistencia',
            'presentes',
            'ausentes',
            'tardias',
            'justificados',
            'pctPresentes',
            'pctAusentes',
            'pctTardias',
            'pctJustificados',
            'alertas'
        ));
    }
}
