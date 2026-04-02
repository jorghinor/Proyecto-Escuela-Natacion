<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingContacto extends Model
{
    protected $table = 'landing_contactos';

    protected $fillable = [
        'name',
        'email',
        'message'
    ];
}
