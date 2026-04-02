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
        Schema::create('horario_ayudante', function (Blueprint $table) {
            $table->id();
            $table->foreignId('horario_id')->constrained('horarios')->restrictOnDelete();
            $table->foreignId('ayudante_id')->constrained('ayudantes')->restrictOnDelete();
            $table->timestamp('creado_en')->useCurrent();
            $table->unique(['horario_id', 'ayudante_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horario_ayudante');
    }
};
