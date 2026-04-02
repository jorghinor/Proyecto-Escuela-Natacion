<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'subdomain',
        'domain',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'timezone',
        'logo',
        'status',
        'settings',
        'trial_ends_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'trial_ends_at' => 'datetime',
    ];

    const STATUS_ACTIVE = 'active';
    const STATUS_SUSPENDED = 'suspended';
    const STATUS_INACTIVE = 'inactive';

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function getFullDomainAttribute(): string
    {
        if ($this->domain) {
            return $this->domain;
        }

        $baseUrl = config('app.url');
        $parsed = parse_url($baseUrl);
        $host = $parsed['host'] ?? 'localhost';

        if ($host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
            return $baseUrl;
        }

        return "https://{$this->subdomain}." . preg_replace('/^[^.]+\./', '', $host);
    }
}
