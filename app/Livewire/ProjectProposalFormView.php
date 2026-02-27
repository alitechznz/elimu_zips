<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\ConceptNoteOutcome;
use App\Models\ConceptNoteProgramProject;
use App\Models\MinistryUser;
use App\Models\InstitutionUser;
use App\Models\DepartmentUser;
use App\Models\Institution;
use App\Models\Ministry;
use App\Models\Pillar;
use App\Models\Plan;
use App\Models\PriorityArea;
use App\Models\Sector;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProjectProposalFormView extends Component
{
    public $conceptNote;
    public $total_project_cost;
    public $project_background;
    public $project_justification;
    public $proposed_outcomes;
    public $project_outline_approach;
    public $project_outline_outputs;
    public $project_outline_inputs;
    public $project_outline_sustainabilityRisk;
    public $tentative_financing_arrangement;
    public $outcomes;
    public $responsible_users = []; // users under selected institution
    public $responsible_officer, $financing_modality, $project_outline_timeframeResponsibility, $logical_framework,$environmental_safeguards, $monitoring_evaluation_plan;
    public $organization_name,$responsible_user,$project_category,$plan_id,$priority_area = null;
    public $sectors = [], $selected_ministry_user = [], $middle_term_plans = [], $selected_class = 'Project', $concept_note=[];
    public $objectives, $userministryname, $selectedministryuser;

    public function mount($id)
    {
        // $this->conceptNote = ConceptNote::with([
        //     'user',
        //     'sector',
        //     'organization',
        //     'explaination',
        //     'financeArrangement',
        //     'projectProposalOutcomes',
        //     'projectProposalOutputs',
        //     'projectProposalIndicatorTargets',

        // ])->findOrFail($id);

        $this->conceptNote = ConceptNote::with([
            'explaination',
            'financeArrangement',

            // ✅ Outcomes
            'projectProposalOutcomes',

            // ✅ Outputs + Activities + Indicators
            'projectProposalOutputs.projectProposalActivities',
            'projectProposalOutputs.projectProposalIndicators',

            // ✅ Indicator Targets
            'projectProposalIndicatorTargets',
        ])->findOrFail($id);

        

        // Set explanation values
        $this->project_background = optional($this->conceptNote->explaination)->background;
        $this->project_justification = optional($this->conceptNote->explaination)->justification;
        $this->objectives = optional($this->conceptNote->explaination)->objective;
        $this->proposed_outcomes = optional($this->conceptNote->explaination)->outcome;
        $this->project_outline_approach = optional($this->conceptNote->explaination)->overall_approach;
        $this->project_outline_outputs = optional($this->conceptNote->explaination)->outputs;
        $this->project_outline_inputs = optional($this->conceptNote->explaination)->inputs;
        $this->project_outline_sustainabilityRisk = optional($this->conceptNote->explaination)->sustainabilityRisk;

        $this->tentative_financing_arrangement = optional($this->conceptNote->financeArrangement)->financing_arrangement;
        $this->total_project_cost = optional($this->conceptNote->financeArrangement)->total_project_cost;
        $this->financing_modality = optional($this->conceptNote->financeArrangement)->financing_modality;

        $userministryname = $this->conceptNote->organization_name;
        $user_ministry_name = Ministry::where('id', $userministryname)->get();
        $selectedministryuser = $this->conceptNote->responsible_user;
        

        // $user_ministry_shortname = auth()->user()->ministryUser?->ministry?->short_name;
        // $user_ministry_id = auth()->user()->ministryUser?->ministry?->id;
//        $this->organization_id = $user_org_id;
        // $this->organization_name = $user_ministry_name->name . ' (' . $user_ministry_name->short_name . ')';
        // $this->selected_ministry_user = MinistryUser::where('ministry_id', $user_ministry_id)->get();

        // ✅ Institution (organization_name kwenye concept note = institution_id)
        $institutionId = $this->conceptNote->organization_name; // hii ni institution_id
        $institution = $institutionId ? Institution::find($institutionId) : null;

        $this->organization_name = $institution
            ? ($institution->short_name
                ? "{$institution->name} ({$institution->short_name})"
                : $institution->name)
            : '-';

        // ✅ Responsible officer saved (user_id)
        $this->responsible_user = $this->conceptNote->responsible_user;

        // ✅ Fetch only users under that institution
        $this->responsible_users = $institutionId
            ? User::where('institution_id', $institutionId)->orderBy('name')->get()
            : collect();

        $this->outcomes = $this->conceptNote->projectProposalOutcomes;
        // Existing assignments remain the same
        // $this->outcomes = $this->conceptNote->projectProposalOutcomes;
    }

    public function render()
    {
        return view('livewire.project-proposal-form-view')->layout('layouts.app');
    }
}
