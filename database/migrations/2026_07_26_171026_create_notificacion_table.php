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
        Schema::create('notificacion', function (Blueprint $table) {
            $table->id('id_notificacion');
            $table->unsignedBigInteger('id_asistencia');
            $table->unsignedBigInteger('id_encargado');
            $table->string('tipo_notificacion', 100);
            $table->string('medio', 100);
            $table->string('destinatario', 200);
            $table->text('mensaje');
            $table->timestamp('fecha_envio')->useCurrent();
            $table->string('estado_envio', 100);
            $table->foreign('id_asistencia')->references('id_asistencia')->on('asistencia')->onDelete('cascade');
            $table->foreign('id_encargado')->references('id_encargado')->on('encargados')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacion');
    }
};
