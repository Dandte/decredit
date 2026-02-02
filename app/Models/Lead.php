<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'city',
        'message',
        'accepted_terms',
        'accepted_data_usage',
        'status',
        'notes',
        'source',
        'ip_address',
    ];

    protected $casts = [
        'accepted_terms' => 'boolean',
        'accepted_data_usage' => 'boolean',
    ];
}
