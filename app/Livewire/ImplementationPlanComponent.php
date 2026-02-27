<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\ConceptNote;
use Carbon\Carbon;

class ImplementationPlanComponent extends Component
{
    public int $conceptNoteId;
    public $conceptNote;

    // left panel
    public array $activities = [];
    public ?int $selectedActivityId = null;

    // indicators + targets
    public array $indicatorTargets = [];
    public ?int $selectedIndicatorId = null;
    public ?int $selectedIndicatorTargetId = null;
    public ?array $selectedIndicatorMeta = null;

    // FY
    public array $financialYears = [];
    public ?string $financialYear = null;

    // form
    public string $frequency = 'Annual';
    public ?string $period = null; // ✅ Q1..Q4 / H1..H2
    public array $periodOptions = [];
    public array $selectedPeriodRange = []; // ✅ start/end info for UI

    public $remarks = null;

    // finance
    public float $plannedAmount = 0;
    public ?string $plannedCurrency = null;
    public float $actualAmount = 0;
    public float $balanceAmount = 0;

    public $implementationTarget = null;
    public $implementationAmount = null;
    public string $implementationAmountFormatted = '';
    public ?string $implementationCurrency = null;

    // contribution
    public float $totalTargetValue = 0;
    public float $targetContributionPercent = 0;

    // saved lines
    public array $savedLines = [];
    public ?int $deleteId = null;

    // cache
    private ?string $actualColCache = null;
    private ?string $activityStartColCache = null;
    private ?string $activityEndColCache = null;

    // controls
    public ?int $controlSourceActivityId = null;
    public ?int $controlTargetActivityId = null;
    public ?string $controlPlannedYear = null; // null => all
    public ?string $controlReason = null;
    public ?string $controlFinancingModality = null;
    public ?int $controlSponsorId = null;

    public array $sponsors = [];

    // approval/buttons
    public bool $canApprove = false;
    public bool $canSubmit = false;
    public string $planStatus = 'draft'; // draft|finished|submitted|approved

    // ✅ ZPC decision modal fields
    // public ?string $zpcDecision = null; // ACCEPTED / REJECTED
    // public ?string $zpcComment  = null;

    public function mount($conceptNote): void
    {
        $this->conceptNoteId = (int) $conceptNote;
        $this->conceptNote   = ConceptNote::findOrFail($this->conceptNoteId);

        $this->loadFinancialYears();
        $this->loadSponsors();

        $this->periodOptions = $this->buildPeriodOptions();
        $this->loadActivities();
        $this->loadIndicatorTargets();
        $this->loadSavedLines();
        $this->loadPlanStatus();

        $this->recalcContribution();
        $this->refreshSelectedPeriodRange();
    }

    public function updated($prop): void
    {
        if (in_array($prop, ['financialYear'], true)) {
            $this->periodOptions = $this->buildPeriodOptions();
            $this->refreshSelectedPeriodRange();

            $this->resetSelectionState();
            $this->loadActivities();
            $this->loadIndicatorTargets();
            $this->loadSavedLines();
            $this->recalcContribution();
        }

        if ($prop === 'frequency') {
            $this->period = null;
            $this->periodOptions = $this->buildPeriodOptions();
            $this->refreshSelectedPeriodRange();
        }

        if ($prop === 'period') {
            $this->refreshSelectedPeriodRange();
        }
    }

    private function resetSelectionState(): void
    {
        $this->selectedActivityId = null;
        $this->selectedIndicatorId = null;
        $this->selectedIndicatorTargetId = null;
        $this->selectedIndicatorMeta = null;

        $this->plannedAmount = 0;
        $this->plannedCurrency = null;
        $this->actualAmount = 0;
        $this->balanceAmount = 0;

        $this->implementationCurrency = null;
        $this->implementationTarget = null;
        $this->implementationAmount = null;
        $this->implementationAmountFormatted = '';
        $this->remarks = null;
    }

    // =========================================================
    // Helpers
    // =========================================================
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

    private function loadFinancialYears(): void
    {
        $rows = DB::table('budget_terms')
            ->select(['year', 'status'])
            ->orderByRaw("CASE WHEN status='active' THEN 0 ELSE 1 END")
            ->orderBy('year', 'desc')
            ->get();

        $this->financialYears = $rows->pluck('year')->toArray();
        $this->financialYear  = $this->financialYears[0] ?? null;
        $this->controlPlannedYear = $this->financialYear;
    }

    private function getActualCol(): ?string
    {
        if ($this->actualColCache !== null) return $this->actualColCache;

        $this->actualColCache = $this->detectFirstExistingColumn('financial_implementations', [
            'total_disbursement',
            'total_disburesement',
            'total_disburessement',
            'disbursement_total',
            'disbursed_amount',
            'total_disbursed',
            'paid_amount',
            'amount_paid',
            'actual_amount',
            'amount',
        ]);

        return $this->actualColCache;
    }

