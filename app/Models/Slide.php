<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{

    use HasFactory;
    use Loggable;

    protected $fillable = ['image_path', 'status', 'uploaded_by'];
}
