<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\Rol;
use App\Models\Usuario;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Desactivar restricciones de claves foráneas temporalmente para limpieza segura
        SchemaDisableFK::disable();

        // 1. Limpiar todas las tablas
        DB::table('asistencia')->truncate();
        DB::table('leccion')->truncate();
        DB::table('asignacion_docente')->truncate();
        DB::table('matricula_estudiante')->truncate();
        DB::table('estudiantes')->truncate();
        DB::table('materias')->truncate();
        DB::table('secciones')->truncate();
        DB::table('periodo_lectivo')->truncate();
        DB::table('usuarios')->truncate();
        DB::table('rol')->truncate();

        SchemaDisableFK::enable();

        // 2. Insertar Roles
        $adminRol = Rol::create(['id_rol' => 1, 'nombre_rol' => 'Administrador']);
        $profesorRol = Rol::create(['id_rol' => 2, 'nombre_rol' => 'Profesor']);
        $orientacionRol = Rol::create(['id_rol' => 3, 'nombre_rol' => 'Orientación']);

        // 3. Insertar Único Usuario Administrador
        Usuario::create([
            'nombre_usuario' => 'admin',
            'nombre' => 'Administrador Principal',
            'correo' => 'admin@nicolasaguilar.ed.cr',
            'cedula' => '1-1111-1111',
            'contrasena' => Hash::make('123'),
            'id_rol' => $adminRol->id_rol,
            'telefono' => '8888-8888',
            'estado' => true,
        ]);
    }
}

/**
 * Clase auxiliar para desactivar y activar restricciones de clave foránea según el motor
 */
class SchemaDisableFK
{
    public static function disable()
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        } elseif ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        } elseif ($driver === 'pgsql') {
            DB::statement('SET CONSTRAINTS ALL DEFERRED');
        }
    }

    public static function enable()
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON');
        } elseif ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }
    }
}