    private function controlTableExists(): bool
    {
        try {
            return Schema::hasTable('implementation_activity_controls');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function planLineHasVersioning(): bool
    {
        return Schema::hasColumn('implementation_plan_lines', 'version_no')
            && Schema::hasColumn('implementation_plan_lines', 'is_active');
    }

    private function planLineHasPeriod(): bool
    {
        return Schema::hasColumn('implementation_plan_lines', 'period');
    }

    private function implementationPlansHasColumn(string $col): bool
    {
        return Schema::hasTable('implementation_plans') && Schema::hasColumn('implementation_plans', $col);
    }

    private function getActiveControl(int $activityId): ?object
    {
        if (!$this->controlTableExists()) return null;

        return DB::table('implementation_activity_controls')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('proposal_activity_id', $activityId)
            ->where('is_active', 1)
            ->where(function ($q) {
                $q->whereNull('planned_year');
                if ($this->financialYear) $q->orWhere('planned_year', $this->financialYear);
            })
            ->orderByDesc('id')
            ->first();
    }

    private function isActivityBlocked(int $activityId): bool
    {
        $c = $this->getActiveControl($activityId);
        if (!$c) return false;
        return in_array($c->action, ['LOCK', 'REALLOCATE', 'MERGE'], true);
    }

    private function isActivityFullySaved(int $activityId): bool
    {
        $q = DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('proposal_activity_id', $activityId);

        if ($this->planLineHasVersioning()) {
            $q->where('is_active', 1);
        }

        $saved = (float) $q
            ->when($this->financialYear, fn ($x) => $x->where('planned_year', $this->financialYear))
            ->sum('implementation_amount');

        $planning = (float) DB::table('project_proposal_activities')
            ->where('id', $activityId)
            ->where('concept_note_id', $this->conceptNoteId)
            ->value('planning_amount');

        $actualCol = $this->getActualCol();
        $disbursed = 0;

        if ($actualCol) {
            $disbursed = (float) DB::table('financial_implementations')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('activity_proposal_id', $activityId)
                ->sum($actualCol);
        }

        $balance = $planning - $disbursed;
        if ($balance < 0) $balance = 0;

        return ($balance > 0 && $saved >= $balance);
    }

    // =========================================================
    // ✅ Financial Year helper (Jul -> Jun) + period ranges
    // =========================================================
    private function parseFyStartYear(?string $fy): ?int
    {
        if (!$fy) return null;

        // accepts "2025/26" or "2025-2026" or "2025"
        if (preg_match('/^(\d{4})/', $fy, $m)) {
            return (int)$m[1];
        }
        return null;
    }

    private function buildPeriodOptions(): array
    {
        if (!$this->financialYear) return [];

        $sy = $this->parseFyStartYear($this->financialYear);
        if (!$sy) return [];

        if ($this->frequency === 'Quarterly') {
            return [
                ['code'=>'Q1','label'=>"Q1 (Jul–Sep $sy)"],
                ['code'=>'Q2','label'=>"Q2 (Oct–Dec $sy)"],
                ['code'=>'Q3','label'=>"Q3 (Jan–Mar ".($sy+1).")"],
                ['code'=>'Q4','label'=>"Q4 (Apr–Jun ".($sy+1).")"],
            ];
        }

        if ($this->frequency === 'Semi-Annual') {
            return [
                ['code'=>'H1','label'=>"H1 (Jul–Dec $sy)"],
                ['code'=>'H2','label'=>"H2 (Jan–Jun ".($sy+1).")"],
            ];
        }

        return [];
    }

    private function periodDateRange(?string $fy, string $frequency, ?string $periodCode): ?array
    {
        $sy = $this->parseFyStartYear($fy);
        if (!$sy) return null;

        if ($frequency === 'Quarterly') {
            return match ($periodCode) {
                'Q1' => ['start'=>"$sy-07-01", 'end'=>"$sy-09-30"],
                'Q2' => ['start'=>"$sy-10-01", 'end'=>"$sy-12-31"],
                'Q3' => ['start'=>($sy+1)."-01-01", 'end'=>($sy+1)."-03-31"],
                'Q4' => ['start'=>($sy+1)."-04-01", 'end'=>($sy+1)."-06-30"],
                default => null,
            };
        }

        if ($frequency === 'Semi-Annual') {
            return match ($periodCode) {
                'H1' => ['start'=>"$sy-07-01", 'end'=>"$sy-12-31"],
                'H2' => ['start'=>($sy+1)."-01-01", 'end'=>($sy+1)."-06-30"],
                default => null,
            };
        }

        return null;
    }

    private function refreshSelectedPeriodRange(): void
    {
        $this->selectedPeriodRange = [];

        if (!in_array($this->frequency, ['Quarterly','Semi-Annual'], true)) return;
        if (!$this->period) return;

        $r = $this->periodDateRange($this->financialYear, $this->frequency, $this->period);
        if ($r) {
            $this->selectedPeriodRange = [
                'start' => $r['start'],
                'end'   => $r['end'],
            ];
        }
    }

    // =========================================================
    // Sponsors
    // =========================================================
    private function loadSponsors(): void
    {
        $this->sponsors = [];

        $table = null;
        foreach (['sponsors', 'project_sponsors', 'partners', 'concept_note_partners'] as $t) {
            if (Schema::hasTable($t)) {
                $table = $t;
                break;
            }
        }
        if (!$table) return;

        $nameCol = Schema::hasColumn($table, 'name') ? 'name' : (Schema::hasColumn($table, 'sponsor_name') ? 'sponsor_name' : null);
        if (!$nameCol) return;

        $rows = DB::table($table)
            ->select(['id', DB::raw("$nameCol as name")])
            ->orderBy('id', 'desc')
            ->limit(500)
            ->get();

        $this->sponsors = $rows->map(fn ($r) => ['id' => (int) $r->id, 'name' => (string) $r->name])->toArray();
    }

    // =========================================================
    // Activities list
    // =========================================================
    private function getActivityStartCol(): ?string
    {
        if ($this->activityStartColCache !== null) return $this->activityStartColCache;

        $this->activityStartColCache = $this->detectFirstExistingColumn('project_proposal_activities', [
            'start_date',
            'activity_start_date',
            'proposed_start_date',
            'planned_start_date',
        ]);

        return $this->activityStartColCache;
    }

    private function getActivityEndCol(): ?string
    {
        if ($this->activityEndColCache !== null) return $this->activityEndColCache;

        $this->activityEndColCache = $this->detectFirstExistingColumn('project_proposal_activities', [
            'end_date',
            'activity_end_date',
            'proposed_end_date',
            'planned_end_date',
        ]);

        return $this->activityEndColCache;
    }

    public function loadActivities(): void
    {
        $startCol = $this->getActivityStartCol();
        $endCol   = $this->getActivityEndCol();

        $selectExtra = [];
        if ($startCol) $selectExtra[] = "a.$startCol as proposal_start_date";
        if ($endCol)   $selectExtra[] = "a.$endCol as proposal_end_date";

        $rows = DB::table('project_proposal_activities as a')
            ->join('project_proposal_outputs as o', 'o.id', '=', 'a.project_proposal_output_id')
            ->join('project_proposal_outcomes as oc', 'oc.id', '=', 'o.project_proposal_outcome_id')
            ->where('a.concept_note_id', $this->conceptNoteId)
            ->select(array_merge([
                'oc.id as outcome_id',
                'oc.name as outcome_name',
                'o.id as output_id',
                'o.output as output_name',
                'a.id as activity_id',
                'a.activity_name',
                'a.planning_amount',
                'a.currency',
            ], $selectExtra))
            ->orderBy('oc.id')
            ->orderBy('o.id')
            ->orderBy('a.id')
            ->get();

        $savedBase = DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->conceptNoteId)
            ->when($this->financialYear, fn ($q) => $q->where('planned_year', $this->financialYear));

        if ($this->planLineHasVersioning()) $savedBase->where('is_active', 1);

        $savedSums = (clone $savedBase)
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

        foreach ($rows as $r) {
            $planning  = (float) ($r->planning_amount ?? 0);
            $disbursed = (float) ($disbursedSums[$r->activity_id] ?? 0);
            $balance   = $planning - $disbursed;
            if ($balance < 0) $balance = 0;

            $savedAmt = (float) ($savedSums[$r->activity_id] ?? 0);

            $pct = ($balance > 0) ? (($savedAmt / $balance) * 100) : 0;
            if ($pct > 100) $pct = 100;

            $isLockedAuto = ($balance > 0 && $savedAmt >= $balance);

            $control = $this->getActiveControl((int) $r->activity_id);
            $manualBlocked = $control ? $this->isActivityBlocked((int) $r->activity_id) : false;

            $finalLocked = $isLockedAuto || $manualBlocked;

            // ✅ remaining days (based on proposal end date)
            $remainingDays = null;
            $ps = property_exists($r, 'proposal_start_date') ? $r->proposal_start_date : null;
            $pe = property_exists($r, 'proposal_end_date') ? $r->proposal_end_date : null;
            if ($pe) {
                try {
                    $remainingDays = Carbon::now()->startOfDay()->diffInDays(Carbon::parse($pe)->startOfDay(), false);
                } catch (\Throwable $e) {
                    $remainingDays = null;
                }
            }

            $grouped[$r->outcome_id]['outcome_id'] = $r->outcome_id;
            $grouped[$r->outcome_id]['outcome_name'] = $r->outcome_name;

            $grouped[$r->outcome_id]['outputs'][$r->output_id]['output_id'] = $r->output_id;
            $grouped[$r->outcome_id]['outputs'][$r->output_id]['output_name'] = $r->output_name;

            $grouped[$r->outcome_id]['outputs'][$r->output_id]['activities'][] = [
                'activity_id'      => (int) $r->activity_id,
                'activity_name'    => (string) $r->activity_name,
                'planning_amount'  => $planning,
                'currency'         => (string) $r->currency,
                'disbursed_amount' => $disbursed,
                'balance_amount'   => $balance,
                'saved_amount'     => $savedAmt,
                'saved_percent'    => $pct,
                'is_locked'        => $finalLocked,
                'lock_type'        => $isLockedAuto ? 'AUTO_100' : ($manualBlocked ? 'MANUAL' : null),
                'control_action'   => $control->action ?? null,
                'control_reason'   => $control->reason ?? null,
                'control_target'   => $control->target_activity_id ?? null,

                // ✅ proposal dates + remaining
                'proposal_start_date' => $ps,
                'proposal_end_date'   => $pe,
                'remaining_days'      => $remainingDays,
            ];
        }

        $final = [];
        foreach ($grouped as $o) {
            $o['outputs'] = array_values($o['outputs']);
            $final[] = $o;
        }

        $this->activities = $final;
    }

    // =========================================================
    // Select activity
    // =========================================================
    public function selectActivity($activityId): void
    {
        $this->selectedActivityId = (int) $activityId;

        if ($this->isActivityBlocked($this->selectedActivityId)) {
            $c = $this->getActiveControl($this->selectedActivityId);

            $msg = 'This activity is locked and cannot be planned.';
            if ($c && $c->action === 'REALLOCATE' && $c->target_activity_id) $msg = 'This activity is reallocated. Please plan on the target activity.';
            if ($c && $c->action === 'MERGE' && $c->target_activity_id) $msg = 'This activity was merged. Please plan on the merged activity.';

            $this->dispatch('swal:warning', title: $msg);
            $this->selectedActivityId = null;
            return;
        }

        $this->selectedIndicatorId = null;
        $this->selectedIndicatorTargetId = null;
        $this->selectedIndicatorMeta = null;

        $act = DB::table('project_proposal_activities')
            ->where('id', $this->selectedActivityId)
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        $this->plannedAmount   = (float) ($act->planning_amount ?? 0);
        $this->plannedCurrency = $act->currency ?? null;

        $this->implementationCurrency = $this->plannedCurrency;

        $this->loadFinancialSummary();

        $this->implementationAmount = $this->balanceAmount;
        $this->implementationAmountFormatted = number_format((float) $this->implementationAmount, 2, '.', ',');

        $this->implementationTarget = null;
        $this->remarks = null;

        $this->recalcContribution();

        if ($this->isActivityFullySaved($this->selectedActivityId)) {
            $this->dispatch('swal:warning', title: 'This activity is already fully planned (100%). Cannot select again.');
        }
    }

    private function loadFinancialSummary(): void
    {
        if (!$this->selectedActivityId) {
            $this->actualAmount = 0;
            $this->balanceAmount = 0;
            return;
        }

        $actualCol = $this->getActualCol();
        $disbursed = 0;

        if ($actualCol) {
            $disbursed = (float) DB::table('financial_implementations')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('activity_proposal_id', $this->selectedActivityId)
                ->sum($actualCol);
        }

        $this->actualAmount = $disbursed;
        $this->balanceAmount = (float) $this->plannedAmount - (float) $this->actualAmount;
        if ($this->balanceAmount < 0) $this->balanceAmount = 0;
    }

    // =========================================================
    // Indicators list
    // =========================================================
    private function loadIndicatorTargets(): void
    {
        $this->indicatorTargets = DB::table('project_proposal_indicator_targets as t')
            ->leftJoin('project_proposal_indicators as i', function ($join) {
                $join->on('i.id', '=', 't.project_proposal_indicator_id');
                $join->on('i.concept_note_id', '=', 't.concept_note_id');
            })
            ->where('t.concept_note_id', $this->conceptNoteId)
            ->select([
                'i.id as indicator_id',
                DB::raw("COALESCE(i.indicator_name,'(Indicator missing)') as indicator_name"),
                'i.baseline_value',
                'i.baseline_unit',
                'i.target_value as proposal_target_value',
                'i.target_unit as proposal_target_unit',
                't.id as indicator_target_id',
                't.target_value',
                't.target_unit',
                't.target_year',
            ])
            ->orderBy('t.id', 'asc')
            ->get()
            ->map(function ($r) {
                return [
                    'indicator_id' => (int) $r->indicator_id,
                    'indicator_target_id' => $r->indicator_target_id ? (int) $r->indicator_target_id : null,
                    'indicator_name' => (string) $r->indicator_name,
                    'baseline_value' => $r->baseline_value,
                    'baseline_unit' => $r->baseline_unit,
                    'target_value' => $r->target_value ?? $r->proposal_target_value,
                    'target_unit'  => $r->target_unit ?? $r->proposal_target_unit,
                    'target_year'  => $r->target_year,
                ];
            })
            ->toArray();

        $this->totalTargetValue = 0;
        foreach ($this->indicatorTargets as $r) {
            $this->totalTargetValue += (float) ($r['target_value'] ?? 0);
        }
    }

    public function selectIndicator($indicatorId, $indicatorTargetId = null): void
    {
        $this->selectedIndicatorId = (int) $indicatorId;
        $this->selectedIndicatorTargetId = $indicatorTargetId ? (int) $indicatorTargetId : null;

        $meta = null;
        foreach ($this->indicatorTargets as $r) {
            if ((int) $r['indicator_id'] === (int) $this->selectedIndicatorId
                && (int) ($r['indicator_target_id'] ?? 0) === (int) ($this->selectedIndicatorTargetId ?? 0)
            ) {
                $meta = $r;
                break;
            }
        }

        $this->selectedIndicatorMeta = $meta;
        $this->implementationTarget = (float) ($meta['target_value'] ?? 0);
        $this->recalcContribution();
    }

    private function recalcContribution(): void
    {
        $annual = (float) ($this->implementationTarget ?? 0);
        $total  = (float) ($this->totalTargetValue ?? 0);

        $this->targetContributionPercent = ($total > 0)
            ? (($annual / $total) * 100)
            : 0;
    }

    // =========================================================
    // Amount formatting
    // =========================================================
    public function updatedImplementationAmountFormatted($value): void
    {
        $clean = preg_replace('/[^0-9.]/', '', (string) $value);
        $this->implementationAmount = $clean !== '' ? (float) $clean : null;

        if ($this->implementationAmount !== null) {
            $this->implementationAmountFormatted = number_format((float) $this->implementationAmount, 2, '.', ',');
        } else {
            $this->implementationAmountFormatted = '';
        }
    }

    // =========================================================
    // Validation
    // =========================================================
    protected function rules(): array
    {
        $rules = [
            'financialYear'           => ['required'],
            'frequency'               => ['required'],
            'implementationCurrency'  => ['required'],
            'implementationAmount'    => ['required', 'numeric', 'min:0.01'],
            'implementationTarget'    => ['required', 'numeric', 'min:0.01'],
            'selectedActivityId'      => ['required'],
            'selectedIndicatorId'     => ['required'],
        ];

        if (in_array($this->frequency, ['Quarterly','Semi-Annual'], true)) {
            $rules['period'] = ['required'];
        }

        return $rules;
    }

    // =========================================================
    // Save plan line
    // =========================================================
    public function addPlanLine(): void
    {
        if (!$this->selectedActivityId) {
            $this->dispatch('swal:warning', title: 'Select an activity first.');
            return;
        }

        if ($this->isActivityBlocked((int) $this->selectedActivityId)) {
            $this->dispatch('swal:warning', title: 'This activity is locked/reallocated/merged. Cannot add new lines.');
            return;
        }

        if (!$this->selectedIndicatorId) {
            $this->dispatch('swal:warning', title: 'Select an indicator first.');
            return;
        }

        $this->validate();

        $this->loadFinancialSummary();

        if ((float) $this->implementationAmount > (float) $this->balanceAmount) {
            $this->dispatch('swal:warning', title: 'Implementation amount cannot exceed Balance.');
            return;
        }

        if ($this->isActivityFullySaved($this->selectedActivityId)) {
            $this->dispatch('swal:warning', title: 'This activity is already fully planned (100%).');
            return;
        }

        $ind = DB::table('project_proposal_indicators')
            ->where('id', (int) $this->selectedIndicatorId)
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        if (!$ind) {
            $this->dispatch('swal:warning', title: 'Indicator not found.');
            return;
        }

        $act = DB::table('project_proposal_activities as a')
            ->join('project_proposal_outputs as o', 'o.id', '=', 'a.project_proposal_output_id')
            ->join('project_proposal_outcomes as oc', 'oc.id', '=', 'o.project_proposal_outcome_id')
            ->where('a.id', $this->selectedActivityId)
            ->where('a.concept_note_id', $this->conceptNoteId)
            ->select([
                'oc.id as outcome_id',
                'o.id as output_id',
                'a.planning_amount',
                'a.currency',
            ])
            ->first();

        $planId = $this->getOrCreatePlanId();

        $nextVersion = 1;
        if ($this->planLineHasVersioning()) {
            $nextVersion = (int) DB::table('implementation_plan_lines')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('implementation_plan_id', $planId)
                ->max('version_no');
            $nextVersion = $nextVersion ? ($nextVersion + 1) : 1;
        }

        $insert = [
            'implementation_plan_id' => $planId,
            'concept_note_id'        => $this->conceptNoteId,

            'proposal_outcome_id'          => $act->outcome_id ?? null,
            'proposal_output_id'           => $act->output_id ?? null,
            'proposal_activity_id'         => $this->selectedActivityId,
            'proposal_indicator_id'        => (int) $this->selectedIndicatorId,
            'proposal_indicator_target_id' => $this->selectedIndicatorTargetId ? (int) $this->selectedIndicatorTargetId : null,

            'proposal_baseline'     => trim(($ind->baseline_value ?? '') . ' ' . ($ind->baseline_unit ?? '')) ?: null,
            'proposal_target'       => trim(($ind->target_value ?? '') . ' ' . ($ind->target_unit ?? '')) ?: null,

            'proposal_planned_amount'    => $act->planning_amount ?? null,
            'proposal_planned_currency'  => $act->currency ?? null,

            'planned_year' => $this->financialYear,
            'frequency'    => $this->frequency,

            'implementation_target'   => $this->implementationTarget,
            'implementation_amount'   => $this->implementationAmount,
            'implementation_currency' => $this->implementationCurrency,

            'remarks'    => $this->remarks,
            'created_by' => auth()->id(),

            'version_no' => $this->planLineHasVersioning() ? $nextVersion : null,
            'is_active'  => $this->planLineHasVersioning() ? 1 : null,

            'created_at' => now(),
            'updated_at' => now(),
        ];

        // ✅ store period if column exists
        if ($this->planLineHasPeriod()) {
            $insert['period'] = $this->period;
        }

        DB::table('implementation_plan_lines')->insert($insert);

        // ✅ IMPORTANT: if previously finished, and user changes plan, status should go back to draft
        $this->setPlanStatusDraftIfWasFinished();

        $this->loadSavedLines();
        $this->loadActivities();
        $this->loadPlanStatus();

        $this->dispatch('swal:success', title: 'Saved successfully.');
    }

    private function getOrCreatePlanId(): int
    {
        $plan = DB::table('implementation_plans')
            ->where('concept_note_id', $this->conceptNoteId)
            ->first();

        if ($plan) return (int) $plan->id;

        return (int) DB::table('implementation_plans')->insertGetId([
            'concept_note_id' => $this->conceptNoteId,
            'created_by'      => auth()->id(),
            'status'          => 'draft',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    public function loadSavedLines(): void
    {
        $q = DB::table('implementation_plan_lines as l')
            ->leftJoin('project_proposal_activities as a', 'a.id', '=', 'l.proposal_activity_id')
            ->leftJoin('project_proposal_indicators as i', 'i.id', '=', 'l.proposal_indicator_id')
            ->where('l.concept_note_id', $this->conceptNoteId)
            ->when($this->financialYear, fn ($x) => $x->where('l.planned_year', $this->financialYear));

        if ($this->planLineHasVersioning()) {
            $q->where('l.is_active', 1);
        }

        $select = [
            'l.id',
            'l.version_no',
            'l.planned_year',
            'l.frequency',
            'a.activity_name',
            'i.indicator_name',
            'l.proposal_baseline',
            'l.proposal_target',
            'l.proposal_planned_amount',
            'l.proposal_planned_currency',
            'l.implementation_target',
            'l.implementation_amount',
            'l.implementation_currency',
            'l.remarks',
            'l.created_at',
        ];

        if ($this->planLineHasPeriod()) {
            $select[] = 'l.period';
        }

        $rows = $q->select($select)
            ->orderByDesc('l.id')
            ->get();

        $balance = (float) $this->balanceAmount;
        $this->savedLines = $rows->map(function ($r) use ($balance) {
            $amt = (float) ($r->implementation_amount ?? 0);
            $pct = ($balance > 0) ? round(($amt / $balance) * 100, 0) : 0;

            return [
                'id' => (int) $r->id,
                'version_no' => $r->version_no,
                'planned_year' => $r->planned_year,
                'frequency' => $r->frequency,
                'period' => property_exists($r, 'period') ? $r->period : null,
                'activity_name' => $r->activity_name,
                'indicator_name' => $r->indicator_name,
                'proposal_baseline' => $r->proposal_baseline,
                'proposal_target' => $r->proposal_target,
                'proposal_planned_amount' => $r->proposal_planned_amount,
                'proposal_planned_currency' => $r->proposal_planned_currency,
                'implementation_target' => $r->implementation_target,
                'implementation_amount' => $r->implementation_amount,
                'implementation_currency' => $r->implementation_currency,
                'remarks' => $r->remarks,
                'created_at' => $r->created_at,
                'impl_pct' => $pct,
            ];
        })->toArray();
    }

    public function confirmDelete($id): void
    {
        $this->deleteId = (int) $id;
        $this->dispatch('show-delete-modal');
    }

    public function deleteConfirmed(): void
    {
        if (!$this->deleteId) return;

        if ($this->planLineHasVersioning()) {
            DB::table('implementation_plan_lines')
                ->where('id', $this->deleteId)
                ->where('concept_note_id', $this->conceptNoteId)
                ->update(['is_active' => 0, 'updated_at' => now()]);
        } else {
            DB::table('implementation_plan_lines')
                ->where('id', $this->deleteId)
                ->where('concept_note_id', $this->conceptNoteId)
                ->delete();
        }

        // ✅ if previously finished, and user deletes/changes plan, status back to draft
        $this->setPlanStatusDraftIfWasFinished();

        $this->deleteId = null;

        $this->loadSavedLines();
        $this->loadActivities();
        $this->loadPlanStatus();

        $this->dispatch('hide-delete-modal');
    }

    // =========================================================
    // Plan Status + Permissions
    // =========================================================
    private function loadPlanStatus(): void
    {
        $plan = DB::table('implementation_plans')->where('concept_note_id', $this->conceptNoteId)->first();
        $this->planStatus = $plan->status ?? 'draft';

        $u = auth()->user();

        // ✅ Use Spatie roles (change the role names to match your system)
        $this->canSubmit  = $u?->hasAnyRole(['Admin','Super admin','MDA Planning Officer','DPPR','PS','ES']) ?? false;
        $this->canApprove = $u?->hasAnyRole(['Admin','Super admin','Chairman ZPC','NP Commissioner','ZPC Planning Officer','ZPC Head of Sectors']) ?? false;
    }

    private function setPlanStatusDraftIfWasFinished(): void
    {
        $planId = $this->getOrCreatePlanId();
        $plan = DB::table('implementation_plans')->where('id', $planId)->first();
        if (!$plan) return;

        if (in_array(($plan->status ?? 'draft'), ['finished'], true)) {
            DB::table('implementation_plans')
                ->where('id', $planId)
                ->update(['status' => 'draft', 'updated_at' => now()]);
        }
    }

    // =========================================================
    // ✅ FINISH BUTTON: insert into implementation_plan_approvals
    // =========================================================
    public function finishPlan(): void
    {
        if (!$this->canSubmit) {
            $this->dispatch('swal:warning', title: 'You are not allowed to finish.');
            return;
        }

        $planId = $this->getOrCreatePlanId();
        $hash = $this->computePlanHash($planId);

        DB::transaction(function () use ($planId, $hash) {

            DB::table('implementation_plans')
                ->where('id', $planId)
                ->update([
                    'status'     => 'finished',
                    'updated_at' => now(),
                ]);

            $latest = DB::table('implementation_plan_approvals')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('implementation_plan_id', $planId)
                ->orderByDesc('id')
                ->first();

            if (!$latest) {
                DB::table('implementation_plan_approvals')->insert([
                    'concept_note_id' => $this->conceptNoteId,
                    'implementation_plan_id' => $planId,
                    'status' => 'DRAFT',
                    'revision_no' => 1,
                    'plan_hash' => $hash,
                    'finished_by' => auth()->id(),
                    'finished_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return;
            }

            $latestHash = $latest->plan_hash ?? null;
            if ($latestHash !== $hash) {
                $nextRev = (int)($latest->revision_no ?? 1) + 1;

                DB::table('implementation_plan_approvals')->insert([
                    'concept_note_id' => $this->conceptNoteId,
                    'implementation_plan_id' => $planId,
                    'status' => 'DRAFT',
                    'revision_no' => $nextRev,
                    'plan_hash' => $hash,
                    'finished_by' => auth()->id(),
                    'finished_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return;
            }

            DB::table('implementation_plan_approvals')
                ->where('id', $latest->id)
                ->update([
                    'finished_by' => auth()->id(),
                    'finished_at' => now(),
                    'updated_at'  => now(),
                ]);
        });

        $this->loadPlanStatus();
        $this->dispatch('swal:success', title: 'Finished. Approval draft created/updated.');
    }

    private function computePlanHash(int $planId): string
    {
        $q = DB::table('implementation_plan_lines')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('implementation_plan_id', $planId);

        if ($this->planLineHasVersioning()) $q->where('is_active', 1);
        if ($this->financialYear) $q->where('planned_year', $this->financialYear);

        $cols = [
            'proposal_activity_id',
            'proposal_indicator_id',
            'planned_year',
            'frequency',
            'implementation_target',
            'implementation_amount',
            'implementation_currency',
        ];

        if ($this->planLineHasPeriod()) {
            $cols[] = 'period';
        }

        $lines = $q->select($cols)
            ->orderBy('proposal_activity_id')
            ->orderBy('proposal_indicator_id')
            ->get()
            ->map(function ($r) {
                $parts = [
                    $r->proposal_activity_id,
                    $r->proposal_indicator_id,
                    $r->planned_year,
                    $r->frequency,
                    (string)$r->implementation_target,
                    (string)$r->implementation_amount,
                    (string)$r->implementation_currency,
                ];
                if (property_exists($r, 'period')) $parts[] = (string)$r->period;
                return implode('|', $parts);
            })
            ->toArray();

        return hash('sha256', implode('||', $lines));
    }

    // =========================================================
    // Submit
    // =========================================================
    public function submitPlan(): void
    {
        if (!$this->canSubmit) {
            $this->dispatch('swal:warning', title: 'You are not allowed to submit.');
            return;
        }

        $planId = $this->getOrCreatePlanId();

        DB::transaction(function () use ($planId) {
            DB::table('implementation_plans')
                ->where('id', $planId)
                ->update([
                    'status' => 'submitted',
                    'updated_at' => now(),
                ]);

            DB::table('concept_notes')
                ->where('id', $this->conceptNoteId)
                ->update([
                    'requested_status' => 11,
                    'updated_at' => now(),
                ]);

            $latest = DB::table('implementation_plan_approvals')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('implementation_plan_id', $planId)
                ->orderByDesc('id')
                ->first();

            if ($latest) {
                DB::table('implementation_plan_approvals')
                    ->where('id', $latest->id)
                    ->update([
                        'status' => 'SUBMITTED',
                        'submitted_by' => auth()->id(),
                        'submitted_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        });

        $this->loadPlanStatus();
        $this->dispatch('swal:success', title: 'Submitted to ZPC successfully.');
    }

    // =========================================================
    // ✅ APPROVE ZPC-ME: OPEN MODAL + SUBMIT DECISION
    // =========================================================





    // =========================================================
    // Controls: OPEN MODALS
    // =========================================================
    public function openLockModal(int $activityId): void
    {
        $this->controlSourceActivityId = $activityId;
        $this->controlTargetActivityId = null;
        $this->controlReason = null;
        $this->controlPlannedYear = $this->financialYear;
        $this->controlFinancingModality = null;
        $this->controlSponsorId = null;

        $this->dispatch('show-lock-modal');
    }

    public function openReallocateModal(int $activityId): void
    {
        $this->controlSourceActivityId = $activityId;
        $this->controlTargetActivityId = null;
        $this->controlReason = null;
        $this->controlPlannedYear = $this->financialYear;

        $this->controlFinancingModality = $this->getDefaultModalityFromConcept();
        $this->controlSponsorId = null;

        $this->dispatch('show-reallocate-modal');
    }

    public function openMergeModal(int $activityId): void
    {
        $this->controlSourceActivityId = $activityId;
        $this->controlTargetActivityId = null;
        $this->controlReason = null;
        $this->controlPlannedYear = $this->financialYear;

        $this->controlFinancingModality = $this->getDefaultModalityFromConcept();
        $this->controlSponsorId = null;

        $this->dispatch('show-merge-modal');
    }

    private function getDefaultModalityFromConcept(): ?string
    {
        if (!Schema::hasTable('concept_note_finance_arrangement')) return null;

        return DB::table('concept_note_finance_arrangement')
            ->where('concept_note_id', $this->conceptNoteId)
            ->value('financing_modality');
    }

    // =========================================================
    // Controls: APPLY LOCK / REALLOCATE / MERGE
    // =========================================================
    public function applyLock(): void
    {
        if (!$this->controlTableExists()) {
            $this->dispatch('swal:warning', title: 'Controls table not found. Run migration.');
            return;
        }
        if (!$this->controlSourceActivityId) return;

        $year = $this->controlPlannedYear ?: null;

        DB::transaction(function () use ($year) {
            DB::table('implementation_activity_controls')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('proposal_activity_id', $this->controlSourceActivityId)
                ->where('is_active', 1)
                ->update(['is_active' => 0, 'updated_at' => now()]);

            DB::table('implementation_activity_controls')->insert([
                'concept_note_id' => $this->conceptNoteId,
                'proposal_activity_id' => $this->controlSourceActivityId,
                'planned_year' => $year,
                'action' => 'LOCK',
                'target_activity_id' => null,
                'financing_modality' => null,
                'sponsor_id' => null,
                'reason' => $this->controlReason,
                'is_active' => 1,
                'created_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        if ($this->selectedActivityId && (int) $this->selectedActivityId === (int) $this->controlSourceActivityId) {
            $this->selectedActivityId = null;
        }

        $this->loadActivities();
        $this->loadSavedLines();

        $this->dispatch('hide-lock-modal');
        $this->dispatch('swal:success', title: 'Locked successfully.');
    }

    public function applyReallocate(): void
    {
        if (!$this->controlTableExists()) {
            $this->dispatch('swal:warning', title: 'Controls table not found. Run migration.');
            return;
        }

        if (!$this->controlSourceActivityId) return;

        if (!$this->controlTargetActivityId) {
            $this->dispatch('swal:warning', title: 'Select a target activity.');
            return;
        }

        if ((int) $this->controlTargetActivityId === (int) $this->controlSourceActivityId) {
            $this->dispatch('swal:warning', title: 'Target activity must be different.');
            return;
        }

        $year = $this->controlPlannedYear ?: null;

        DB::transaction(function () use ($year) {
            DB::table('implementation_activity_controls')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('proposal_activity_id', $this->controlSourceActivityId)
                ->where('is_active', 1)
                ->update(['is_active' => 0, 'updated_at' => now()]);

            DB::table('implementation_activity_controls')->insert([
                'concept_note_id' => $this->conceptNoteId,
                'proposal_activity_id' => $this->controlSourceActivityId,
                'planned_year' => $year,
                'action' => 'REALLOCATE',
                'target_activity_id' => $this->controlTargetActivityId,
                'financing_modality' => $this->controlFinancingModality,
                'sponsor_id' => $this->controlSponsorId,
                'reason' => $this->controlReason,
                'is_active' => 1,
                'created_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        if ($this->selectedActivityId && (int) $this->selectedActivityId === (int) $this->controlSourceActivityId) {
            $this->selectedActivityId = null;
        }

        $this->loadActivities();
        $this->loadSavedLines();

        $this->dispatch('hide-reallocate-modal');
        $this->dispatch('swal:success', title: 'Reallocated successfully.');
    }

    public function applyMerge(): void
    {
        if (!$this->controlTableExists()) {
            $this->dispatch('swal:warning', title: 'Controls table not found. Run migration.');
            return;
        }

        if (!$this->controlSourceActivityId) return;

        if (!$this->controlTargetActivityId) {
            $this->dispatch('swal:warning', title: 'Select a target activity.');
            return;
        }

        if ((int) $this->controlTargetActivityId === (int) $this->controlSourceActivityId) {
            $this->dispatch('swal:warning', title: 'Target activity must be different.');
            return;
        }

        $year = $this->controlPlannedYear ?: null;

        DB::transaction(function () use ($year) {

            DB::table('implementation_activity_controls')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('proposal_activity_id', $this->controlSourceActivityId)
                ->where('is_active', 1)
                ->update(['is_active' => 0, 'updated_at' => now()]);

            $controlId = DB::table('implementation_activity_controls')->insertGetId([
                'concept_note_id' => $this->conceptNoteId,
                'proposal_activity_id' => $this->controlSourceActivityId,
                'planned_year' => $year,
                'action' => 'MERGE',
                'target_activity_id' => $this->controlTargetActivityId,
                'financing_modality' => $this->controlFinancingModality,
                'sponsor_id' => $this->controlSponsorId,
                'reason' => $this->controlReason,
                'is_active' => 1,
                'created_by' => auth()->id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $linesQ = DB::table('implementation_plan_lines')
                ->where('concept_note_id', $this->conceptNoteId)
                ->where('proposal_activity_id', $this->controlSourceActivityId);

            if ($year) $linesQ->where('planned_year', $year);
            if ($this->planLineHasVersioning()) $linesQ->where('is_active', 1);

            $lines = $linesQ->get();

            foreach ($lines as $ln) {
                if ($this->planLineHasVersioning()) {
                    DB::table('implementation_plan_lines')
                        ->where('id', $ln->id)
                        ->update([
                            'is_active' => 0,
                            'control_action' => 'MERGE',
                            'control_id' => $controlId,
                            'updated_at' => now(),
                        ]);
                }

                $new = (array) $ln;
                unset($new['id']);
                $new['proposal_activity_id'] = $this->controlTargetActivityId;
                $new['remarks'] = trim((string) ($ln->remarks ?? '') . " | merged from activity #{$this->controlSourceActivityId}");
                $new['created_by'] = auth()->id();
                $new['created_at'] = now();
                $new['updated_at'] = now();

                if ($this->planLineHasVersioning()) {
                    $new['is_active'] = 1;
                    $new['version_no'] = ((int) ($ln->version_no ?? 0)) + 1;
                    $new['control_action'] = 'MERGE';
                    $new['control_id'] = $controlId;
                }

                DB::table('implementation_plan_lines')->insert($new);
            }
        });

        if ($this->selectedActivityId && (int) $this->selectedActivityId === (int) $this->controlSourceActivityId) {
            $this->selectedActivityId = null;
        }

        $this->setPlanStatusDraftIfWasFinished();

        $this->loadActivities();
        $this->loadSavedLines();
        $this->loadPlanStatus();

        $this->dispatch('hide-merge-modal');
        $this->dispatch('swal:success', title: 'Merged successfully (history kept).');
    }

    public function deactivateControl(int $activityId): void
    {
        if (!$this->controlTableExists()) {
            $this->dispatch('swal:warning', title: 'Controls table not found. Run migration first.');
            return;
        }

        DB::table('implementation_activity_controls')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('proposal_activity_id', $activityId)
            ->where('is_active', 1)
            ->update(['is_active' => 0, 'updated_at' => now()]);

        $this->loadActivities();
        $this->dispatch('swal:success', title: 'Unlocked successfully.');
    }

    public function render()
    {
        return view('livewire.implementation-plan-component')
            ->layout('layouts.app');
    }
}
