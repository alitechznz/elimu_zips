<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreeningAppraisalQuestionScore extends Model
{
    use HasFactory;
    const ACTIVE = 1;
    const SUSPENDED = 2;

    public function getStatusLabelAttribute()
    {
        return $this->status == self::ACTIVE ? 'Active' : 'Suspended';
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status == self::ACTIVE ? 'bg-success' : 'bg-danger';
    }
    protected $guarded = false;

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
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
