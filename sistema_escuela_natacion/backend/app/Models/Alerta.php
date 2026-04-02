<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Alerta extends Model
{
    use HasTenant;
    protected $table = 'alertas';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'tipo',
        'severidad',
        'mensaje',
        'alumno_id',
        'inscripcion_id',
        'resuelta',
    ];

    protected $casts = [
        'resuelta' => 'boolean',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function inscripcion()
    {
        return $this->belongsTo(Inscripcion::class, 'inscripcion_id');
    }
}
