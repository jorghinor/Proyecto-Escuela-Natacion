<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Horario extends Model
{
    use HasTenant;
    protected $table = 'horarios';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'cupo_maximo',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];
}
