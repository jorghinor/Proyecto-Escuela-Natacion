<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(<<<SQL
            CREATE OR REPLACE VIEW vista_ocupacion_horarios AS
            SELECT
                h.id AS horario_id,
                h.hora_inicio,
                h.dia_semana,
                COUNT(i.id) AS total_alumnos,
                CASE
                    WHEN COUNT(i.id) <= 18 THEN 'Normal'
                    WHEN COUNT(i.id) BETWEEN 19 AND 24 THEN 'Alto'
                    ELSE 'Saturado'
                END AS estado_carga
            FROM horarios h
            LEFT JOIN inscripciones i ON h.id = i.horario_id AND i.estado = 'Activo'
            GROUP BY h.id
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vista_ocupacion_horarios');
    }
};
