<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\PeriodoLectivo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    /**
     * Verificar que solo el Administrador pueda acceder a la gestión de usuarios.
     */
    private function checkPermission()
    {
        if (Auth::user()->id_rol != 1) {
            abort(403, 'Acceso no autorizado');
        }
    }

    public function index(Request $request)
    {
        $this->checkPermission();

        $query = Usuario::with('rol');

        // Buscar por login (nombre_usuario), nombre completo, cédula o correo
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre_usuario', 'like', "%{$search}%")
                  ->orWhere('nombre', 'like', "%{$search}%")
                  ->orWhere('cedula', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        $usuarios = $query->orderBy('nombre_usuario')->get();
        $roles = Rol::all();
        $activePeriod = PeriodoLectivo::where('estado', true)->first();

        return view('usuarios.index', compact('usuarios', 'roles', 'activePeriod'));
    }

    public function store(Request $request)
    {
        $this->checkPermission();

        $request->validate([
            'cedula' => 'required|string|regex:/^[0-9\-]+$/|unique:usuarios,cedula',
            'nombre_usuario' => 'required|string|max:100|unique:usuarios,nombre_usuario',
            'nombre' => 'required|string|max:150',
            'correo' => 'required|email|unique:usuarios,correo',
            'id_rol' => 'required|exists:rol,id_rol',
            'contrasena' => 'required|string|min:3',
            'telefono' => 'nullable|string|regex:/^[0-9\-]+$/|max:20',
        ]);

        Usuario::create([
            'cedula' => trim($request->cedula),
            'nombre_usuario' => trim($request->nombre_usuario),
            'nombre' => trim($request->nombre),
            'correo' => trim($request->correo),
            'telefono' => $request->telefono ? trim($request->telefono) : null,
            'contrasena' => Hash::make($request->contrasena),
            'id_rol' => $request->id_rol,
            'estado' => true,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario registrado con éxito.');
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission();

        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'cedula' => 'required|string|regex:/^[0-9\-]+$/|unique:usuarios,cedula,' . $id . ',id_usuario',
            'nombre_usuario' => 'required|string|max:100|unique:usuarios,nombre_usuario,' . $id . ',id_usuario',
            'nombre' => 'required|string|max:150',
            'correo' => 'required|email|unique:usuarios,correo,' . $id . ',id_usuario',
            'id_rol' => 'required|exists:rol,id_rol',
            'contrasena' => 'nullable|string|min:3',
            'telefono' => 'nullable|string|regex:/^[0-9\-]+$/|max:20',
        ]);

        $data = [
            'cedula' => trim($request->cedula),
            'nombre_usuario' => trim($request->nombre_usuario),
            'nombre' => trim($request->nombre),
            'correo' => trim($request->correo),
            'telefono' => $request->telefono ? trim($request->telefono) : null,
            'id_rol' => $request->id_rol,
            'estado' => $request->has('estado') ? true : false,
        ];

        if ($request->filled('contrasena')) {
            $data['contrasena'] = Hash::make($request->contrasena);
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado con éxito.');
    }

    public function deactivate($id)
    {
        $this->checkPermission();

        // Evitar que el administrador se desactive a sí mismo
        if (Auth::user()->id_usuario == $id) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes desactivar tu propio usuario.');
        }

        $usuario = Usuario::findOrFail($id);
        $usuario->update(['estado' => false]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario desactivado con éxito.');
    }
}
