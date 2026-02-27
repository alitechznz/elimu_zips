<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetTerm extends Model
{
    use HasFactory;
    use Loggable;

    protected $guarded = false;
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

}
