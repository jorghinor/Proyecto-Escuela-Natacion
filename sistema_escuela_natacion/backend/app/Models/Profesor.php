<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Profesor extends Model
{
    use HasTenant;
    protected $table = 'profesores';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'codigo',
        'nombres',
        'apellidos',
        'telefono',
        'email',
        'especialidad',
        'fecha_ingreso',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'fecha_ingreso' => 'date',
        'activo' => 'boolean',
    ];
}
