<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\ConceptNoteExplanation;
use App\Models\ConceptNoteFinanceArrangement;
use App\Models\ConceptNoteLocation;
use App\Models\ConceptNoteOutcome;
use App\Models\ConceptNoteProgramProject;
use App\Models\ProjectProposalIndicator;
use App\Models\ProjectProposalOutcome;
use App\Models\ProjectProposalOutput;
use App\Models\Sector;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Livewire\Component;

class OffBudgetFormComponent extends Component
{

    use WithPagination;
    public $is_step1 = false, $is_step2 = false, $is_step21 = false, $is_step3 = false, $is_step4 = false, $is_step5 = false;
    public $is_step6 = false, $is_step7 = false, $is_step8 = false, $is_step9 = false, $is_step10 = false, $is_step11 = false;
    public $selectedLocationLevel = "Shehia";
    public $off_budget_id, $off_budget = null;
    public $selected_class = 'Project';

    protected $listeners = ['conceptNoteSaved' => 'updateConceptNoteId', 'isFinished' => 'updateStep'];

    public function mount() : void
    {
        $off_budget = ConceptNote::where('createdby', Auth::id())->where('process_status', 0)->where('type', 'National Concept Note')->latest()->first();
        if ($off_budget) {
            $this->off_budget_id = $off_budget->id;
            $this->off_budget = $off_budget;
        }
        if ($off_budget?->outcome) {
            $this->is_step1 = true;
        }
        if ($off_budget?->projectLocations->count() > 0) {
            $this->is_step2 = true;
        }
        if($off_budget?->explaination()->whereNotNull('justification')->exists()){
            $this->is_step3 = true;
        }
        if($off_budget?->explaination()->whereNotNull('outputs')->exists()){
            $this->is_step4 = true;
        }
        if($off_budget?->finacialAggrement){
            $this->is_step5 = true;
        }
        if($off_budget?->projectProposalOutcomes->count() > 0){
            $this->is_step6 = true;
        }
        if($off_budget?->projectProposalOutputs->count() > 0){
            $this->is_step7 = true;
        }
        if($off_budget?->projectProposalActivities->count() > 0){
            $this->is_step8 = true;
        }
        if($off_budget?->projectProposalIndicators->count() > 0){
            $this->is_step9 = true;
        }
        if($off_budget?->projectProposalIndicatorTargets->count() > 0){
            $this->is_step10 = true;
        }
    }

    public function updateConceptNoteId($id): void
    {
        $this->off_budget_id = $id;
    }

    public function updateStep($step): void
    {
        if ($step == 'step 1') {
            $this->is_step1 = true;
        }
        if ($step == 'step 2') {
            $this->is_step2 = true;
        }
        if ($step == 'step 3') {
            $this->is_step3 = true;
        }
        if ($step == 'step 4') {
            $this->is_step4 = true;
        }
        if ($step == 'step 5') {
            $this->is_step5 = true;
        }
        if ($step == 'step 6') {
            $this->is_step6 = true;
        }
        if ($step == 'step 7') {
            $this->is_step7 = true;
        }
        if ($step == 'step 8') {
            $this->is_step8 = true;
        }
        if ($step == 'step 9') {
            $this->is_step9 = true;
        }
        if ($step == 'step 10') {
            if($this->off_budget?->projectProposalIndicatorTargets->count() > 0){
                $this->is_step10 = true;
            } else {
                $this->is_step10 = false;
            }
        }
        if ($step == 'step 11') {
            $this->is_step11 = true;
        }
        if ($step == 'step 21') {
            $this->is_step21 = true;
        }
    }

    public function updatedSelectedClass(): void
    {
        $this->dispatch('selectedClass', $this->selected_class);
    }

    public $active_tab = "general_details";
    public $sectors = [];
    public function switchTab($active_tab): void
    {
        $this->active_tab = $active_tab;
        if($active_tab == "general_details"){
            $this->sectors = Sector::all();
        } elseif ( $active_tab == "project_proposal_output"){
            $outcomes = ProjectProposalOutcome::where('concept_note_id', $this->off_budget_id)->get();
            $this->dispatch('outcomeSaved', $outcomes);
        } elseif ($active_tab == "activity_list" or $active_tab == "indicator_list"){
            $outputs = ProjectProposalOutput::where('concept_note_id', $this->off_budget_id)->get();
            $this->dispatch('outputSaved', $outputs);
        } elseif ($active_tab == "indicator_target"){
            $indicator = ProjectProposalIndicator::where('concept_note_id', $this->off_budget_id)->get();
            $this->dispatch('indicatorSaved', $indicator);
        }
    }

    public function render()
    {
        return view('livewire.off-budget-form-component')->layout('layouts.app');
    }
}
