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
        Schema::create('alertas', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['CargaHorario', 'Faltas', 'Pago', 'Modulo']);
            $table->enum('severidad', ['Baja', 'Media', 'Alta'])->default('Media');
            $table->string('mensaje', 255);
            $table->foreignId('alumno_id')->nullable()->constrained('alumnos')->restrictOnDelete();
            $table->foreignId('inscripcion_id')->nullable()->constrained('inscripciones')->restrictOnDelete();
            $table->boolean('resuelta')->default(false);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->nullable()->useCurrentOnUpdate();
            $table->index(['tipo', 'resuelta']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertas');
    }
};
