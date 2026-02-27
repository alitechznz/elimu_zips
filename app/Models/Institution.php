<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Sector;




class Institution extends Model
{
    use HasFactory;
    use Loggable;

    protected $guarded = false;

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function sectors()
    {
        return $this->belongsToMany(Sector::class, 'institution_sector')
            ->withTimestamps();
    }

    protected static function boot()
    {
        parent::boot();

        if (auth()->check()) {
            static::creating(function ($model) {
                $model->created_by = auth()->user()->id;
            });
        }
    }
}
