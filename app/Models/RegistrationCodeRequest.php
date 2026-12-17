<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationCodeRequest extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'work_email',
        'company_code',
        'status',
        'issued_at',
        'registered_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'registered_at' => 'datetime',
    ];
}
