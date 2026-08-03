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
        Schema::create('leccion', function (Blueprint $table) {
            $table->id('id_leccion');
            $table->unsignedBigInteger('id_asignacion_docente');
            $table->string('dia', 20);
            $table->integer('numero');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->boolean('estado')->default(true);
            $table->foreign('id_asignacion_docente')->references('id_asignacion')->on('asignacion_docente')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leccion');
    }
};
