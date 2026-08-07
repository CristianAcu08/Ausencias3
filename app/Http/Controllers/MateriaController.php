<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materia;
use App\Models\PeriodoLectivo;

class MateriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Materia::where('estado', true);

        // Buscar por nombre, codigo o area_academica
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhere('area_academica', 'like', "%{$search}%");
            });
        }

        $materias = $query->orderBy('nombre')->get();
        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        return view('materias.index', compact('materias', 'activePeriod'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'area_academica' => 'required|string|max:100',
            'codigo' => 'required|string|max:20|unique:materias,codigo',
        ]);

        Materia::create([
            'nombre' => trim($request->nombre),
            'area_academica' => trim($request->area_academica),
            'codigo' => strtoupper(trim($request->codigo)),
            'estado' => $request->has('estado') ? true : false,
        ]);

        return redirect()->route('materias.index')->with('success', 'Materia creada con éxito.');
    }

    public function update(Request $request, $id)
    {
        $materia = Materia::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:150',
            'area_academica' => 'required|string|max:100',
            'codigo' => 'required|string|max:20|unique:materias,codigo,' . $id . ',id_materia',
        ]);

        $materia->update([
            'nombre' => trim($request->nombre),
            'area_academica' => trim($request->area_academica),
            'codigo' => strtoupper(trim($request->codigo)),
            'estado' => $request->has('estado') ? true : false,
        ]);

        return redirect()->route('materias.index')->with('success', 'Materia actualizada con éxito.');
    }

    public function deactivate($id)
    {
        $materia = Materia::findOrFail($id);
        $materia->update(['estado' => false]);
        return redirect()->route('materias.index')->with('success', 'Materia desactivada con éxito.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'materias' => 'required|array',
            'materias.*.codigo' => 'required|string',
            'materias.*.nombre' => 'required|string',
            'materias.*.area' => 'required|string',
        ]);

        $count = 0;
        foreach ($request->materias as $row) {
            $codigo = strtoupper(trim($row['codigo']));
            $nombre = trim($row['nombre']);
            $area = trim($row['area']);

            Materia::updateOrCreate([
                'codigo' => $codigo
            ], [
                'nombre' => $nombre,
                'area_academica' => $area,
                'estado' => true
            ]);

            $count++;
        }

        return response()->json(['success' => true, 'count' => $count]);
    }
}
