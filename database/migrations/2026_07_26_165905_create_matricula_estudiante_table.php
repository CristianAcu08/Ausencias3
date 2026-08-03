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
        Schema::create('matricula_estudiante', function (Blueprint $table) {
            $table->id('id_matricula');
            $table->unsignedBigInteger('id_estudiante');
            $table->unsignedBigInteger('id_seccion');
            $table->unsignedBigInteger('id_periodo');
            $table->date('fecha_matricula');
            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes')->onDelete('cascade');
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
        Schema::dropIfExists('matricula_estudiante');
    }
};
