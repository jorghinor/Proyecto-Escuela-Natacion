<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Role extends Model
{
    use HasTenant;

    protected $fillable = [
        'nombre',
        'descripcion',
        'tenant_id',
    ];

    // Indicamos a Laravel los nombres correctos de las columnas de fecha
    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';
}
