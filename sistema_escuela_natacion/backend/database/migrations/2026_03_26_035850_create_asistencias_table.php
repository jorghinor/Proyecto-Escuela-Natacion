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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('inscripcion_id')->constrained('inscripciones')->restrictOnDelete();
            $table->date('fecha');
            $table->boolean('asistio')->default(false);
            $table->text('observacion')->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->unique(['inscripcion_id', 'fecha']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
