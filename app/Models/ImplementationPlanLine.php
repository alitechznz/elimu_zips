<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImplementationPlanLine extends Model
{
    protected $fillable = [
        'implementation_plan_id','concept_note_id',
        'proposal_outcome_id','proposal_output_id','proposal_activity_id',
        'proposal_indicator_id','proposal_indicator_target_id',
        'proposal_baseline','proposal_target','proposal_target_unit','proposal_target_year',
        'planned_year','frequency','period',
        'implementation_target','actual_value','balance_value',
        'remarks','created_by'
    ];
}
