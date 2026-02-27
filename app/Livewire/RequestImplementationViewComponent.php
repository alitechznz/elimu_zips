<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\FinancialImplementation;
use App\Models\RequestImplementation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class RequestImplementationViewComponent extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public int $conceptNoteId;
    public $concept;

    // Tabs
    public string $activeTab = 'plan'; // plan | request

    // Financial Year
    public array $financialYears = [];
    public ?string $financialYear = null;

    // Activities grouped Outcome -> Output -> Activities
    public array $activities = [];

    // Selected activity
    public ?int $selectedActivityId = null;

    // Selected activity finance summary
    public float $plannedAmount = 0;
    public float $actualAmount = 0;
    public float $balanceAmount = 0;
    public string $plannedCurrency = 'TZS';

    // Selected activity saved summary
    public float $savedAnnualAmount = 0;
    public float $savedPercent = 0;

    // Saved lines (MUST be objects because Blade uses ->)
    public $savedLinesSelected; // Collection

    // Overall totals
    public float $overallPlanned = 0;
    public float $overallDisbursed = 0;
    public float $overallBalance = 0;
    public string $overallCurrency = 'TZS';

    // Planning decision remark (existing)
    public ?string $officer_remark = null;

    // Latest planning decision summary
    public array $planningDecisionLatest = ['status' => null, 'date' => null, 'remark' => null];

    // ===== Implementation plan approval (ZPC M&E) =====
    public bool $canApprovePlan = false;

    public ?string $zpcDecision = null; // APPROVED / REJECTED
    public ?string $zpcComment  = null;

    public array $planApprovalLatest = ['status' => null, 'date' => null, 'remark' => null];

    // For modal view (history)
    public array $zpcMeApprovals = [];
    public array $zpcMeApprovalLatest = ['status'=>null,'reviewed_at'=>null,'reviewed_by'=>null];

    // UI flags (your requested logic)
    public bool $isPlanApproved = false;
    public bool $canShowPlanningButton = false;

    // ZPC Planning extra fields (add to form)
    public ?string $eoffice_reference_no = null;
    public $eoffice_letter = null; // UploadedFile

    // cache actual col
    private ?string $actualColCache = null;

    public function mount($id): void
    {
        $this->conceptNoteId = (int) $id;
        $this->concept       = ConceptNote::findOrFail($this->conceptNoteId);

        $this->loadFinancialYears();
        $this->loadPlannedActivities();
        $this->calcOverallTotals();
        $this->loadLatestPlanningDecision();

        $this->savedLinesSelected = collect();

        $first = $this->findFirstSelectableActivityId();
        if ($first) $this->selectActivity($first);

        $this->canApprovePlan = auth()->user()?->hasAnyRole([
            'Admin','Super admin',
            'Chairman ZPC','NP Commissioner','ZPC Planning Officer','ZPC Head of Sectors',
            'M&E Commissioner', 'ZPC M&E Officer'
        ]) ?? false;

        $this->loadLatestPlanApproval();
        $this->syncUiFlagsFromApproval();
    }

    // =========================================================
    // UI flags based on latest plan approval
    // =========================================================
    private function syncUiFlagsFromApproval(): void
    {
        $latestStatus = strtoupper((string)($this->planApprovalLatest['status'] ?? ''));

        $this->isPlanApproved = ($latestStatus === 'APPROVED');
        $this->canShowPlanningButton = $this->isPlanApproved; // only show planning button after approval
    }

    // =========================================================
    // Role id helper (keeps your DB safe)
    // =========================================================
    private function currentRoleId(): int
    {
        $user = auth()->user();
        if (!$user) return 1;

        try {
            $rid = (int) ($user->roles()->value('id') ?? 0);
            if ($rid > 0) return $rid;
        } catch (\Throwable $e) {}

        if (!empty($user->type_id)) return (int) $user->type_id;

        try {
            $rid = (int) (DB::table('roles')->orderBy('id')->value('id') ?? 0);
            if ($rid > 0) return $rid;
        } catch (\Throwable $e) {}

        return 1;
    }

    private function insertDecisionFlow(array $payload): void
    {
        $row = [];

        $row['conceptnote_id'] = $payload['conceptnote_id'] ?? $this->conceptNoteId;
        $row['status']         = $payload['status'] ?? null;
        $row['action']         = $payload['action'] ?? null;

        if (Schema::hasColumn('decision_flows', 'role_id')) {
            $row['role_id'] = $payload['role_id'] ?? $this->currentRoleId();
        }

        if (Schema::hasColumn('decision_flows', 'user_id')) {
            $row['user_id'] = $payload['user_id'] ?? auth()->id();
        }

        if (Schema::hasColumn('decision_flows', 'comment')) {
            $row['comment'] = $payload['comment'] ?? ($payload['remark'] ?? null);
        }
        if (Schema::hasColumn('decision_flows', 'remark')) {
            $row['remark'] = $payload['remark'] ?? ($payload['comment'] ?? null);
        }

        if (Schema::hasColumn('decision_flows', 'page') && isset($payload['page'])) {
            $row['page'] = $payload['page'];
        }

        // store e-office fields only if columns exist
        if (Schema::hasColumn('decision_flows', 'eoffice_reference_no')) {
            $row['eoffice_reference_no'] = $payload['eoffice_reference_no'] ?? null;
        }
        if (Schema::hasColumn('decision_flows', 'eoffice_letter_path')) {
            $row['eoffice_letter_path'] = $payload['eoffice_letter_path'] ?? null;
        }

        if (Schema::hasColumn('decision_flows', 'created_at')) $row['created_at'] = now();
        if (Schema::hasColumn('decision_flows', 'updated_at')) $row['updated_at'] = now();

        DB::table('decision_flows')->insert($row);
    }

    // =========================================================
    // Read latest plan approval from implementation_plan_approvals
    // =========================================================
    private function loadLatestPlanApproval(): void
    {
        $plan = DB::table('implementation_plans')
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        if (!$plan) {
            $this->planApprovalLatest = ['status'=>null,'date'=>null,'remark'=>null];
            return;
        }

        $latest = DB::table('implementation_plan_approvals')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('implementation_plan_id', $plan->id)
            ->orderByDesc('id')
            ->first();

        if (!$latest) {
            $this->planApprovalLatest = ['status'=>null,'date'=>null,'remark'=>null];
            return;
        }

        $date = null;
        if (!empty($latest->reviewed_at)) $date = date('d M Y, H:i', strtotime($latest->reviewed_at));
        elseif (!empty($latest->updated_at)) $date = date('d M Y, H:i', strtotime($latest->updated_at));

        $this->planApprovalLatest = [
            'status' => $latest->status ?? null,
            'date'   => $date,
            'remark' => $latest->review_comment ?? null,
        ];
    }

    // =========================================================
    // Open + Load ZPC M&E approval modal (HISTORY)
    // =========================================================
    public function openZpcMeApproval(): void
    {
        $this->loadZpcMeApprovals(); // <-- FIXED (reads correct table)
        $this->dispatch('open-modal', 'modalZpcMeApproval');
    }

    private function loadZpcMeApprovals(): void
    {
        $plan = DB::table('implementation_plans')
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        if (!$plan) {
            $this->zpcMeApprovals = [];
            $this->zpcMeApprovalLatest = ['status'=>null,'reviewed_at'=>null,'reviewed_by'=>null];
            return;
        }

        $rows = DB::table('implementation_plan_approvals as a')
            ->leftJoin('users as u', 'u.id', '=', 'a.reviewed_by')
            ->where('a.concept_note_id', $this->conceptNoteId)
            ->where('a.implementation_plan_id', $plan->id)
            ->orderByDesc('a.id')
            ->get([
                'a.revision_no',
                'a.status',
                'a.review_comment',
                'a.submitted_at',
                'a.reviewed_at',
                'u.name as reviewed_by_name',
            ]);

        $this->zpcMeApprovals = $rows->map(function ($r) {
            return [
                'revision_no'  => $r->revision_no ?? '-',
                'status'       => $r->status ?? '-',
                'remark'       => $r->review_comment ?? '-',
                'submitted_at' => !empty($r->submitted_at) ? date('d M Y, H:i', strtotime($r->submitted_at)) : '-',
                'reviewed_at'  => !empty($r->reviewed_at) ? date('d M Y, H:i', strtotime($r->reviewed_at)) : '-',
                'reviewed_by'  => $r->reviewed_by_name ?? '-',
            ];
        })->toArray();

        $latest = $rows->first();
        $this->zpcMeApprovalLatest = [
            'status'      => $latest->status ?? null,
            'reviewed_at' => !empty($latest->reviewed_at) ? date('d M Y, H:i', strtotime($latest->reviewed_at)) : null,
            'reviewed_by' => $latest->reviewed_by_name ?? null,
        ];
    }

    // =========================================================
    // ZPC M&E decision modal
    // =========================================================
    public function openZpcPlanDecisionModal(): void
    {
        if (!$this->canApprovePlan) {
            $this->dispatch('swal:warning', title: 'You are not allowed to approve.');
            return;
        }

        // If already approved, block
        if ($this->isPlanApproved) {
            $this->dispatch('swal:warning', title: 'Already approved.');
            return;
        }

        $this->zpcDecision = null;
        $this->zpcComment  = null;

        $this->dispatch('show-zpc-plan-decision-modal');
    }

    protected function zpcPlanRules(): array
    {
        return [
            'zpcDecision' => ['required', 'in:APPROVED,REJECTED'],
            'zpcComment'  => ['required', 'string', 'min:2'],
        ];
    }

    public function submitZpcPlanDecision(): void
    {
        if (!$this->canApprovePlan) {
            $this->dispatch('swal:warning', title: 'You are not allowed to approve.');
            return;
        }

        $this->validate($this->zpcPlanRules());

        $plan = DB::table('implementation_plans')
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        if (!$plan) {
            $this->dispatch('swal:warning', title: 'Implementation plan not found for this concept note.');
            return;
        }

        DB::transaction(function () use ($plan) {

            $latest = DB::table('implementation_plan_approvals')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('implementation_plan_id', $plan->id)
                ->orderByDesc('id')
                ->first();

            if ($latest) {
                DB::table('implementation_plan_approvals')
                    ->where('id', $latest->id)
                    ->update([
                        'status'         => $this->zpcDecision,
                        'review_comment' => $this->zpcComment,
                        'reviewed_by'    => auth()->id(),
                        'reviewed_at'    => now(),
                        'updated_at'     => now(),
                    ]);
            } else {
                DB::table('implementation_plan_approvals')->insert([
                    'concept_note_id'        => $this->conceptNoteId,
                    'implementation_plan_id' => $plan->id,
                    'status'                 => $this->zpcDecision,
                    'revision_no'            => 1,
                    'finished_by'            => auth()->id(),
                    'finished_at'            => now(),
                    'reviewed_by'            => auth()->id(),
                    'reviewed_at'            => now(),
                    'review_comment'         => $this->zpcComment,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);
            }

            DB::table('implementation_plans')
                ->where('id', $plan->id)
                ->update([
                    'status'     => ($this->zpcDecision === 'APPROVED') ? 'approved' : 'submitted',
                    'updated_at' => now(),
                ]);

            $this->insertDecisionFlow([
                'conceptnote_id' => $this->conceptNoteId,
                'status'         => $this->zpcDecision,
                'comment'        => $this->zpcComment,
                'action'         => ($this->zpcDecision === 'APPROVED') ? 'approve' : 'reject',
                'page'           => 'Implementation Plan',
                'role_id'        => $this->currentRoleId(),
                'user_id'        => auth()->id(),
            ]);
        });

        $this->dispatch('hide-zpc-plan-decision-modal');

        $this->loadLatestPlanApproval();
        $this->syncUiFlagsFromApproval(); // <-- refresh buttons

        $this->dispatch('swal:success', title: 'Decision submitted successfully.');
    }

    // =========================================================
    // Planning decision (approve/reject request) + e-office fields
    // =========================================================
    private function validatePlanningExtras(): void
    {
        $this->validate([
            'eoffice_reference_no' => ['required', 'string', 'min:5'],
            'eoffice_letter'       => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ]);
    }

    public function approveRequest(): void
    {
        // block until plan approved
        if (!$this->isPlanApproved) {
            $this->dispatch('swal:warning', title: 'ZPC-M&E must approve the Implementation Plan first.');
            return;
        }

        $this->validatePlanningExtras();

        $path = $this->eoffice_letter->store('eoffice_letters', 'public');

        DB::table('concept_notes')
            ->where('id', $this->conceptNoteId)
            ->update([
                'requested_status' => 12,
                'updated_at'       => now(),
            ]);

        $this->insertDecisionFlow([
            'conceptnote_id' => $this->conceptNoteId,
            'status'         => 'Approved',
            'remark'         => $this->officer_remark,
            'comment'        => $this->officer_remark,
            'action'         => 'approve',
            'page'           => 'Implementation Request',
            'role_id'        => $this->currentRoleId(),
            'user_id'        => auth()->id(),
            'eoffice_reference_no' => $this->eoffice_reference_no,
            'eoffice_letter_path'  => $path,
        ]);

        $this->loadLatestPlanningDecision();

        $this->dispatch('swal:success', title: 'Approved successfully.');
        $this->dispatch('close-modal', 'modalZpcPlanningDecision');
    }

    public function rejectRequest(): void
    {
        // block until plan approved
        if (!$this->isPlanApproved) {
            $this->dispatch('swal:warning', title: 'ZPC-M&E must approve the Implementation Plan first.');
            return;
        }

        $this->validatePlanningExtras();

        $path = $this->eoffice_letter->store('eoffice_letters', 'public');

        DB::table('concept_notes')
            ->where('id', $this->conceptNoteId)
            ->update([
                'requested_status' => 9,
                'updated_at'       => now(),
            ]);

        $this->insertDecisionFlow([
            'conceptnote_id' => $this->conceptNoteId,
            'status'         => 'Rejected',
            'remark'         => $this->officer_remark,
            'comment'        => $this->officer_remark,
            'action'         => 'reject',
            'page'           => 'Implementation Request',
            'role_id'        => $this->currentRoleId(),
            'user_id'        => auth()->id(),
            'eoffice_reference_no' => $this->eoffice_reference_no,
            'eoffice_letter_path'  => $path,
        ]);

        $this->loadLatestPlanningDecision();

        $this->dispatch('swal:warning', title: 'Rejected.');
        $this->dispatch('close-modal', 'modalZpcPlanningDecision');
    }

    // =========================================================
    // Tabs / modals
    // =========================================================
    public function setTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['plan', 'request']) ? $tab : 'plan';
    }

    public function openZpcPlanningDecision(): void
    {
        if (!$this->isPlanApproved) {
            $this->dispatch('swal:warning', title: 'ZPC-M&E must approve the Implementation Plan first.');
            return;
        }

        $this->loadLatestPlanningDecision();
        $this->dispatch('open-modal', 'modalZpcPlanningDecision');
    }

    private function loadLatestPlanningDecision(): void
    {
        $row = DB::table('decision_flows')
            ->where('conceptnote_id', $this->conceptNoteId)
            ->latest('id')
            ->first();

        if (!$row) {
            $this->planningDecisionLatest = ['status' => null, 'date' => null, 'remark' => null];
            return;
        }

        $this->planningDecisionLatest = [
            'status' => $row->status ?? ($row->action ?? null),
            'date'   => !empty($row->created_at) ? date('d M Y, H:i', strtotime($row->created_at)) : null,
            'remark' => $row->remark ?? ($row->comment ?? null),
        ];
    }

    // =========================================================
    // Financial Years
    // =========================================================
    private function loadFinancialYears(): void
    {
        $rows = DB::table('budget_terms')
            ->select(['year', 'status'])
            ->orderByRaw("CASE WHEN status='active' THEN 0 ELSE 1 END")
            ->orderBy('year', 'desc')
            ->get();

        $years = $rows->pluck('year')->toArray();
        $this->financialYears = array_merge(['ALL'], $years);
        $this->financialYear = $years[0] ?? 'ALL';
    }

    private function getActualCol(): ?string
    {
        if ($this->actualColCache !== null) return $this->actualColCache;

        $this->actualColCache = $this->detectFirstExistingColumn('financial_implementations', [
            'total_disbursement',
            'disbursement_total',
            'disbursed_amount',
            'total_disbursed',
            'paid_amount',
            'amount_paid',
            'actual_amount',
            'amount',
            'requested_amount',
        ]);

        return $this->actualColCache;
    }

    // =========================================================
    // Planned Activities
    // =========================================================
    public function loadPlannedActivities(): void
    {
        $rows = DB::table('project_proposal_activities as a')
            ->join('project_proposal_outputs as o', 'o.id', '=', 'a.project_proposal_output_id')
            ->join('project_proposal_outcomes as oc', 'oc.id', '=', 'o.project_proposal_outcome_id')
            ->where('a.concept_note_id', $this->conceptNoteId)
            ->select([
                'oc.id as outcome_id',
                'oc.name as outcome_name',
                'o.id as output_id',
                'o.output as output_name',
                'a.id as activity_id',
                'a.activity_name',
                'a.planning_amount',
                'a.currency',
            ])
            ->orderBy('oc.id')
            ->orderBy('o.id')
            ->orderBy('a.id')
            ->get();

        $savedSums = DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->conceptNoteId)
            ->when($this->financialYear && $this->financialYear !== 'ALL',
                fn($q) => $q->where('planned_year', $this->financialYear)
            )
            ->groupBy('proposal_activity_id')
            ->selectRaw('proposal_activity_id, COALESCE(SUM(implementation_amount),0) as saved_amount')
            ->pluck('saved_amount', 'proposal_activity_id')
            ->toArray();

        $actualCol = $this->getActualCol();
        $disbursedSums = [];

        if ($actualCol) {
            $disbursedSums = DB::table('financial_implementations')
                ->where('concept_note_id', $this->conceptNoteId)
                ->groupBy('activity_proposal_id')
                ->selectRaw("activity_proposal_id, COALESCE(SUM($actualCol),0) as disbursed_amount")
                ->pluck('disbursed_amount', 'activity_proposal_id')
                ->toArray();
        }

        $grouped = [];
        $currencyGuess = null;

        foreach ($rows as $r) {
            $planning  = (float) ($r->planning_amount ?? 0);
            $disbursed = (float) ($disbursedSums[$r->activity_id] ?? 0);

            $balance = $planning - $disbursed;
            if ($balance < 0) $balance = 0;

            $savedAmt = (float) ($savedSums[$r->activity_id] ?? 0);

            $pct = ($balance > 0) ? (($savedAmt / $balance) * 100) : 0;
            if ($pct > 100) $pct = 100;

            $isLocked = ($balance > 0 && $savedAmt >= $balance);

            $grouped[$r->outcome_id]['outcome_id'] = $r->outcome_id;
            $grouped[$r->outcome_id]['outcome_name'] = $r->outcome_name;

            $grouped[$r->outcome_id]['outputs'][$r->output_id]['output_id'] = $r->output_id;
            $grouped[$r->outcome_id]['outputs'][$r->output_id]['output_name'] = $r->output_name;

            $grouped[$r->outcome_id]['outputs'][$r->output_id]['activities'][] = [
                'activity_id'      => (int) $r->activity_id,
                'activity_name'    => $r->activity_name,
                'planning_amount'  => $planning,
                'currency'         => $r->currency ?: 'TZS',
                'disbursed_amount' => $disbursed,
                'balance_amount'   => $balance,
                'saved_amount'     => $savedAmt,
                'saved_percent'    => $pct,
                'is_locked'        => $isLocked,
            ];

            if ($currencyGuess === null && !empty($r->currency)) {
                $currencyGuess = $r->currency;
            }
        }

        $final = [];
        foreach ($grouped as $o) {
            $o['outputs'] = array_values($o['outputs']);
            $final[] = $o;
        }

        $this->activities = $final;
        $this->overallCurrency = $currencyGuess ?: 'TZS';
    }

    private function findFirstSelectableActivityId(): ?int
    {
        foreach ($this->activities as $outcome) {
            foreach (($outcome['outputs'] ?? []) as $output) {
                foreach (($output['activities'] ?? []) as $act) {
                    if (empty($act['is_locked'])) return (int) $act['activity_id'];
                }
            }
        }
        foreach ($this->activities as $outcome) {
            foreach (($outcome['outputs'] ?? []) as $output) {
                foreach (($output['activities'] ?? []) as $act) {
                    return (int) $act['activity_id'];
                }
            }
        }
        return null;
    }

    public function selectActivity(int $activityId): void
    {
        $this->selectedActivityId = (int) $activityId;

        $act = DB::table('project_proposal_activities')
            ->where('id', $this->selectedActivityId)
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        $this->plannedAmount   = (float) ($act->planning_amount ?? 0);
        $this->plannedCurrency = $act->currency ?? 'TZS';

        $this->loadSelectedActivityFinance();
        $this->loadSelectedActivitySavedLines();
    }

    private function loadSelectedActivityFinance(): void
    {
        $actualCol = $this->getActualCol();
        $disbursed = 0;

        if ($actualCol && $this->selectedActivityId) {
            $disbursed = (float) DB::table('financial_implementations')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('activity_proposal_id', $this->selectedActivityId)
                ->sum($actualCol);
        }

        $this->actualAmount = $disbursed;

        $bal = $this->plannedAmount - $this->actualAmount;
        $this->balanceAmount = $bal > 0 ? $bal : 0;

        $saved = (float) DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('proposal_activity_id', $this->selectedActivityId)
            ->when($this->financialYear && $this->financialYear !== 'ALL',
                fn($q) => $q->where('planned_year', $this->financialYear)
            )
            ->sum('implementation_amount');

        $this->savedAnnualAmount = $saved;

        $pct = ($this->balanceAmount > 0) ? (($saved / $this->balanceAmount) * 100) : 0;
        if ($pct > 100) $pct = 100;
        $this->savedPercent = $pct;
    }

    private function loadSelectedActivitySavedLines(): void
    {
        if (!$this->selectedActivityId) {
            $this->savedLinesSelected = collect();
            return;
        }

        // IMPORTANT: DO NOT ->toArray(); keep objects for Blade -> access
        $this->savedLinesSelected = DB::table('implementation_plan_lines as l')
            ->leftJoin('project_proposal_indicators as i', 'i.id', '=', 'l.proposal_indicator_id')
            ->where('l.concept_note_id', $this->conceptNoteId)
            ->where('l.proposal_activity_id', $this->selectedActivityId)
            ->when($this->financialYear && $this->financialYear !== 'ALL',
                fn($q) => $q->where('l.planned_year', $this->financialYear)
            )
            ->select([
                'l.id',
                'l.planned_year',
                'l.frequency',
                'i.indicator_name',
                'l.implementation_target',
                'l.implementation_amount',
                'l.implementation_currency',
                'l.created_at',
            ])
            ->orderByDesc('l.id')
            ->get();
    }

    private function calcOverallTotals(): void
    {
        $planned = (float) DB::table('project_proposal_activities')
            ->where('concept_note_id', $this->conceptNoteId)
            ->sum('planning_amount');

        $actualCol = $this->getActualCol();
        $disbursed = 0;

        if ($actualCol) {
            $disbursed = (float) DB::table('financial_implementations')
                ->where('concept_note_id', $this->conceptNoteId)
                ->sum($actualCol);
        }

        $balance = $planned - $disbursed;
        if ($balance < 0) $balance = 0;

        $this->overallPlanned   = $planned;
        $this->overallDisbursed = $disbursed;
        $this->overallBalance   = $balance;
    }

    public function updatedFinancialYear($value): void
    {
        $this->financialYear = $value ?: 'ALL';

        $this->loadPlannedActivities();
        $this->calcOverallTotals();

        if ($this->selectedActivityId) {
            $this->loadSelectedActivityFinance();
            $this->loadSelectedActivitySavedLines();
        }
    }

    private function detectFirstExistingColumn(string $table, array $candidates): ?string
    {
        $db = DB::getDatabaseName();

        foreach ($candidates as $col) {
            $exists = DB::table('information_schema.columns')
                ->where('table_schema', $db)
                ->where('table_name', $table)
                ->where('column_name', $col)
                ->exists();

            if ($exists) return $col;
        }
        return null;
    }

    public function render()
    {
        $requestImplementations = RequestImplementation::where('project_id', $this->conceptNoteId)
            ->latest()
            ->paginate(10, ['*'], 'att_page');

        $financialImplementations = FinancialImplementation::with(['conceptNote', 'output', 'proposalActivity'])
            ->where('concept_note_id', $this->conceptNoteId)
            ->latest()
            ->paginate(10, ['*'], 'fin_page');

        return view('livewire.request-implementation-view-component', [
            'requestImplementations'   => $requestImplementations,
            'financialImplementations' => $financialImplementations,
        ])->layout('layouts.app');
    }
}
