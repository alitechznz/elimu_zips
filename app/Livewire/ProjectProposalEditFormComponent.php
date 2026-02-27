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
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Component;

class ProjectProposalEditFormComponent extends Component
{

    use WithPagination;
    public $is_step1 = false, $is_step2 = false, $is_step21 = false, $is_step3 = false, $is_step4 = false, $is_step5 = false;
    public $is_step6 = false, $is_step7 = false, $is_step8 = false, $is_step9 = false, $is_step10 = false, $is_step11 = false;
    public $selectedLocationLevel = "Shehia";
    public $concept_note_id, $proposal_note = null;
    public $selected_class = 'Project';
    public $is_external = true;

    protected $listeners = ['conceptNoteSaved' => 'updateConceptNoteId', 'isFinished' => 'updateStep'];

    public function mount($id)
    {
        $proposal_note = ConceptNote::where([
            'id' => $id,
            'createdby' => auth()->user()->id,
            'type' => 'Proposal Note'
        ])->latest()->first();

        $this->is_external = $proposal_note?->is_external;

        if($proposal_note){
            $this->concept_note_id = $proposal_note->id;
            $this->proposal_note = $proposal_note;
            $this->selected_class = $proposal_note->class;

            if ($proposal_note?->outcome) {
                $this->is_step1 = true;
            }
            if ($proposal_note?->projectLocations->count() > 0) {
                $this->is_step2 = true;
            }
            if($proposal_note?->explaination()->whereNotNull('justification')->exists()){
                $this->is_step3 = true;
            }
            if($proposal_note?->explaination()->whereNotNull('outputs')->exists()){
                $this->is_step4 = true;
            }
            if($proposal_note?->finacialAggrement){
                $this->is_step5 = true;
            }
            if($proposal_note?->projectProposalOutcomes->count() > 0){
                $this->is_step6 = true;
            }
            if($proposal_note?->projectProposalOutputs->count() > 0){
                $this->is_step7 = true;
            }
            if($proposal_note?->projectProposalActivities->count() > 0){
                $this->is_step8 = true;
            }
            if($proposal_note?->projectProposalIndicators->count() > 0){
                $this->is_step9 = true;
            }
            if($proposal_note?->projectProposalIndicatorTargets->count() > 0){
                $this->is_step10 = true;
            }
        } else {
            // abort(404);
            $concept_note = ConceptNote::where('id', $id)->latest()->first();
            $ownerId = $concept_note?->createdby;


            $owner = User::select('name','email')->find($concept_note?->createdby);

            // Livewire popup (SweetAlert/alert handled in blade JS listener)
            // $this->dispatch('cn-locked', owner: $ownerName);
             $this->dispatch('cn-locked',
                owner: $owner?->name ?? 'Unknown User',
                email: $owner?->email ?? 'N/A',
                redirectUrl: route('proposal-list') // <-- change to your real route name/url
            );

            // stop everything (no propose / no edit)
            return;
        }

    }

    public function updateConceptNoteId($id): void
    {
        $this->concept_note_id = $id;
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
            if($this->proposal_note?->projectProposalIndicatorTargets->count() > 0){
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
            $outcomes = ProjectProposalOutcome::where('concept_note_id', $this->concept_note_id)->get();
            $this->dispatch('outcomeSaved', $outcomes);
        } elseif ($active_tab == "activity_list" or $active_tab == "indicator_list"){
            $outputs = ProjectProposalOutput::where('concept_note_id', $this->concept_note_id)->get();
            $this->dispatch('outputSaved', $outputs);
        } elseif ($active_tab == "indicator_target"){
            $indicator = ProjectProposalIndicator::where('concept_note_id', $this->concept_note_id)->get();
            $this->dispatch('indicatorSaved', $indicator);
        }
    }

    public function render()
    {
        return view('livewire.project-proposal-edit-form-component')->layout('layouts.app');
    }
}
