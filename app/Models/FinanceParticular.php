<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinanceParticular extends Model
{
    use HasFactory;
    use Loggable;

    protected $fillable = [
        'name',
        'status',
    ];
}
