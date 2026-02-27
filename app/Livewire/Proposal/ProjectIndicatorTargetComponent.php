<?php

namespace App\Livewire\Proposal;

use App\Models\ConceptNote;
use App\Models\KPI;
use App\Models\PriorityArea;
use App\Models\ProjectProposalIndicator;
use App\Models\ProjectProposalIndicatorTarget;
use App\Models\ProjectProposalOutput;
use App\Models\UnitValue;
use App\Models\Institution;
use Livewire\Component;

class ProjectIndicatorTargetComponent extends Component
{
    public $project_proposal_indicator_targets = [], $project_proposal_indicators = [], $units = [];
    public $project_proposal_indicator, $target_value, $target_unit, $target_year;
    public $data_source, $frequency_data_collection, $data_collection_method;
    public $means_verification, $assumption_risk, $frequency_reporting;
    public $concept_note_id, $type = null;
    protected $listeners = ['indicatorSaved' => 'updateIndicator'];

    public $ministry_id = null;

    public $institution_id = null;
    public $institutions = [];

    public $responsible_user = null;      // selected user id
    public $responsible_users = [];       // list of users for selected institution

    public $organization_name = null;     // institution name (readonly)


    private function getLoggedUserMinistryId(): ?int
    {
        $user = auth()->user();

        // A) If user is ministry user
        if ($user?->ministryUser?->ministry_id) {
            return (int) $user->ministryUser->ministry_id;
        }

        // B) If user belongs to institution -> institution has ministry_id
        if ($user?->institution_id) {
            return (int) \App\Models\Institution::where('id', $user->institution_id)->value('ministry_id');
        }

        return null;
    }


    public function mount($concept_note_id, $type){
        $this->concept_note_id = $concept_note_id;
        $this->type = $type;

        $this->units = UnitValue::all();
        $this->project_proposal_indicators = ProjectProposalIndicator::where('concept_note_id', $concept_note_id)->get();
        $this->project_proposal_indicator_targets = ProjectProposalIndicatorTarget::where('concept_note_id', $concept_note_id)->get();

        
    }

    public function updateIndicator($indicator){
        $this->project_proposal_indicators = $indicator;
    }
    public function saveProjectProposalIndicatorTarget()
    {
        $this->validate([
            'project_proposal_indicator' => 'required',
            'target_value' => 'required',
            'target_unit' => 'required',
            'target_year' => 'required|numeric|digits:4',
            'data_source' => 'required|string',
            'frequency_data_collection' => 'required|string',
            'data_collection_method' => 'required|string',
            'means_verification' => 'required|string',
            'assumption_risk' => 'required|string',
            'frequency_reporting' => 'required|string',
        ]);

        ProjectProposalIndicatorTarget::create([
            'concept_note_id' => $this->concept_note_id,
            'project_proposal_indicator_id' => $this->project_proposal_indicator,
            'target_value' => $this->target_value,
            'target_unit' => $this->target_unit,
            'target_year' => $this->target_year,
            'data_source' => $this->data_source,
            'frequency_data_collection' => $this->frequency_data_collection,
            'data_collection_method_instrument' => $this->data_collection_method,
            'means_verification' => $this->means_verification,
            'assumption_risk' => $this->assumption_risk,
            'frequency_reporting' => $this->frequency_reporting,
        ]);

        $this->dispatch('isFinished', 'step 10');
        $this->dispatch('swal:info', title: 'Added Successfully!');
        $this->resetProjectProposalInputFields();
        $this->project_proposal_indicator_targets = ProjectProposalIndicatorTarget::where('concept_note_id', $this->concept_note_id)->get();
    }
    private function resetProjectProposalInputFields()
    {
        $this->project_proposal_indicator  = $this->target_value = $this->target_unit = $this->target_year = '';
        $this->data_source = $this->data_collection_method = $this->frequency_data_collection = '';
        $this->means_verification = $this->assumption_risk = $this->frequency_reporting = '';
    }

    public function deleteProjectProposalIndicator(ProjectProposalIndicatorTarget $projectProposalIndicator){
        $projectProposalIndicator->delete();

        $this->dispatch('isFinished', 'step 10');
        $this->dispatch('swal:info', title: 'Activity Deleted Successfully!');
        $this->project_proposal_indicator_targets = ProjectProposalIndicatorTarget::where('concept_note_id', $this->concept_note_id)->get();

    }

    public function proposalFinish()
    {
        $concept_note = ConceptNote::find($this->concept_note_id);
        if ($concept_note) {
            if ($concept_note?->projectLocations->count() < 0) {
                $this->dispatch('swal:error', title: 'Location Not Entered');
            } elseif(!$concept_note?->explaination()->whereNotNull('justification')->exists()){
                $this->dispatch('swal:error', title: 'Project Details Not Entered');
            } elseif(!$concept_note?->explaination()->whereNotNull('outputs')->exists()){
                $this->dispatch('swal:error', title: 'Project Outcome Not Entered');
            } elseif(!$concept_note?->finacialAggrement){
                $this->dispatch('swal:error', title: 'Financial Not Entered');
            } elseif($concept_note?->projectPrograms->count() > 0 and $concept_note->class == "Program") {
                $this->dispatch('swal:error', title: 'Program Project Not Entered');
            }elseif($concept_note?->projectProposalOutcomes->count() < 0){
                $this->dispatch('swal:error', title: 'Proposal Outcome Not Entered');
            } elseif($concept_note?->projectProposalOutputs->count() < 0){
                $this->dispatch('swal:error', title: 'Proposal Output Not Entered');
            } elseif($concept_note?->projectProposalActivities->count() < 0){
                $this->dispatch('swal:error', title: 'Proposal Activity Not Entered');
            } elseif ($concept_note?->projectProposalIndicators->count() < 0){
                $this->dispatch('swal:error', title: 'Proposal Indicator Not Entered');
            } else {
                $concept_note->process_status = 10;
                $concept_note->save();
                $this->dispatch('swal:info', title: 'Process Finished');

                return redirect()->route('proposal-list');
            }
        } else {
            $this->dispatch('swal:error', title: 'Process Not Finished');

        }
    }

    public function render(){
        return view('livewire.proposal.project-indicator-target-component');
    }
}
