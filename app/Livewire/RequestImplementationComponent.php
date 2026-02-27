<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

use Illuminate\Support\Facades\DB;

use App\Models\ConceptNote;
use App\Models\RequestImplementation;
use App\Models\FinancialImplementation;

class RequestImplementationComponent extends Component
{
    use WithFileUploads, WithPagination;

    protected $paginationTheme = 'bootstrap';

    /* =======================
        WIZARD
    ========================*/
    public int $step = 1;
    public int $totalSteps = 4;

    /* =======================
        GENERAL
    ========================*/
    public $concept;
    public $project_name;
    public $concept_note_id;

    /* =======================
        PROJECT TYPE
    ========================*/
    public $project_type = '';
    public array $projectTypes = [
        'construction' => 'Construction',
        'supply'       => 'Supply & Consultancy',
        'fidia'        => 'Fidia (Compensation)',
        'all'          => 'All',
    ];

    /* =======================
        ATTACHMENTS
    ========================*/
    public $attachments = [];
    public array $requiredFiles = [];
    private string $optionalAttachmentName = 'Construction Drawing';

    /* =======================
        FINANCIAL (FORM)
    ========================*/
    public $activity;

    public $planned_amount = 0;        // readonly (from implementation_plan_lines.implementation_amount)
    public $expenditure_amount = 0;    // readonly
    public $balance_amount = 0;        // readonly

    public $amount;                    // Requested Amount (numeric)
    public $percent_requested;         // readonly

    public $gfs_code;
    public $bank_name;
    public $bank_account;

    public $gps_lat;
    public $gps_lng;

    public array $banks = [
        'PBZ'    => 'People’s Bank of Zanzibar (PBZ)',
        'NMB'    => 'National Microfinance Bank (NMB)',
        'CRDB'   => 'CRDB Bank',
        'NBC'    => 'National Bank of Commerce (NBC)',
        'DTB'    => 'Diamond Trust Bank (DTB)',
        'KCB'    => 'Kenya Commercial Bank (KCB)',
        'EQUITY' => 'Equity Bank',
    ];

    /* =======================
        PLANNED ONLY DATA (implementation_plan_lines)
    ========================*/
    public $activities = []; // planned activities only

    /* =======================
        SESSION KEY
    ========================*/
    private function sessionKey(string $key): string
    {
        return "req_impl.{$this->concept_note_id}.{$key}";
    }

    public function mount($id)
    {
        $this->concept = ConceptNote::findOrFail($id);
        $this->project_name = $this->concept->projectname;
        $this->concept_note_id = $this->concept->id;

        // Restore saved project type + step
        $savedType = session($this->sessionKey('project_type'));
        $savedStep = (int) (session($this->sessionKey('step')) ?? 1);

        if ($savedType && isset($this->projectTypes[$savedType])) {
            $this->project_type = $savedType;
            $this->requiredFiles = $this->getRequiredFilesForType($this->project_type);

            // If already chosen before, don't force user to start again at step 1
            $this->step = max(2, min($this->totalSteps, $savedStep ?: 2));
        } else {
            $this->step = 1;
        }

        $this->loadPlannedActivities();
    }

    /* =======================
        PROJECT TYPE PERSISTENCE
    ========================*/
    public function updatedProjectType($value)
    {
        $value = (string) $value;

        if (!isset($this->projectTypes[$value])) {
            $this->project_type = '';
            session()->forget($this->sessionKey('project_type'));
            return;
        }

        session([$this->sessionKey('project_type') => $value]);

        $this->reset('attachments');
        $this->requiredFiles = $this->getRequiredFilesForType($value);

        // stay step 1 until Next
        $this->step = 1;
        session([$this->sessionKey('step') => 1]);
    }

    public function changeProjectType(): void
    {
        $this->project_type = '';
        $this->requiredFiles = [];
        $this->reset('attachments');

        session()->forget($this->sessionKey('project_type'));

        $this->step = 1;
        session([$this->sessionKey('step') => 1]);
    }

    private function getRequiredFilesForType(string $type): array
    {
        if ($type === 'construction') {
            return ['BoQ','IPC/Certificate','Contract','Application Letter','AG Letter','Construction Drawing'];
        }
        if ($type === 'supply') {
            return ['Application Letter','AG Letter','Invoice','Contract'];
        }
        if ($type === 'fidia') {
            return ['Application Letter'];
        }
        return ['BoQ','IPC/Certificate','Contract','Application Letter','AG Letter','Construction Drawing','Invoice'];
    }

