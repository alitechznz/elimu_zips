<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImplementationPlanApproval extends Model
{
    protected $table = 'implementation_plan_approvals';

    protected $fillable = [
        'concept_note_id',
        'implementation_plan_id',
        'status',
        'submitted_by',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'review_comment',
        'eoffice_reference_no',
        'eoffice_letter_path',
        'eoffice_letter_original_name',
    ];
}
