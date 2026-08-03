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
        Schema::create('justificacion', function (Blueprint $table) {
            $table->id('id_justificacion');
            $table->unsignedBigInteger('id_asistencia');
            $table->unsignedBigInteger('id_usuario');
            $table->string('motivo', 300);
            $table->string('tipo', 100);
            $table->string('documento_respaldo', 350)->nullable();
            $table->date('fecha_justificacion');
            $table->foreign('id_asistencia')->references('id_asistencia')->on('asistencia')->onDelete('cascade');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('justificacion');
    }
};
