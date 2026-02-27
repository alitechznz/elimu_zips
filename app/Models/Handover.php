<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Handover extends Model
{
    use HasFactory;
    use Loggable;

    protected $guarded = false;

    public function assignedBy()
    {
        return $this->belongsTo(User::class);
    }


    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }



    protected static function boot()
    {
        parent::boot();
        // if (auth()->check()) {
        //     static::creating(function ($model) {
        //         $model->assigned_by = auth()->user()->id;
        //     });
        // }

        if (auth()->check()) {
            static::creating(function ($model) {
                $model->created_by = auth()->user()->id;
            });
        }
        
    }
}
