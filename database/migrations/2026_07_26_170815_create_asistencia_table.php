<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asistencia', function (Blueprint $table) {
            $table->id('id_asistencia');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_asignacion');
            $table->unsignedBigInteger('id_leccion');
            $table->date('fecha');
            $table->string('estado_asistencia', 30);
            $table->string('observacion', 500)->nullable();
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes')->onDelete('cascade');
            $table->foreign('id_asignacion')->references('id_asignacion')->on('asignacion_docente')->onDelete('cascade');
            $table->foreign('id_leccion')->references('id_leccion')->on('leccion')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencia');
    }
};
