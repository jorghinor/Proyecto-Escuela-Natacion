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
        DB::unprepared('DROP TRIGGER IF EXISTS tr_descontar_clase');
        DB::unprepared(<<<SQL
            CREATE TRIGGER tr_descontar_clase
            AFTER INSERT ON asistencias
            FOR EACH ROW
            BEGIN
                IF NEW.asistio = TRUE THEN
                    UPDATE inscripciones
                    SET clases_restantes = clases_restantes - 1
                    WHERE id = NEW.inscripcion_id AND clases_restantes > 0;
                END IF;
            END
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS tr_descontar_clase');
    }
};
