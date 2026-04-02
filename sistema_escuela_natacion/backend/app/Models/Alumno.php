<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Alumno extends Model
{
    use HasTenant;
    protected $table = 'alumnos';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'codigo',
        'nombres',
        'apellidos',
        'documento_identidad',
        'fecha_nacimiento',
        'edad',
        'sexo',
        'nivel',
        'telefono',
        'email',
        'direccion',
        'nombre_padre',
        'telefono_padre',
        'email_padre',
        'observaciones',
        'activo',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'activo' => 'boolean',
    ];

    public function inscripciones()
    {
        return $this->hasMany(Inscripcion::class, 'alumno_id');
    }
}
