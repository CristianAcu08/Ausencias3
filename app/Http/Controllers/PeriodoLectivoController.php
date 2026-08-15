<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PeriodoLectivo;
use Illuminate\Support\Facades\Auth;

class PeriodoLectivoController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->id_rol != 1) {
            abort(403, 'Acceso no autorizado.');
        }

        $query = PeriodoLectivo::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre_periodo', 'like', "%{$search}%")
                  ->orWhere('anio', 'like', "%{$search}%");
            });
        }

        $periodos = $query->orderBy('anio', 'desc')->orderBy('nombre_periodo')->get();
        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        return view('periodos.index', compact('periodos', 'activePeriod'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->id_rol != 1) {
            abort(403, 'Acceso no autorizado.');
        }

        $request->validate([
            'anio' => 'required|integer|min:2000|max:2100',
            'nombre_periodo' => 'required|string|max:150|unique:periodo_lectivo,nombre_periodo',
        ]);

        $estado = $request->has('estado') ? true : false;

        if ($estado) {
            PeriodoLectivo::where('estado', true)->update(['estado' => false]);
        }

        PeriodoLectivo::create([
            'anio' => (int)$request->anio,
            'nombre_periodo' => trim($request->nombre_periodo),
            'estado' => $estado,
        ]);

        return redirect()->route('periodos.index')->with('success', 'Año lectivo creado con éxito.');
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->id_rol != 1) {
            abort(403, 'Acceso no autorizado.');
        }

        $periodo = PeriodoLectivo::findOrFail($id);

        $request->validate([
            'anio' => 'required|integer|min:2000|max:2100',
            'nombre_periodo' => 'required|string|max:150|unique:periodo_lectivo,nombre_periodo,' . $id . ',id_periodo',
        ]);

        $estado = $request->has('estado') ? true : false;

        if ($estado && !$periodo->estado) {
            PeriodoLectivo::where('estado', true)->update(['estado' => false]);
        }

        $periodo->update([
            'anio' => (int)$request->anio,
            'nombre_periodo' => trim($request->nombre_periodo),
            'estado' => $estado,
        ]);

        return redirect()->route('periodos.index')->with('success', 'Año lectivo actualizado con éxito.');
    }

    public function activate($id)
    {
        if (Auth::user()->id_rol != 1) {
            abort(403, 'Acceso no autorizado.');
        }

        PeriodoLectivo::where('estado', true)->update(['estado' => false]);

        $periodo = PeriodoLectivo::findOrFail($id);
        $periodo->update(['estado' => true]);

        return redirect()->route('periodos.index')->with('success', 'Año lectivo "' . $periodo->nombre_periodo . '" activado con éxito.');
    }

    public function deactivate($id)
    {
        if (Auth::user()->id_rol != 1) {
            abort(403, 'Acceso no autorizado.');
        }

        $periodo = PeriodoLectivo::findOrFail($id);
        $periodo->update(['estado' => false]);

        return redirect()->route('periodos.index')->with('success', 'Año lectivo "' . $periodo->nombre_periodo . '" desactivado con éxito.');
    }
}
