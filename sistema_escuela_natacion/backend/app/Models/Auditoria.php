<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Auditoria extends Model
{
    use HasTenant;
    protected $table = 'auditoria';

    public const CREATED_AT = 'fecha_hora';
    public const UPDATED_AT = null;

    protected $fillable = [
        'usuario_id',
        'accion',
        'tabla_afectada',
        'registro_id',
        'ip_address',
    ];
}
