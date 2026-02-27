<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MpProject extends Model
{
    protected $table = 'mp_projects';

    protected $fillable = [
        'member_type',
        'project_title',
        'constituency',
        'amount',
        'currency',
        'status',
        'description',
        'created_by',
    ];
}
