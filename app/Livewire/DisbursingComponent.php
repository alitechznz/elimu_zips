<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\DomesticDisbursement;
use App\Models\ImplementationPlanLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class DisbursingComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $concept_note_id;

    public $projectName = '';
    public $projectCode = '';

    // selected activity line
    public $selected_line_id = null;

    // form fields
    public $actual_date;
    public $installment_type;

    public $amount;
    public $percent_of_total;

    public $disbursement_status = 'Pending';
    public $certificate_number;
    public $eoffice_reference_number;
    public $disbursement_condition;

    public $eoffice_attachment_available = null; // 1/0/null
    public $verification_status = 'Not Verified';
    public $remarks;

    // UI helpers (computed when select a line)
    public $selected_requested = 0;
    public $selected_disbursed = 0;
    public $selected_balance = 0;

    public $search_activity = '';

    public function mount($concept_note_id)
    {
        $this->concept_note_id = $concept_note_id;

        $project = ConceptNote::where('type', 'Project')->findOrFail($concept_note_id);
        $this->projectName = $project->projectname ?? 'N/A';
        $this->projectCode = $project->project_code ?? 'N/A';

        $this->actual_date = Carbon::today()->format('Y-m-d');
    }

    public function updatedSearchActivity()
    {
        $this->resetPage('activitiesPage');
    }

    public function selectLine($lineId)
    {
        $this->selected_line_id = (int)$lineId;

        $line = ImplementationPlanLine::query()
            ->where('concept_note_id', $this->concept_note_id)
            ->where('id', $this->selected_line_id)
            ->first();

        if (!$line) {
            $this->resetSelectedLine();
            return;
        }

        $requested = (float)($line->implementation_amount ?? 0);

        $disbursed = (float) DomesticDisbursement::query()
            ->where('concept_note_id', $this->concept_note_id)
            ->where('implementation_plan_line_id', $this->selected_line_id)
            ->where('disbursement_status', 'Released')
            ->sum('amount');

        $this->selected_requested = $requested;
        $this->selected_disbursed = $disbursed;
        $this->selected_balance = max(0, $requested - $disbursed);

        // helpful defaults
        $this->amount = number_format($this->selected_balance, 2, '.', ',');
        $this->installment_type = $this->installment_type ?: '1st Installment';
        $this->disbursement_status = $this->disbursement_status ?: 'Pending';
        $this->verification_status = $this->verification_status ?: 'Not Verified';
    }

    private function resetSelectedLine()
    {
        $this->selected_line_id = null;
        $this->selected_requested = 0;
        $this->selected_disbursed = 0;
        $this->selected_balance = 0;
    }

    protected function rules()
    {
        return [
            'concept_note_id' => 'required|exists:concept_notes,id',
            'selected_line_id' => 'required|exists:implementation_plan_lines,id',

            'actual_date' => 'required|date',
            'installment_type' => 'required|string|max:50',
            'amount' => 'required',
            'percent_of_total' => 'nullable|numeric|min:0|max:100',

            'disbursement_status' => 'required|in:Pending,Released,Delayed,Cancelled',
            'certificate_number' => 'nullable|string|max:120',
            'eoffice_reference_number' => 'nullable|string|max:120',
            'disbursement_condition' => 'nullable|string|max:255',

            'eoffice_attachment_available' => 'nullable|boolean',
            'verification_status' => 'required|in:Verified,Not Verified',
            'remarks' => 'nullable|string',
        ];
    }

    public function storeDisbursement()
    {
        $data = $this->validate();

        // sanitize amount (may come with commas)
        $cleanAmount = (float) str_replace(',', '', (string) $this->amount);

        // Make sure selected line belongs to this project
        $line = ImplementationPlanLine::query()
            ->where('concept_note_id', $this->concept_note_id)
            ->where('id', $this->selected_line_id)
            ->first();

        if (!$line) {
            session()->flash('error', 'Selected activity line is not valid for this project.');
            return;
        }

        $requested = (float)($line->implementation_amount ?? 0);
        if ($requested <= 0) {
            session()->flash('error', 'This activity has no requested amount. Disbursement is locked.');
            return;
        }

        $disbursed = (float) DomesticDisbursement::query()
            ->where('concept_note_id', $this->concept_note_id)
            ->where('implementation_plan_line_id', $this->selected_line_id)
            ->where('disbursement_status', 'Released')
            ->sum('amount');

        $balance = max(0, $requested - $disbursed);

        if ($cleanAmount <= 0) {
            session()->flash('error', 'Amount must be greater than zero.');
            return;
        }

        // prevent over-disbursement ONLY when status is Released
        if ($data['disbursement_status'] === 'Released' && $cleanAmount > $balance) {
            session()->flash('error', 'Amount exceeds remaining balance for this activity.');
            return;
        }

        DomesticDisbursement::create([
            'concept_note_id' => $this->concept_note_id,
            'implementation_plan_line_id' => $this->selected_line_id,
            'actual_date' => $data['actual_date'],
            'installment_type' => $data['installment_type'],
            'amount' => $cleanAmount,
            'percent_of_total' => $data['percent_of_total'] ?? null,

            'disbursement_status' => $data['disbursement_status'],
            'certificate_number' => $data['certificate_number'] ?? null,
            'eoffice_reference_number' => $data['eoffice_reference_number'] ?? null,
            'disbursement_condition' => $data['disbursement_condition'] ?? null,

            'eoffice_attachment_available' => $data['eoffice_attachment_available'] ?? null,
            'verification_status' => $data['verification_status'],
            'remarks' => $data['remarks'] ?? null,

            'created_by' => auth()->id(),
        ]);

        session()->flash('message', 'Disbursement saved successfully.');

        // refresh selected line stats
        $this->selectLine($this->selected_line_id);

        // reset some fields
        $this->reset(['certificate_number','eoffice_reference_number','disbursement_condition','percent_of_total','remarks']);
        $this->disbursement_status = 'Pending';
        $this->verification_status = 'Not Verified';
        $this->eoffice_attachment_available = null;
    }

    public function render()
    {
        // Activities list (from implementation_plan_lines)
        $activities = ImplementationPlanLine::query()
            ->where('concept_note_id', $this->concept_note_id)
            ->when($this->search_activity, function ($q) {
                $kw = '%' . trim($this->search_activity) . '%';

                // if you have activity_name stored in joined table,
                // we will just search on remarks/period/planned_year as safe fallback
                $q->where(function ($qq) use ($kw) {
                    $qq->where('planned_year', 'like', $kw)
                       ->orWhere('period', 'like', $kw)
                       ->orWhere('remarks', 'like', $kw);
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'activitiesPage');

        // Disbursement records (project-level)
        $records = DomesticDisbursement::query()
            ->where('concept_note_id', $this->concept_note_id)
            ->latest('actual_date')
            ->paginate(10);

        // Build a quick map: line_id => disbursed_sum (Released)
        $disbursedMap = DomesticDisbursement::query()
            ->select('implementation_plan_line_id', DB::raw('SUM(amount) as total'))
            ->where('concept_note_id', $this->concept_note_id)
            ->where('disbursement_status', 'Released')
            ->whereNotNull('implementation_plan_line_id')
            ->groupBy('implementation_plan_line_id')
            ->pluck('total', 'implementation_plan_line_id')
            ->toArray();

        return view('livewire.disbursing-component', [
            'activities' => $activities,
            'records' => $records,
            'disbursedMap' => $disbursedMap,
        ])->layout('layouts.app');
    }
}
