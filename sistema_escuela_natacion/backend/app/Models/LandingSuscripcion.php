<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSuscripcion extends Model
{
    protected $table = 'landing_suscripciones';

    protected $fillable = [
        'email'
    ];
}