    /* =======================
        STORE ATTACHMENTS
    ========================*/
    public function saveAttachments()
    {
        $rules = ['project_type' => 'required|in:construction,supply,fidia,all'];

        foreach ($this->requiredFiles as $i => $label) {
            $isOptional = strtolower(trim($label)) === strtolower(trim($this->optionalAttachmentName));

            $rules["attachments.$i"] = $isOptional
                ? 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png'
                : 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png';
        }

        $this->validate($rules);

        foreach ($this->requiredFiles as $i => $label) {
            $file = $this->attachments[$i] ?? null;
            if (!$file) continue;

            $path = $file->store('ImplementationRequestDocs', 'public');

            RequestImplementation::create([
                'project_id' => $this->concept_note_id,
                'file_type'  => $label,
                'attachment' => $path,
            ]);
        }

        $this->reset('attachments');
        session()->flash('success', 'Attachments uploaded successfully.');
    }

    /* ==========================================================
        STEP 3: ONLY PLANNED ACTIVITIES FROM implementation_plan_lines
    ===========================================================*/
    private function loadPlannedActivities(): void
    {
        $this->activities = DB::table('implementation_plan_lines as l')
            ->join('project_proposal_activities as a', 'a.id', '=', 'l.proposal_activity_id')
            ->where('l.concept_note_id', $this->concept_note_id)
            ->select('a.id', 'a.activity_name')
            ->distinct()
            ->orderBy('a.activity_name')
            ->get();
    }

    public function updatedActivity($id)
    {
        $this->clearFinanceNumbers();
        if (!$id) return;

        // ✅ Planned Amount should come from implementation_plan_lines.implementation_amount
        // (not proposal_planned_amount, not planning_amount)
        $planned = (float) DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->concept_note_id)
            ->where('proposal_activity_id', $id)
            ->sum(DB::raw('COALESCE(implementation_amount,0)'));

        $this->planned_amount = $planned;

