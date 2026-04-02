<?php

namespace App\Models;

use App\Models\Role;
use App\Models\Tenant;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasTenant;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasTenant;

    protected $table = 'usuarios';

    public const CREATED_AT = 'creado_en';
    public const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'nombres',
        'apellidos',
        'email',
        'telefono',
        'password',
        'rol_id',
        'activo',
        'ultimo_acceso',
        'tenant_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verificado_en' => 'datetime',
            'password' => 'hashed',
            'ultimo_acceso' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    /**
     * Relación con el Rol.
     * Importante: Usamos withoutGlobalScopes para que el usuario pueda
     * leer su rol asignado incluso si el rol se creó en otra escuela (Escenario Admin Global).
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'rol_id')->withoutGlobalScopes();
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
