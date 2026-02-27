<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiClient extends Model
{
    protected $table = 'api_clients';

    protected $fillable = [
        'client_id',
        'institution_code',
        'institution_name',
        'allowed_ips',
        'active',
    ];

    protected $casts = [
        'allowed_ips' => 'array',
        'active' => 'boolean',
    ];
}