        $this->recalcFinanceNumbers();
    }

    // Called by your JS on each keypress (amount typing)
    public function refreshCalc()
    {
        $this->recalcFinanceNumbers();
    }

    public function updatedAmount($value)
    {
        // also safe if amount is updated by normal Livewire input
        $this->recalcFinanceNumbers();
    }

    private function clearFinanceNumbers(): void
    {
        $this->planned_amount = 0;
        $this->expenditure_amount = 0;
        $this->balance_amount = 0;
        $this->amount = null;
        $this->percent_requested = null;
    }

    private function recalcFinanceNumbers(): void
    {
        $planned = (float) ($this->planned_amount ?? 0);
        $currentReq = (float) ($this->amount ?? 0);

        // sum already requested for the same activity in this concept note
        $spent = 0;
        if (!empty($this->activity)) {
            $spent = (float) FinancialImplementation::where('concept_note_id', $this->concept_note_id)
                ->where('activity_proposal_id', $this->activity)
                ->sum('requested_amount');
        }

        $this->expenditure_amount = $spent;

        // balance = planned - (spent + current typing amount)
        $this->balance_amount = max(0, $planned - ($spent + $currentReq));

        // % Requested = (current typing amount / planned) * 100
        if ($planned > 0 && $currentReq > 0) {
            $this->percent_requested = round(($currentReq / $planned) * 100, 2);
        } else {
            $this->percent_requested = null;
        }
    }

    /* =======================
        STORE FINANCIAL
        - Activity only selected by user
        - Outcome/Output derived from implementation_plan_lines
    ========================*/
    public function saveFinancial()
    {
        // ensure activity planned
        $line = DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->concept_note_id)
            ->where('proposal_activity_id', $this->activity)
            ->first();

        if (!$line) {
            session()->flash('error', 'This activity is not planned in Implementation Plan. Select planned activity only.');
            return;
        }

        // if same activity appears with multiple outcome/output pairs in plan => stop
        $distinctPairs = DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->concept_note_id)
            ->where('proposal_activity_id', $this->activity)
            ->select('proposal_outcome_id', 'proposal_output_id')
            ->distinct()
            ->get();

        if ($distinctPairs->count() > 1) {
            session()->flash('error', 'This activity is linked to multiple Outcome/Output in the plan. Please split it in the plan or choose a different activity.');
            return;
        }

        // ✅ prevent over-request: requested total (old + new) must be <= planned_amount (implementation_amount)
        $planned = (float) DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->concept_note_id)
            ->where('proposal_activity_id', $this->activity)
            ->sum(DB::raw('COALESCE(implementation_amount,0)'));

        $already = (float) FinancialImplementation::where('concept_note_id', $this->concept_note_id)
            ->where('activity_proposal_id', $this->activity)
            ->sum('requested_amount');

        $newReq = (float) ($this->amount ?? 0);

        if ($planned > 0 && ($already + $newReq) > $planned) {
            session()->flash('error', 'Requested amount exceeds the Planned (Implementation) amount for this activity.');
            return;
        }

        $this->validate([
            'activity'      => 'required',
            'amount'        => 'required|numeric|min:1',
            'gfs_code'      => 'required|string|max:100',
            'bank_name'     => 'required|string|max:50',
            'bank_account'  => 'required|digits_between:10,20',
            'gps_lat'       => 'required',
            'gps_lng'       => 'required',
        ]);

        $derivedOutcomeId = $line->proposal_outcome_id ?? null;
        $derivedOutputId  = $line->proposal_output_id ?? null;

        FinancialImplementation::create([
            'concept_note_id'      => $this->concept_note_id,
            'outcome_proposal_id'  => $derivedOutcomeId,
            'output_proposal_id'   => $derivedOutputId,
            'activity_proposal_id' => $this->activity,
            'requested_amount'     => $this->amount,
            'percent_requested'    => $this->percent_requested,
            'gfs_code'             => $this->gfs_code,
            'bank_name'            => $this->bank_name,
            'bank_account'         => $this->bank_account,
            'gps_lat'              => $this->gps_lat,
            'gps_lng'              => $this->gps_lng,
        ]);

        session()->flash('success', 'Financial record added.');

        // keep activity selected, reset input fields
        $this->reset([
            'amount','gfs_code','bank_name','bank_account','gps_lat','gps_lng','percent_requested'
        ]);

        $this->recalcFinanceNumbers();
    }

    public function setGps($lat, $lng)
    {
        $this->gps_lat = $lat;
        $this->gps_lng = $lng;
    }

    /* =======================
        WIZARD NAV
    ========================*/
    public function goPrev()
    {
        $this->step = max(1, $this->step - 1);
        session([$this->sessionKey('step') => $this->step]);
    }

    public function goNext()
    {
        if ($this->step === 1) {
            $this->validate(['project_type' => 'required|in:construction,supply,fidia,all']);
            session([$this->sessionKey('project_type') => $this->project_type]);
        }

        if ($this->step === 2) {
            if (empty($this->project_type)) {
                session()->flash('error', 'Please select project type first.');
                $this->step = 1;
                session([$this->sessionKey('step') => 1]);
                return;
            }

            $required = array_filter($this->requiredFiles, function ($label) {
                return strtolower(trim($label)) !== strtolower(trim($this->optionalAttachmentName));
            });

            $uploadedTypes = RequestImplementation::where('project_id', $this->concept_note_id)
                ->pluck('file_type')
                ->map(fn($x) => strtolower(trim($x)))
                ->toArray();

            foreach ($required as $req) {
                if (!in_array(strtolower(trim($req)), $uploadedTypes)) {
                    session()->flash('error', "Please upload required document: {$req}");
                    return;
                }
            }
        }

        if ($this->step === 3) {
            $count = FinancialImplementation::where('concept_note_id', $this->concept_note_id)->count();
            if ($count === 0) {
                session()->flash('error', 'Please add at least one financial record before continuing.');
                return;
            }
        }

        $this->step = min($this->totalSteps, $this->step + 1);
        session([$this->sessionKey('step') => $this->step]);
    }

    /* =======================
        SUBMIT REQUEST
        ✅ Update concept_note.requested_status = 111
    ========================*/
    public function submitRequest()
    {
        // ensure at least one financial exists
        $count = FinancialImplementation::where('concept_note_id', $this->concept_note_id)->count();
        if ($count === 0) {
            session()->flash('error', 'Please add at least one financial record before submitting.');
            return;
        }

        // ✅ update concept_note requested_status = 111
        ConceptNote::where('id', $this->concept_note_id)->update([
            'requested_status' => 111,
        ]);

        // Optional: clear wizard session
        session()->forget($this->sessionKey('project_type'));
        session()->forget($this->sessionKey('step'));

        session()->flash('success', 'Request submitted successfully.');
        return redirect()->route('view-request-implementations');
    }

    public function render()
    {
        $financials = DB::table('financial_implementations as f')
            ->leftJoin('project_proposal_outcomes as oc', 'oc.id', '=', 'f.outcome_proposal_id')
            ->leftJoin('project_proposal_outputs as o', 'o.id', '=', 'f.output_proposal_id')
            ->leftJoin('project_proposal_activities as a', 'a.id', '=', 'f.activity_proposal_id')
            ->where('f.concept_note_id', $this->concept_note_id)
            ->select([
                'f.*',
                'oc.name as outcome_name',
                'o.output as output_name',
                'a.activity_name as activity_name',
            ])
            ->orderByDesc('f.id')
            ->get();

        return view('livewire.request-implementation-component', [
            'activities'      => $this->activities,
            'attachmentsList' => RequestImplementation::where('project_id', $this->concept_note_id)->latest()->get(),
            'financials'      => $financials,
        ])->layout('layouts.app');
    }
}
