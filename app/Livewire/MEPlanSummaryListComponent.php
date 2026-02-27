<?php

namespace App\Livewire;
use App\Models\AddLgaChallenge;
use App\Models\ConceptNote;
use App\Models\ProjectProposalActivity;
use App\Models\ProjectProposalOutcome;
use App\Models\ProjectProposalOutput;
use App\Models\RequestImplementation;

use App\Models\FinancialImplementation;

use App\Models\ResourceTrackingReport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MEPlanSummaryListComponent extends Component
{
    use WithPagination;
    use WithFileUploads;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;

    public $project_title, $file_type, $attachment, $requested_status, $requested_id, $project_name, $project_names, $implementation_request_id = null;

    public $concept;
    public $project_id, $project_ids;
    public $conceptId;
    public $existingFilePath;
    public $projectName, $projectCode, $startDate, $endDate, $totalCost;

    public function mount($id)
    {
        $this->conceptId = $id;
        //$this->concept = ConceptNote::find($id);

        $this->concept = ConceptNote::with('finacialAggrement')->findOrFail($id);
        $this->projectName = $this->concept->projectname;
        $this->projectCode = $this->concept->project_code;
        $this->startDate = $this->concept->startdate?->format('d-m-Y');
        $this->endDate   = $this->concept->enddate?->format('d-m-Y');
        //$this->totalCost = $this->concept->finacialAggrement->total_project_cost ?? 'N/A';
        $this->totalCost = $this->concept->finacialAggrement
                ? number_format($this->concept->finacialAggrement->total_project_cost, 2, '.', ',') . ' TZS'
                : 'N/A';

        if (!$this->concept) {
            abort(404, 'Concept Note not found.');
        }
    }

    public function render()
    {

    $data_summary = DB::table('project_proposal_outcomes')
                ->leftJoin('project_proposal_outputs', 'project_proposal_outputs.project_proposal_outcome_id', '=', 'project_proposal_outcomes.id')
                ->leftJoin('project_proposal_activities', 'project_proposal_activities.project_proposal_output_id', '=', 'project_proposal_outputs.id')
                ->leftJoin('project_proposal_indicators', 'project_proposal_indicators.project_proposal_activity_id', '=', 'project_proposal_activities.id')
                ->select(
                    'project_proposal_outcomes.name as outcome',
                    'project_proposal_outputs.output as output',
                    'project_proposal_activities.activity_name as activity',
                    'project_proposal_indicators.indicator_name as indicator'
                )
                    ->where('project_proposal_outcomes.concept_note_id', $this->conceptId)
                    ->orderBy('project_proposal_outcomes.id')
                    ->orderBy('project_proposal_outputs.id')
                    ->orderBy('project_proposal_activities.id')
                    ->orderBy('project_proposal_indicators.id')
                    ->get();
        // Group by nested levels
        $groupedData = collect($data_summary)
            ->groupBy('outcome')
            ->map(function ($outputs) {
                return $outputs->groupBy('output')->map(function ($activities) {
                    return $activities->groupBy('activity')->map(function ($indicators) {
                        return $indicators->pluck('indicator')->toArray();
                    });
                });
            });


        $data_table2 = DB::table('project_proposal_indicators as indicators')
                    ->leftJoin('project_proposal_indicator_targets as targets', 'targets.project_proposal_indicator_id', '=', 'indicators.id')
                    ->where('indicators.concept_note_id', $this->conceptId) // Filter by project if needed
                    ->select(
                        'indicators.id',
                        'indicators.indicator_name as indicator_name',
                        'indicators.kpi_definition',
                        'indicators.baseline_year',
                        'indicators.baseline_value',
                        'indicators.baseline_unit',
                        'targets.year',
                        'targets.value',
                        'targets.unit',
                        'targets.responsible_org',
                        'targets.data_source',
                        'targets.frequency_data_collection',
                        'targets.data_collection_method_instrument',
                        'targets.means_verification',
                        'targets.assumption_risk',
                        'targets.frequency_reporting'
                    )
                    ->get();


        return view('livewire.m-e-plan-summary-list-component',[
            'data_summary' => $data_summary,
            'groupedData' => $groupedData,
        ])->layout('layouts.app');
    }
}
