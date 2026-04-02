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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('documento_identidad', 30)->nullable()->index();
            $table->date('fecha_nacimiento')->nullable();
            $table->unsignedTinyInteger('edad')->nullable();
            $table->enum('sexo', ['Masculino', 'Femenino', 'Otro'])->nullable();
            $table->enum('nivel', ['Inicial', 'Intermedio', 'Avanzado'])->default('Inicial');
            $table->string('telefono', 30)->nullable();
            $table->string('email', 150)->nullable()->index();
            $table->string('direccion', 255)->nullable();
            $table->string('nombre_padre', 150)->nullable();
            $table->string('telefono_padre', 30)->nullable();
            $table->string('email_padre', 150)->nullable()->index();
            $table->text('observaciones')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->nullable()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
