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
        Schema::create('asignacion_docente', function (Blueprint $table) {
            $table->id('id_asignacion');
            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_materia');
            $table->unsignedBigInteger('id_seccion');
            $table->unsignedBigInteger('id_periodo');
            $table->boolean('estado')->default(true);
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('id_materia')->references('id_materia')->on('materias')->onDelete('cascade');
            $table->foreign('id_seccion')->references('id_seccion')->on('secciones')->onDelete('cascade');
            $table->foreign('id_periodo')->references('id_periodo')->on('periodo_lectivo')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_docente');
    }
};
