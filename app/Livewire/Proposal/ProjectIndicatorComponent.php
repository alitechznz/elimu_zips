<?php

namespace App\Livewire\Proposal;

use App\Models\ConceptNote;
use App\Models\KPI;
use App\Models\PriorityArea;
use App\Models\ProjectProposalIndicator;
use App\Models\ProjectProposalOutput;
use App\Models\UnitValue;
use Livewire\Component;

class ProjectIndicatorComponent extends Component
{
    public $project_proposal_indicators = [], $project_proposal_m_priority_areas = [], $project_proposal_m_indicators = [], $project_proposal_outputs = [], $units = [];
    public $project_proposal_output, $project_proposal_m_indicator, $project_proposal_indicator_created_by;
    public $project_proposal_indicator_name, $project_proposal_indicator_kpi_definition, $project_proposal_indicator_baseline_value, $project_proposal_indicator_baseline_unit;
    public $project_proposal_indicator_target_value, $project_proposal_indicator_target_unit, $project_proposal_indicator_means_verification, $project_proposal_indicator_assumption_risk;
    public $concept_note_id, $type = null, $project_proposal_indicator_priority_area = 0;
    protected $listeners = ['outputSaved' => 'updateOutput'];
    // public $project_proposal_indicator_priority_area;


    public function mount($concept_note_id, $type){
        $this->concept_note_id = $concept_note_id;
        $this->type = $type;

        $this->project_proposal_m_priority_areas = PriorityArea::where('category', 'middle term')->orderBy('name', 'asc')->get();
        $this->units = UnitValue::all();
        $this->project_proposal_indicators = ProjectProposalIndicator::where('concept_note_id', $concept_note_id)->get();
    }

    public function updateOutput($outputs){
        $this->project_proposal_outputs = $outputs;
    }

    public function updatedssProjectProposalIndicatorPriorityArea($id){
        
        $this->project_proposal_m_indicators = KPI::where('priority_area_id', $id)->get();
    }

    public function updatedProjectProposalIndicatorPriorityAreaAAA($value)
    {
      
        if (!is_null($value)) {
            $this->project_proposal_m_indicators = KPI::where('priority_area_id', $value)->get();
        } else {
            $this->project_proposal_m_indicators = [];
        }
    }

    public function updatedProjectProposalIndicatorPriorityArea($value)
    {
        $this->project_proposal_m_indicator = null;

        if (!empty($value)) {
            $this->project_proposal_m_indicators = KPI::where('priority_area_id', $value)
                ->orderBy('name')
                ->get();
        } else {
            $this->project_proposal_m_indicators = [];
        }
    }


    public function saveProjectProposalIndicator()
    {
        $this->validate([
            'project_proposal_output' => 'required',
            'project_proposal_indicator_priority_area' => 'required',
            'project_proposal_m_indicator' => 'required',
            'project_proposal_indicator_name' => 'required|string',
            'project_proposal_indicator_kpi_definition' => 'required|string',
            'project_proposal_indicator_baseline_value' => 'required|string',
            'project_proposal_indicator_baseline_unit' => 'required|string',
//            'project_proposal_indicator_target_value' => 'required|string',
//            'project_proposal_indicator_target_unit' => 'required|string',
        ]);

        ProjectProposalIndicator::create([
            'concept_note_id' => $this->concept_note_id,
            'project_proposal_output_id' => $this->project_proposal_output,
            'priority_area_id' => $this->project_proposal_indicator_priority_area,
            'indicator_id' => $this->project_proposal_m_indicator,
            'indicator_name' => $this->project_proposal_indicator_name,
            'kpi_definition' => $this->project_proposal_indicator_kpi_definition,
            'baseline_value' => $this->project_proposal_indicator_baseline_value,
            'baseline_unit' => $this->project_proposal_indicator_baseline_unit,
            'target_value' => $this->project_proposal_indicator_target_value,
            'target_unit' => $this->project_proposal_indicator_target_unit,
//            'means_verification' => $this->project_proposal_indicator_means_verification,
//            'assumption_risk' => $this->project_proposal_indicator_assumption_risk
        ]);

        $this->dispatch('isFinished', 'step 9');
        $this->dispatch('swal:info', title: 'Indicator Added Successfully!');
        $this->resetProjectProposalInputFields();
        $this->project_proposal_indicators = ProjectProposalIndicator::where('concept_note_id', $this->concept_note_id)->get();
    }


    private function resetProjectProposalInputFields()
    {
        $this->project_proposal_output = $this->project_proposal_indicator_priority_area = $this->project_proposal_m_indicator = '';
        $this->project_proposal_indicator_created_by = $this->project_proposal_indicator_name = $this->project_proposal_indicator_kpi_definition = '';
        $this->project_proposal_indicator_baseline_value = $this->project_proposal_indicator_baseline_unit = $this->project_proposal_indicator_target_value = '';
        $this->project_proposal_indicator_target_unit = $this->project_proposal_indicator_means_verification = $this->project_proposal_indicator_assumption_risk = '';
        $this->project_proposal_m_indicator = '';
    }

    public function deleteProjectProposalIndicator(ProjectProposalIndicator $projectProposalIndicator){
        $projectProposalIndicator->delete();
        $this->dispatch('swal:info', title: 'Activity Deleted Successfully!');
        $this->project_proposal_indicators = ProjectProposalIndicator::where('concept_note_id', $this->concept_note_id)->get();

    }

    public function render()
    {
        return view('livewire.proposal.project-indicator-component');
    }
}
