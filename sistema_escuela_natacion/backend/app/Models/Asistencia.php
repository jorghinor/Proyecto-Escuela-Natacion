<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Asistencia extends Model
{
    use HasTenant;
    protected $table = 'asistencias';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = null;

    protected $fillable = [
        'inscripcion_id',
        'fecha',
        'asistio',
        'observacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'asistio' => 'boolean',
    ];

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class, 'inscripcion_id');
    }
}
