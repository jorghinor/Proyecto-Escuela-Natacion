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
        Schema::create('calendario_clases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_id')->constrained('inscripciones')->restrictOnDelete();
            $table->date('fecha_clase');
            $table->enum('estado', ['Programada', 'Dictada', 'Cancelada'])->default('Programada');
            $table->unsignedBigInteger('asistencia_id')->nullable();
            $table->text('observacion')->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->unique(['inscripcion_id', 'fecha_clase']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendario_clases');
    }
};
