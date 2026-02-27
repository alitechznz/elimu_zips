<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImplementationPlan extends Model
{
    protected $fillable = ['concept_note_id','created_by','status'];

    public function lines()
    {
        return $this->hasMany(ImplementationPlanLine::class);
    }
}
