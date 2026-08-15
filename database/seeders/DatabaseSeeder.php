<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\Rol;
use App\Models\Usuario;
use App\Models\PeriodoLectivo;
use App\Models\Seccion;
use App\Models\Materia;
use App\Models\Estudiante;
use App\Models\MatriculaEstudiante;
use App\Models\AsignacionDocente;
use App\Models\Leccion;
use App\Models\Asistencia;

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

        // 3. Insertar Usuarios
        $admin = Usuario::create([
            'nombre_usuario' => 'admin',
            'nombre' => 'Administrador Principal',
            'correo' => 'admin@nicolasaguilar.ed.cr',
            'cedula' => '1-1111-1111',
            'contrasena' => Hash::make('123'),
            'id_rol' => $adminRol->id_rol,
            'telefono' => '8888-8888',
            'estado' => true,
        ]);

        $carlos = Usuario::create([
            'nombre_usuario' => 'profesor',
            'nombre' => 'Carlos Mora Alfaro',
            'correo' => 'carlos.mora@nicolasaguilar.ed.cr',
            'cedula' => '2-2222-2222',
            'contrasena' => Hash::make('123'),
            'id_rol' => $profesorRol->id_rol,
            'telefono' => '7777-7777',
            'estado' => true,
        ]);

        $luisa = Usuario::create([
            'nombre_usuario' => 'luisa',
            'nombre' => 'Luisa Porras Vega',
            'correo' => 'luisa.porras@nicolasaguilar.ed.cr',
            'cedula' => '4-4444-4444',
            'contrasena' => Hash::make('123'),
            'id_rol' => $profesorRol->id_rol,
            'telefono' => '8899-7766',
            'estado' => true,
        ]);

        $juan = Usuario::create([
            'nombre_usuario' => 'juan',
            'nombre' => 'Juan Pérez Solano',
            'correo' => 'juan.perez@nicolasaguilar.ed.cr',
            'cedula' => '5-5555-5555',
            'contrasena' => Hash::make('123'),
            'id_rol' => $profesorRol->id_rol,
            'telefono' => '8833-2211',
            'estado' => true,
        ]);

        $orientador = Usuario::create([
            'nombre_usuario' => 'guia',
            'nombre' => 'Ana Rojas Castro',
            'correo' => 'ana.rojas@nicolasaguilar.ed.cr',
            'cedula' => '3-3333-3333',
            'contrasena' => Hash::make('123'),
            'id_rol' => $orientacionRol->id_rol,
            'telefono' => '6666-6666',
            'estado' => true,
        ]);

        // 4. Insertar Períodos Lectivos (Ciclo 2026 activo para coincidir con el año calendario actual)
        $periodoActivo = PeriodoLectivo::create([
            'anio' => 2026,
            'nombre_periodo' => 'I Semestre 2026',
            'estado' => true,
        ]);

        $periodoInactivo = PeriodoLectivo::create([
            'anio' => 2026,
            'nombre_periodo' => 'II Semestre 2026',
            'estado' => false,
        ]);

        // 5. Insertar Secciones para el año 2026
        $seccion71 = Seccion::create([
            'nombre_seccion' => '7-1',
            'nivel' => 'Séptimo',
            'guia_encargado' => 'Luisa Porras Vega',
            'anio_lectivo' => 2026,
            'estado' => true,
        ]);

        $seccion81 = Seccion::create([
            'nombre_seccion' => '8-1',
            'nivel' => 'Octavo',
            'guia_encargado' => 'Carlos Mora Alfaro',
            'anio_lectivo' => 2026,
            'estado' => true,
        ]);

        $seccion91 = Seccion::create([
            'nombre_seccion' => '9-1',
            'nivel' => 'Noveno',
            'guia_encargado' => 'Sin asignar',
            'anio_lectivo' => 2026,
            'estado' => true,
        ]);

        $seccion101 = Seccion::create([
            'nombre_seccion' => '10-1',
            'nivel' => 'Décimo',
            'guia_encargado' => 'Sin asignar',
            'anio_lectivo' => 2026,
            'estado' => true,
        ]);

        // 6. Insertar Materias
        $mat = Materia::create(['nombre' => 'Matemáticas', 'area_academica' => 'Ciencias Exactas', 'codigo' => 'MAT-101', 'estado' => true]);
        $cien = Materia::create(['nombre' => 'Ciencias', 'area_academica' => 'Ciencias', 'codigo' => 'CIEN-101', 'estado' => true]);
        $esp = Materia::create(['nombre' => 'Español', 'area_academica' => 'Letras', 'codigo' => 'ESP-101', 'estado' => true]);
        $ing = Materia::create(['nombre' => 'Inglés', 'area_academica' => 'Letras', 'codigo' => 'ING-101', 'estado' => true]);
        $soc = Materia::create(['nombre' => 'Estudios Sociales', 'area_academica' => 'Ciencias Sociales', 'codigo' => 'SOC-101', 'estado' => true]);

        // 7. Insertar Estudiantes
        $estudiantesData = [
            // Sección 7-1
            ['nombre' => 'Sofía', 'apellido' => 'Rodríguez Castro', 'cedula' => '1-0001-0001', 'seccion' => $seccion71],
            ['nombre' => 'Mateo', 'apellido' => 'Fernández Mora', 'cedula' => '1-0001-0002', 'seccion' => $seccion71],
            ['nombre' => 'Valentina', 'apellido' => 'Vargas Solano', 'cedula' => '1-0001-0003', 'seccion' => $seccion71],
            ['nombre' => 'Lucas', 'apellido' => 'Gómez Díaz', 'cedula' => '1-0001-0004', 'seccion' => $seccion71],
            ['nombre' => 'Emma', 'apellido' => 'Jiménez Ruiz', 'cedula' => '1-0001-0005', 'seccion' => $seccion71],
            ['nombre' => 'Samuel', 'apellido' => 'Soto Herrera', 'cedula' => '1-0001-0006', 'seccion' => $seccion71],
            // Sección 8-1
            ['nombre' => 'Daniel', 'apellido' => 'Quirós Rojas', 'cedula' => '1-0001-0007', 'seccion' => $seccion81],
            ['nombre' => 'María', 'apellido' => 'Quesada Chaves', 'cedula' => '1-0001-0008', 'seccion' => $seccion81],
            ['nombre' => 'Alejandro', 'apellido' => 'Araya Valverde', 'cedula' => '1-0001-0009', 'seccion' => $seccion81],
            ['nombre' => 'Valeria', 'apellido' => 'Marín Alpízar', 'cedula' => '1-0001-0010', 'seccion' => $seccion81],
        ];

        $estudiantesEnrolados = [];
        foreach ($estudiantesData as $data) {
            $est = Estudiante::create([
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'cedula' => $data['cedula'],
                'fecha_nacimiento' => '2008-05-15',
                'telefono' => '8888-9999',
                'direccion' => 'San José, Costa Rica',
                'estado' => true,
            ]);

            // Matricular estudiante
            MatriculaEstudiante::create([
                'id_estudiante' => $est->id_estudiante,
                'id_seccion' => $data['seccion']->id_seccion,
                'id_periodo' => $periodoActivo->id_periodo,
                'fecha_matricula' => now(),
            ]);

            $estudiantesEnrolados[$data['cedula']] = $est;
        }

        // 8. Crear Asignaciones Docentes
        // Carlos Mora enseña Matemáticas y Ciencias en 7-1, y Matemáticas en 8-1
        $asigCarlosMat71 = AsignacionDocente::create([
            'id_usuario' => $carlos->id_usuario,
            'id_materia' => $mat->id_materia,
            'id_seccion' => $seccion71->id_seccion,
            'id_periodo' => $periodoActivo->id_periodo,
            'estado' => true,
        ]);

        $asigCarlosCien71 = AsignacionDocente::create([
            'id_usuario' => $carlos->id_usuario,
            'id_materia' => $cien->id_materia,
            'id_seccion' => $seccion71->id_seccion,
            'id_periodo' => $periodoActivo->id_periodo,
            'estado' => true,
        ]);

        $asigCarlosMat81 = AsignacionDocente::create([
            'id_usuario' => $carlos->id_usuario,
            'id_materia' => $mat->id_materia,
            'id_seccion' => $seccion81->id_seccion,
            'id_periodo' => $periodoActivo->id_periodo,
            'estado' => true,
        ]);

        // Luisa Porras enseña Español en 7-1 y Español en 8-1
        $asigLuisaEsp71 = AsignacionDocente::create([
            'id_usuario' => $luisa->id_usuario,
            'id_materia' => $esp->id_materia,
            'id_seccion' => $seccion71->id_seccion,
            'id_periodo' => $periodoActivo->id_periodo,
            'estado' => true,
        ]);

        $asigLuisaEsp81 = AsignacionDocente::create([
            'id_usuario' => $luisa->id_usuario,
            'id_materia' => $esp->id_materia,
            'id_seccion' => $seccion81->id_seccion,
            'id_periodo' => $periodoActivo->id_periodo,
            'estado' => true,
        ]);

        // 9. Crear Lecciones por defecto
        $lecciones = [
            $asigCarlosMat71,
            $asigCarlosCien71,
            $asigCarlosMat81,
            $asigLuisaEsp71,
            $asigLuisaEsp81
        ];

        $leccionesCreadas = [];
        foreach ($lecciones as $asig) {
            $lec = Leccion::create([
                'id_asignacion_docente' => $asig->id_asignacion,
                'dia' => 'Lunes',
                'numero' => 1,
                'hora_inicio' => '07:00:00',
                'hora_fin' => '08:00:00',
                'estado' => true
            ]);
            $leccionesCreadas[$asig->id_asignacion] = $lec;
        }

        // 10. Registrar Historial de Asistencias (Año 2026)
        // Usamos fechas del año calendario actual para que aparezca en el Dashboard de 2026
        $hoy = date('Y-m-d');
        $hace2Dias = date('Y-m-d', strtotime('-2 days'));
        $hace4Dias = date('Y-m-d', strtotime('-4 days'));

        // Carlos - Matemáticas en 7-1: Día Hace 4 Días (Todos presentes)
        foreach ($estudiantesData as $data) {
            if ($data['seccion']->nombre_seccion == '7-1') {
                $est = $estudiantesEnrolados[$data['cedula']];
                Asistencia::create([
                    'id_estudiante' => $est->id_estudiante,
                    'id_asignacion' => $asigCarlosMat71->id_asignacion,
                    'id_leccion' => $leccionesCreadas[$asigCarlosMat71->id_asignacion]->id_leccion,
                    'fecha' => $hace4Dias,
                    'estado_asistencia' => 'Presente',
                ]);
            }
        }

        // Carlos - Matemáticas en 7-1: Día Hace 2 Días (Sofía Ausente, Valentina Tarde)
        foreach ($estudiantesData as $data) {
            if ($data['seccion']->nombre_seccion == '7-1') {
                $est = $estudiantesEnrolados[$data['cedula']];
                $estado = 'Presente';
                if ($est->cedula == '1-0001-0001') {
                    $estado = 'Ausente'; // 1ª Ausencia de Sofía
                } elseif ($est->cedula == '1-0001-0003') {
                    $estado = 'Tarde';
                }

                Asistencia::create([
                    'id_estudiante' => $est->id_estudiante,
                    'id_asignacion' => $asigCarlosMat71->id_asignacion,
                    'id_leccion' => $leccionesCreadas[$asigCarlosMat71->id_asignacion]->id_leccion,
                    'fecha' => $hace2Dias,
                    'estado_asistencia' => $estado,
                ]);
            }
        }

        // Carlos - Matemáticas en 7-1: Hoy (Sofía Ausente, Lucas Ausente)
        foreach ($estudiantesData as $data) {
            if ($data['seccion']->nombre_seccion == '7-1') {
                $est = $estudiantesEnrolados[$data['cedula']];
                $estado = 'Presente';
                if ($est->cedula == '1-0001-0001') {
                    $estado = 'Ausente'; // 2ª Ausencia de Sofía
                } elseif ($est->cedula == '1-0001-0004') {
                    $estado = 'Ausente';
                }

                Asistencia::create([
                    'id_estudiante' => $est->id_estudiante,
                    'id_asignacion' => $asigCarlosMat71->id_asignacion,
                    'id_leccion' => $leccionesCreadas[$asigCarlosMat71->id_asignacion]->id_leccion,
                    'fecha' => $hoy,
                    'estado_asistencia' => $estado,
                ]);
            }
        }

        // Luisa - Español en 7-1: Día Hace 2 Días (Sofía Ausente - 3ª Ausencia)
        foreach ($estudiantesData as $data) {
            if ($data['seccion']->nombre_seccion == '7-1') {
                $est = $estudiantesEnrolados[$data['cedula']];
                $estado = 'Presente';
                if ($est->cedula == '1-0001-0001') {
                    $estado = 'Ausente'; // 3ª Ausencia de Sofía -> Esto activa la alerta crítica!
                }

                Asistencia::create([
                    'id_estudiante' => $est->id_estudiante,
                    'id_asignacion' => $asigLuisaEsp71->id_asignacion,
                    'id_leccion' => $leccionesCreadas[$asigLuisaEsp71->id_asignacion]->id_leccion,
                    'fecha' => $hace2Dias,
                    'estado_asistencia' => $estado,
                ]);
            }
        }

        // Carlos - Matemáticas en 8-1: Hoy (Un justificado y un tarde)
        foreach ($estudiantesData as $data) {
            if ($data['seccion']->nombre_seccion == '8-1') {
                $est = $estudiantesEnrolados[$data['cedula']];
                $estado = 'Presente';
                $obs = null;
                if ($est->cedula == '1-0001-0007') {
                    $estado = 'Justificada';
                    $obs = '[salud] Cita odontológica con justificante médico';
                } elseif ($est->cedula == '1-0001-0008') {
                    $estado = 'Tarde';
                }

                Asistencia::create([
                    'id_estudiante' => $est->id_estudiante,
                    'id_asignacion' => $asigCarlosMat81->id_asignacion,
                    'id_leccion' => $leccionesCreadas[$asigCarlosMat81->id_asignacion]->id_leccion,
                    'fecha' => $hoy,
                    'estado_asistencia' => $estado,
                    'observacion' => $obs,
                ]);
            }
        }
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
            DB::statement('SET CONSTRAINTS ALL DEFERRED'); // o deshabilitar triggers
            // Para simplificar en Postgres si hay permisos de superusuario:
            // DB::statement('ALTER TABLE asistencia DISABLE TRIGGER ALL');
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
