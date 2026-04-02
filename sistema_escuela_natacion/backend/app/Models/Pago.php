<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasTenant;

class Pago extends Model
{
    use HasTenant;
    protected $table = 'pagos';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = null;

    protected $fillable = [
        'inscripcion_id',
        'recepcionista_id',
        'monto_total',
        'monto_pagado',
        'fecha_pago',
        'metodo_pago',
        'estado_pago',
        'numero_recibo',
    ];

    protected $casts = [
        'fecha_pago' => 'datetime',
        'monto_total' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
    ];

    public function inscripcion(): BelongsTo
    {
        return $this->belongsTo(Inscripcion::class, 'inscripcion_id');
    }

    public function recepcionista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recepcionista_id');
    }
}
