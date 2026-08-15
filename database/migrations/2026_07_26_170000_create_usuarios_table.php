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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre_usuario', 100)->unique();
            $table->string('correo', 150)->unique();
            $table->string('cedula', 20)->unique();
            $table->string('contrasena', 255);
            $table->unsignedBigInteger('id_rol');
            $table->string('telefono', 20)->nullable();
            $table->boolean('estado')->default(true);
            $table->foreign('id_rol')->references('id_rol')->on('rol')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
