<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImplementationDecision extends Model
{
    use HasFactory;
    use Loggable;

    protected $guarded = false;

    public function conceptNote()
    {
        return $this->belongsTo(ConceptNote::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    protected static function boot()
    {
        parent::boot();

        if (auth()->check()) {
            static::creating(function ($model) {
                $model->officer_id = auth()->user()->id;
            });
        }
    }
}
