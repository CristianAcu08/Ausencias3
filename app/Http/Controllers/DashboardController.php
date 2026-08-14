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
    public function index(Request $request)
    {
        if (Auth::user()->id_rol == 2) {
            return redirect()->route('asistencia.secciones');
        }

        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        // Obtener la lista de años disponibles con asistencias + año actual + año del periodo activo
        $yearsList = Asistencia::selectRaw('distinct extract(year from fecha) as anio')
            ->pluck('anio')
            ->map(fn($y) => (int)$y)
            ->toArray();

        if ($activePeriod) {
            $yearsList[] = (int)$activePeriod->anio;
        }
        $yearsList[] = (int)date('Y');
        $yearsList = array_unique($yearsList);
        sort($yearsList);

        // Resolver el año actual a consultar
        $year = $request->query('year');
        if (!$year || !in_array((int)$year, $yearsList)) {
            $defaultYear = $activePeriod ? $activePeriod->anio : date('Y');
            if (!Asistencia::whereYear('fecha', $defaultYear)->exists() && Asistencia::whereYear('fecha', date('Y'))->exists()) {
                $year = date('Y');
            } else {
                $year = $defaultYear;
            }
        }
        $year = (int)$year;

        // Contadores
        $totalEstudiantes = Estudiante::where('estado', true)->count();
        $totalSecciones = Seccion::where('estado', true)->count();

        // Estadísticas de Asistencia del Año Activo (1 sola consulta en vez de 5)
        $stats = Asistencia::whereYear('fecha', $year)
            ->whereHas('estudiante', function($q) {
                $q->where('estado', true);
            })
            ->selectRaw("
                count(*) as total,
                sum(case when estado_asistencia in ('Presente','P') then 1 else 0 end) as presentes,
                sum(case when estado_asistencia in ('Ausente','A') then 1 else 0 end) as ausentes,
                sum(case when estado_asistencia in ('Tarde','T','Tardía','Tardanza') then 1 else 0 end) as tardias,
                sum(case when estado_asistencia in ('Justificada','J') then 1 else 0 end) as justificados
            ")
            ->first();

        $totalAsistencias = (int) $stats->total;
        $presentes = (int) $stats->presentes;
        $ausentes = (int) $stats->ausentes;
        $tardias = (int) $stats->tardias;
        $justificados = (int) $stats->justificados;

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
            ->whereHas('estudiante', function($q) {
                $q->where('estado', true);
            })
            ->groupBy('id_estudiante')
            ->havingRaw('count(*) >= 1')
            ->with('estudiante')
            ->get();

        return view('dashboard', compact(
            'year',
            'yearsList',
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