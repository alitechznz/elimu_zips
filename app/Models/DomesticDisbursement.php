<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ImplementationPlanLine;

class DomesticDisbursement extends Model
{


    protected $fillable = [
    'concept_note_id',
    'implementation_plan_line_id',
    'actual_date',
    'installment_type',
    'amount',
    'percent_of_total',
    'disbursement_status',
    'certificate_number',
    'eoffice_reference_number',
    'disbursement_condition',
    'eoffice_attachment_available',
    'verification_status',
    'remarks',
    'created_by',
];

    public function planLine()
    {
        return $this->belongsTo(ImplementationPlanLine::class, 'implementation_plan_line_id');
    }

    protected $casts = [
        'actual_date' => 'date',
        'eoffice_attachment_available' => 'boolean',
    ];

    public function conceptNote()
    {
        return $this->belongsTo(ConceptNote::class, 'concept_note_id');
    }
}
