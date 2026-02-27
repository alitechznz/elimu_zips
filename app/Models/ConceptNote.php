<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\MinistryUser;
use App\Models\InstitutionUser;
use App\Models\DepartmentUser;
use App\Models\Ministry;
use App\Models\Institution;
use App\Models\Department;
use App\Models\DomesticDisbursement;
use App\Models\DecisionFlow;
use App\Scopes\InstitutionScope;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ConceptNote extends Model
{
    use HasFactory;
    use Loggable;

    // protected $guarded = false;
    protected $fillable = [
        'projectname',
        'shortname',
        'project_code',
        'sector_id',
        'startdate',
        'enddate',
        'description',
        'process_status',
        'createdby',
        'selected_plans',
        'organization_name',
    ];

    protected $casts = [
        'selected_plans' => 'array',
        'startdate' => 'datetime',
        'enddate' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Label mapping you provided
    public static function financialArrangementLabels(): array
    {
        return [
            'Investment' => 'Private Sector Investment',
            'PPP'        => 'Public-Private Partnership (PPP)',
            'NGO'        => 'Private Foundations (NGO)',
        ];
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'createdby');
    }
    public function sector()
    {
        return $this->belongsTo(Sector::class, 'sector_id');
    }
    public function explaination()
    {
        return $this->hasOne(ConceptNoteExplanation::class, 'conceptNote_id');
    }
    // ✅ IMPORTANT: for filtering by modality
    public function financeArrangements(): HasMany
    {
        return $this->hasMany(ConceptNoteFinanceArrangement::class, 'concept_note_id', 'id');
    }

    // ✅ latest row for showing cost/modality in list
    public function financeArrangement(): HasOne
    {
        return $this->hasOne(ConceptNoteFinanceArrangement::class, 'concept_note_id', 'id')->latestOfMany();
    }

    // public function finacialAggrement()
    // {
    //     return $this->hasOne(\App\Models\FinancialArrangement::class, 'concept_note_id', 'id');
    //     // hakikisha column ni concept_note_id (sawa na DB)
    // }

    public function domesticDisbursements()
    {
        return $this->hasMany(DomesticDisbursement::class, 'concept_note_id');
    }

    public function planComments()
    {
        return $this->hasMany(MonitoringPlanComment::class);
    }

    public function implementationDecisions()
    {
        return $this->hasMany(ImplementationDecision::class);
    }

    public function latestPlanComment()
    {
        return $this->hasOne(MonitoringPlanComment::class)->latestOfMany();
    }


    public function plans()
    {
        return $this->hasMany(Plan::class, 'id', 'selected_plans');
    }

    public function outcome(): HasOne
    {
        return $this->hasOne(ConceptNoteOutcome::class, 'conceptnote_id');
    }
    public function projectLocations(): HasMany
    {
        return $this->hasMany(ConceptNoteLocation::class, 'concept_note_id');
    }
    public function projectPrograms(): HasMany
    {
        return $this->hasMany(ConceptNoteProgramProject::class, 'concept_note_id');
    }
    public function projectProposalOutcomes(): HasMany
    {
        return $this->hasMany(ProjectProposalOutcome::class, 'concept_note_id');
    }
    public function projectProposalOutputs(): HasMany
    {
        return $this->hasMany(ProjectProposalOutput::class, 'concept_note_id');
    }
    public function projectProposalActivities(): HasMany
    {
        return $this->hasMany(ProjectProposalActivity::class, 'concept_note_id');
    }
    public function projectProposalIndicators(): HasMany
    {
        return $this->hasMany(ProjectProposalIndicator::class, 'concept_note_id');
    }
    public function projectProposalIndicatorTargets(): HasMany
    {
        return $this->hasMany(ProjectProposalIndicatorTarget::class, 'concept_note_id');
    }
    public function projectProposalAttachments(): HasMany
    {
        return $this->hasMany(ProjectProposalAttachment::class, 'concept_note_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Ministry::class, 'organization_name');
    }



    public function organization_inst(): BelongsTo
    {
         return $this->belongsTo(Institution::class, 'organization_name', 'id');
    }


    // In ConceptNote model
    public function decisionFlows()
    {
        return $this->hasMany(DecisionFlow::class, 'conceptnote_id');
    }
    protected static function boot()
    {
        parent::boot();

        if (auth()->check()) {
            static::creating(function ($model) {
                $model->createdby = auth()->user()->id;
            });
        }

        static::addGlobalScope(new InstitutionScope());
    }
}
