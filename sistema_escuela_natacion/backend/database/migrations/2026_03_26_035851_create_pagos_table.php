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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_id')->constrained('inscripciones')->restrictOnDelete();
            $table->foreignId('recepcionista_id')->constrained('usuarios')->restrictOnDelete();
            $table->decimal('monto_total', 10, 2);
            $table->decimal('monto_pagado', 10, 2);
            $table->dateTime('fecha_pago')->useCurrent();
            $table->enum('metodo_pago', ['Efectivo', 'Tarjeta', 'Transferencia']);
            $table->enum('estado_pago', ['Completado', 'Pendiente', 'Parcial']);
            $table->string('numero_recibo', 20)->unique()->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->index(['fecha_pago']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
