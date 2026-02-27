<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Shared\Traits\HasGlobalFilters;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HomeComponent extends Component
{
    use HasGlobalFilters;

    public array $cards = [];

    public array $plannedByCurrency = [];
    public array $requestedByCurrency = [];
    public array $disbursedByCurrency = [];
    public array $expenditureByCurrency = [];
    public array $balanceByCurrency = [];

    public array $modalityLabels = [];
    public array $modalitySeries = [];
    public array $modalityCountSeries = [];

    public array $chartMonths = [];
    public array $chartPlanned = [];
    public array $chartDisbursed = [];

    public array $pieLabels = ['Strategic', 'Other'];
    public array $pieSeries = [0, 0];

    public $sectorSummary = [];

    public array $modalityCharts = [];

    public function mount(): void
    {
        $this->initGlobalFilters();
        $this->refresh();
    }

    public function updated($prop): void
    {
        if (in_array($prop, ['fy', 'sector_id', 'institution_id'], true)) {
            $this->refresh();
        }
    }

    // =========================
    // Helpers
    // =========================
    private function firstExistingColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) return $col;
        }
        return null;
    }

    private function sumExpr(string $alias, ?string $col): string
    {
        if (!$col) return "0";
        return "COALESCE(SUM($alias.$col),0)";
    }

    // =====================================================
    // Base Queries (filters + permission applied)
    // =====================================================
    private function conceptBase()
    {
        $q = DB::table('concept_notes');

        // FY
        if ($this->fy) {
            $q->whereRaw("COALESCE(YEAR(startdate), YEAR(created_at)) = ?", [(int)$this->fy]);
        }

        // Sector filter (institution_sector)
        if ($this->sector_id) {
            $q->whereIn(DB::raw("CAST(TRIM(organization_name) AS UNSIGNED)"), function ($sub) {
                $sub->select('institution_id')
                    ->from('institution_sector')
                    ->where('sector_id', $this->sector_id);
            });
        }

        // Institution filter
        if ($this->institution_id) {
            $q->whereRaw("CAST(TRIM(organization_name) AS UNSIGNED) = ?", [(int)$this->institution_id]);
        }

        // Permission restriction
        $allowed = $this->allowedInstitutionIdsForUser(); // from trait
        if (!empty($allowed)) {
            $q->whereIn(DB::raw("CAST(TRIM(organization_name) AS UNSIGNED)"), $allowed);
        }

        return $q;
    }

    private function financeArrangementBase()
    {
        $q = DB::table('concept_note_finance_arrangement as fa')
            ->join('concept_notes as cn', 'cn.id', '=', 'fa.concept_note_id');

        if ($this->fy) {
            $q->whereRaw("COALESCE(YEAR(cn.startdate), YEAR(cn.created_at)) = ?", [(int)$this->fy]);
        }

        if ($this->sector_id) {
            $q->whereIn(DB::raw("CAST(TRIM(cn.organization_name) AS UNSIGNED)"), function ($sub) {
                $sub->select('institution_id')
                    ->from('institution_sector')
                    ->where('sector_id', $this->sector_id);
            });
        }

        if ($this->institution_id) {
            $q->whereRaw("CAST(TRIM(cn.organization_name) AS UNSIGNED) = ?", [(int)$this->institution_id]);
        }

        $allowed = $this->allowedInstitutionIdsForUser();
        if (!empty($allowed)) {
            $q->whereIn(DB::raw("CAST(TRIM(cn.organization_name) AS UNSIGNED)"), $allowed);
        }

        return $q;
    }

    private function financialImplBase()
    {
        $q = DB::table('financial_implementations as fi')
            ->join('concept_notes as cn', 'cn.id', '=', 'fi.concept_note_id');

        if ($this->fy) {
            $q->whereRaw("COALESCE(YEAR(cn.startdate), YEAR(cn.created_at)) = ?", [(int)$this->fy]);
        }

        if ($this->sector_id) {
            $q->whereIn(DB::raw("CAST(TRIM(cn.organization_name) AS UNSIGNED)"), function ($sub) {
                $sub->select('institution_id')
                    ->from('institution_sector')
                    ->where('sector_id', $this->sector_id);
            });
        }

        if ($this->institution_id) {
            $q->whereRaw("CAST(TRIM(cn.organization_name) AS UNSIGNED) = ?", [(int)$this->institution_id]);
        }

        $allowed = $this->allowedInstitutionIdsForUser();
        if (!empty($allowed)) {
            $q->whereIn(DB::raw("CAST(TRIM(cn.organization_name) AS UNSIGNED)"), $allowed);
        }

        return $q;
    }

    private function buildCard1(string $title, string $icon, string $typeValue): array
    {
        $base = $this->conceptBase()->where('type', $typeValue);

        $total = (clone $base)->count();
        $completed = (clone $base)->where('process_status', 6)->count();
        $ongoing = max(0, $total - $completed);

        $ongoingPct = $total ? round(($ongoing / $total) * 100, 1) : 0;
        $completedPct = $total ? round(($completed / $total) * 100, 1) : 0;

        return [
            'title' => $title,
            'icon' => $icon,
            'total' => (int)$total,
            'ongoing' => (int)$ongoing,
            'completed' => (int)$completed,
            'ongoing_pct' => $ongoingPct,
            'completed_pct' => $completedPct,
        ];
    }

   private function buildCard(
    string $title,
    string $icon,
    string $typeValue,
    ?callable $ongoingRule = null,
    ?callable $completedRule = null
): array {
    $base = $this->conceptBase()->where('type', $typeValue);

    $total = (clone $base)->count();

    // completed
    $completedQ = (clone $base);
    if ($completedRule) {
        $completedRule($completedQ);
    } else {
        $completedQ->where('process_status', 6);
    }
    $completed = $completedQ->count();

    // ongoing
    $ongoingQ = (clone $base);
    if ($ongoingRule) {
        $ongoingRule($ongoingQ);
        $ongoing = $ongoingQ->count();
    } else {
        $ongoing = max(0, $total - $completed);
    }

    $ongoingPct = $total ? round(($ongoing / $total) * 100, 1) : 0;
    $completedPct = $total ? round(($completed / $total) * 100, 1) : 0;

    return [
        'title' => $title,
        'icon' => $icon,
        'total' => (int)$total,
        'ongoing' => (int)$ongoing,
        'completed' => (int)$completed,
        'ongoing_pct' => $ongoingPct,
        'completed_pct' => $completedPct,
    ];
}



    public function refresh(): void
    {
        // ===== Cards =====
        $this->cards = [
            $this->buildCard(
                'Concept Notes',
                'fa fa-sticky-note',
                'National Concept Note',
                ongoingRule: function ($q) {
                    $q->where('propose_status', 0);
                },
                completedRule: function ($q) {
                    $q->where('process_status', 6)
                    ->where('propose_status', 1);
                }
            ),

            $this->buildCard(
                    'Proposals',
                    'fa fa-file-text',
                    'Proposal Note',
                    ongoingRule: function ($q) {
                        $q->where('propose_status', 1);
                    },
                    completedRule: function ($q) {
                        $q->where('process_status', 6)
                        ->where('propose_status', 2);
                    }
                ),

                $this->buildCard(
                    'Projects',
                    'fa fa-file-text',
                    'Project',
                    ongoingRule: function ($q) {
                        $q->where('process_status','!=', 6);
                    },
                    completedRule: function ($q) {
                        $q->where('process_status', 6);
                    }
                ),

            $this->buildCard('Programs', 'fa fa-sitemap', 'Program'),
        ];

        // ===== Planned by currency =====
        $this->plannedByCurrency = $this->financeArrangementBase()
            ->select('fa.currency_type', DB::raw("COALESCE(SUM(CAST(REPLACE(COALESCE(fa.total_project_cost,0), ',', '') AS DECIMAL(30,2))),0) as total"))
            ->groupBy('fa.currency_type')
            ->pluck('total', 'currency_type')
            ->toArray();

        // ===== Financial Implementations: safe columns =====
        $requestedCol = $this->firstExistingColumn('financial_implementations', [
            'requested_amount', 'amount_requested', 'request_amount'
        ]);

        $disbursedCol = $this->firstExistingColumn('financial_implementations', [
            'total_disburesement', 'total_disburessement', 'disbursed_amount', 'amount_disbursed'
        ]);

        $balanceCol = $this->firstExistingColumn('financial_implementations', [
            'remained_amount', 'remaining_amount', 'balance_amount'
        ]);

        $requestedExpr = $this->sumExpr('fi', $requestedCol);
        $disbursedExpr = $this->sumExpr('fi', $disbursedCol);
        $balanceExpr   = $this->sumExpr('fi', $balanceCol);
        $expenditureExpr = "($disbursedExpr - $balanceExpr)";

        $implAgg = $this->financialImplBase()
            ->selectRaw("
                COALESCE(cn.currency_type,'TZS') as currency_type,
                $requestedExpr as requested,
                $disbursedExpr as disbursed,
                $balanceExpr as balance,
                $expenditureExpr as expenditure
            ")
            ->groupBy(DB::raw("COALESCE(cn.currency_type,'TZS')"))
            ->get();

        $this->requestedByCurrency = [];
        $this->disbursedByCurrency = [];
        $this->balanceByCurrency = [];
        $this->expenditureByCurrency = [];

        foreach ($implAgg as $r) {
            $cur = (string)$r->currency_type;
            $this->requestedByCurrency[$cur] = (float)$r->requested;
            $this->disbursedByCurrency[$cur] = (float)$r->disbursed;
            $this->balanceByCurrency[$cur] = (float)$r->balance;
            $this->expenditureByCurrency[$cur] = (float)$r->expenditure;
        }

        // ===== Monthly chart =====
        $months = collect(range(6, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));
        $this->chartMonths = $months->map(fn ($ym) => date('M', strtotime($ym . '-01')))->toArray();

        $plannedMonthly = $this->financeArrangementBase()
            ->selectRaw("DATE_FORMAT(fa.created_at, '%Y-%m') as ym,
                        SUM(CAST(REPLACE(COALESCE(fa.total_project_cost,0), ',', '') AS DECIMAL(30,2))) as total")
            ->where('fa.created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        $disbursedMonthly = $this->financialImplBase()
            ->selectRaw("DATE_FORMAT(fi.created_at, '%Y-%m') as ym, $disbursedExpr as total")
            ->where('fi.created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        $this->chartPlanned = $months->map(fn ($ym) => (float)($plannedMonthly[$ym] ?? 0))->toArray();
        $this->chartDisbursed = $months->map(fn ($ym) => (float)($disbursedMonthly[$ym] ?? 0))->toArray();

        // ===== Pie Strategic =====
        $base = $this->conceptBase();
        $strategic = (clone $base)->where('description', 'like', '%strategic%')->count();
        $totalAll = (clone $base)->count();
        $this->pieSeries = [(int)$strategic, max(0, (int)$totalAll - (int)$strategic)];

        // ===== Sector Summary =====
        $sectorCounts = $this->conceptBase()
            ->join('institution_sector as isec', DB::raw("CAST(TRIM(concept_notes.organization_name) AS UNSIGNED)"), '=', 'isec.institution_id')
            ->leftJoin('sectors as s', 's.id', '=', 'isec.sector_id')
            ->selectRaw("
                COALESCE(s.name,'Unknown') as sector,
                COUNT(concept_notes.id) as total,
                SUM(CASE WHEN concept_notes.process_status = 6 THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN concept_notes.process_status <> 6 THEN 1 ELSE 0 END) as ongoing
            ")
            ->groupBy('sector')
            ->orderByDesc('total')
            ->get()
            ->keyBy('sector');

        $sectorPlanned = $this->financeArrangementBase()
            ->join('institution_sector as isec', DB::raw("CAST(TRIM(cn.organization_name) AS UNSIGNED)"), '=', 'isec.institution_id')
            ->leftJoin('sectors as s', 's.id', '=', 'isec.sector_id')
            ->selectRaw("COALESCE(s.name,'Unknown') as sector,
                        SUM(CAST(REPLACE(COALESCE(fa.total_project_cost,0), ',', '') AS DECIMAL(30,2))) as planned")
            ->groupBy('sector')
            ->pluck('planned', 'sector')
            ->toArray();

        $sectorDisbursed = $this->financialImplBase()
            ->join('institution_sector as isec', DB::raw("CAST(TRIM(cn.organization_name) AS UNSIGNED)"), '=', 'isec.institution_id')
            ->leftJoin('sectors as s', 's.id', '=', 'isec.sector_id')
            ->selectRaw("COALESCE(s.name,'Unknown') as sector, $disbursedExpr as disbursed")
            ->groupBy('sector')
            ->pluck('disbursed', 'sector')
            ->toArray();

        $rows = [];
        foreach ($sectorCounts as $sector => $obj) {
            $rows[] = (object)[
                'sector' => $sector,
                'total' => (int)$obj->total,
                'ongoing' => (int)$obj->ongoing,
                'completed' => (int)$obj->completed,
                'planned' => (float)($sectorPlanned[$sector] ?? 0),
                'disbursed' => (float)($sectorDisbursed[$sector] ?? 0),
            ];
        }
        $this->sectorSummary = collect($rows);

        // ===== Financing Modality combo chart =====
        $amountExpr = "SUM(CAST(REPLACE(COALESCE(fa.total_project_cost,0), ',', '') AS DECIMAL(30,2)))";

        $modalityAgg = $this->financeArrangementBase()
            ->selectRaw("
                COALESCE(fa.financing_modality,'Unknown') as modality,
                COALESCE($amountExpr,0) as total_amount,
                COUNT(DISTINCT fa.concept_note_id) as total_count
            ")
            ->groupBy('modality')
            ->orderByDesc('total_amount')
            ->get();

        $map = [
            'SMZ Central' => 'Zanzibar Government (SMZ Central)',
            'SMZ LGAs' => 'Zanzibar Government (SMZ LGAs)',
            'SMZ & Donor Loan' => 'Zanzibar Government & Donor (DP)-Loan',
            'SMZ & Donor Grant' => 'Zanzibar Government & Donor (DP)- Grant',
            'Donor Grant' => "Donors’ Funds (Grant)",
            'Donor Loan' => "Donors’ Funds (Loan)",
            'Investment' => 'Private Sector Investment',
            'PPP' => 'Public-Private Partnership (PPP)',
            'NGO' => 'Private Foundations (NGO)',
        ];

        $this->modalityLabels = $modalityAgg->map(fn ($r) => $map[(string)$r->modality] ?? (string)$r->modality)->toArray();
        $this->modalitySeries = $modalityAgg->pluck('total_amount')->map(fn ($v) => (float)$v)->toArray();
        $this->modalityCountSeries = $modalityAgg->pluck('total_count')->map(fn ($v) => (int)$v)->toArray();

        // ===== Donut charts per type (counts) =====
        $categories = [
            'Concept Notes' => 'National Concept Note',
            'Proposals'     => 'Proposal Note',
            'Projects'      => 'Project',
            'Programs'      => 'Program',
        ];

        $this->modalityCharts = [];
        foreach ($categories as $label => $typeValue) {
            $rows2 = $this->financeArrangementBase()
                ->where('cn.type', $typeValue)
                ->selectRaw("COALESCE(fa.financing_modality,'Unknown') as modality, COUNT(DISTINCT fa.concept_note_id) as c")
                ->groupBy('modality')
                ->orderByDesc('c')
                ->get();

            $this->modalityCharts[$label] = [
                'labels' => $rows2->pluck('modality')->toArray(),
                'series' => $rows2->pluck('c')->map(fn ($x) => (int)$x)->toArray(),
            ];
        }
    }

    public function render()
    {
        return view('livewire.home-component')
            ->extends('layouts.app')
            ->section('content');
    }
}
