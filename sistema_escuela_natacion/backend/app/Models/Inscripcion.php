<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Inscripcion extends Model
{
    use HasTenant;
    protected $table = 'inscripciones';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'alumno_id',
        'modulo_id',
        'horario_id',
        'profesor_id',
        'fecha_inicio',
        'fecha_fin',
        'clases_totales',
        'clases_restantes',
        'estado',
        'recepcionista_id',
        'observacion',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function modulo()
    {
        return $this->belongsTo(Modulo::class, 'modulo_id');
    }

    public function horario()
    {
        return $this->belongsTo(Horario::class, 'horario_id');
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    public function recepcionista()
    {
        return $this->belongsTo(User::class, 'recepcionista_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'inscripcion_id');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'inscripcion_id');
    }

    public function calendario()
    {
        return $this->hasMany(CalendarioClase::class, 'inscripcion_id');
    }
}
