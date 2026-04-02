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
        Schema::create('modulos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120)->index();
            $table->text('descripcion')->nullable();
            $table->unsignedSmallInteger('total_clases')->default(20);
            $table->unsignedTinyInteger('clases_por_semana')->default(5);
            $table->unsignedTinyInteger('semanas')->default(4);
            $table->unsignedSmallInteger('duracion_minutos')->default(60);
            $table->decimal('precio', 10, 2)->default(0);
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
        Schema::dropIfExists('modulos');
    }
};
