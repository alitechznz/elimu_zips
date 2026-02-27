<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMinistry extends Model
{
    use HasFactory;
    use Loggable;

    protected $table = 'user_sector';

    // If you are not using Laravel's timestamps, you can disable them
    public $timestamps = true;

    // Defining fillable attributes to guard against mass-assignment
    protected $fillable = ['id', 'ministry_id', 'user_id', 'created_by', 'status', 'created_at'];

    // public function usersDetails()
    // {
    //     return $this->belongsToMany(User::class, 'user_ministries', 'ministry_id', 'user_id')
    //                 ->withPivot('created_by', 'status', 'created_at')
    //                 ->withTimestamps();
    // }

    // public function ministriesDetails()
    // {
    //     return $this->belongsToMany(Ministry::class, 'user_ministries', 'user_id', 'ministry_id')
    //                 ->withPivot('created_by', 'status', 'created_at')
    //                 ->withTimestamps();
    // }


}
