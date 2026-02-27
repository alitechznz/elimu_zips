<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectProposalIndicatorTarget extends Model
{
    use HasFactory;
    use Loggable;

    protected $guarded = false;

    public function projectProposalIndicator() : BelongsTo
    {
        return $this->belongsTo(ProjectProposalIndicator::class);
    }

    public function conceptNote(): BelongsTo
    {
        return $this->belongsTo(ConceptNote::class);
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
