<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarioClase extends Model
{
    // Eliminamos HasTenant porque la tabla no tiene la columna tenant_id
    // La seguridad se mantiene a través de la relación con la inscripción.

    protected $table = 'calendario_clases';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = null;

    protected $fillable = [
        'inscripcion_id',
        'fecha_clase',
        'estado',
        'asistencia_id',
        'observacion',
    ];

    protected $casts = [
        'fecha_clase' => 'date',
    ];

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class, 'inscripcion_id');
    }
}
