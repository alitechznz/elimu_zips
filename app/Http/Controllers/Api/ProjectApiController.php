<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProjectApiController extends Controller
{
    public function index(Request $request)
    {
        // 1) Planned budget
        $plannedSub = DB::table('concept_note_finance_arrangement')
            ->select('concept_note_id', DB::raw('COALESCE(SUM(total_project_cost),0) AS budget_planned'))
            ->groupBy('concept_note_id');

        // 2) Spent budget (try to detect amount column)
        $spentAmountColumn = $this->detectFirstExistingColumn('add_disbursement_schedules', [
            'amount_spent', 'spent_amount', 'disbursed_amount', 'amount', 'paid_amount', 'actual_amount'
        ]);

        $spentSumExpr = $spentAmountColumn ? "COALESCE(SUM($spentAmountColumn),0)" : "0";

        $spentSub = DB::table('add_disbursement_schedules')
            ->select('concept_note_id', DB::raw("$spentSumExpr AS budget_spent"))
            ->groupBy('concept_note_id');

        // 3) Region/District
        $regionSub = DB::table('concept_note_locations')
            ->select('concept_note_id', DB::raw('MAX(location_name) AS region'))
            ->where('location_level', 'Region')
            ->groupBy('concept_note_id');

        $districtSub = DB::table('concept_note_locations')
            ->select('concept_note_id', DB::raw('MAX(location_name) AS district'))
            ->where('location_level', 'District')
            ->groupBy('concept_note_id');

        // 4) Optional lat/lon if exists
        $latCol = $this->detectFirstExistingColumn('concept_note_locations', ['latitude', 'lat']);
        $lonCol = $this->detectFirstExistingColumn('concept_note_locations', ['longitude', 'lng', 'lon']);

        $latLonSub = DB::table('concept_note_locations')
            ->select(
                'concept_note_id',
                DB::raw('MAX(' . ($latCol ? $latCol : 'NULL') . ') AS latitude'),
                DB::raw('MAX(' . ($lonCol ? $lonCol : 'NULL') . ') AS longitude')
            )
            ->groupBy('concept_note_id');

        // 5) Main query
        $rows = DB::table('concept_notes as cn')
        ->leftJoin('institutions as ins', 'ins.id', '=', 'cn.organization_name') // ✅ join institution
        ->leftJoinSub($plannedSub, 'pl', fn ($j) => $j->on('pl.concept_note_id', '=', 'cn.id'))
        ->leftJoinSub($spentSub, 'sp', fn ($j) => $j->on('sp.concept_note_id', '=', 'cn.id'))
        ->leftJoinSub($regionSub, 'rg', fn ($j) => $j->on('rg.concept_note_id', '=', 'cn.id'))
        ->leftJoinSub($districtSub, 'ds', fn ($j) => $j->on('ds.concept_note_id', '=', 'cn.id'))
        ->leftJoinSub($latLonSub, 'll', fn ($j) => $j->on('ll.concept_note_id', '=', 'cn.id'))
        ->select([
            'cn.id',
            'cn.project_code',
            DB::raw('cn.projectname AS project_name'),
            DB::raw('cn.type AS project_type'),

            // ✅ return institution name not id
            DB::raw("COALESCE(ins.name,'Unknown') AS implementing_ministry"),

            DB::raw('COALESCE(pl.budget_planned,0) AS budget_planned'),
            DB::raw('COALESCE(sp.budget_spent,0) AS budget_spent'),
            DB::raw('COALESCE(rg.region,"") AS region'),
            DB::raw('COALESCE(ds.district,"") AS district'),
            DB::raw('COALESCE(ll.latitude,0) AS latitude'),
            DB::raw('COALESCE(ll.longitude,0) AS longitude'),
            DB::raw('cn.process_status AS process_status'),
        ])
        ->where('cn.type', 'Proposal Note')
        ->whereIn('cn.process_status', [6,60]) // ✅ kama unataka ionyeshe ongoing+completed
        ->orderBy('cn.id', 'desc')
        ->get();

       

        // 6) Output format (ARRAY)
        $out = $rows->map(function ($r) {
            $planned = (float) $r->budget_planned;
            $spent   = (float) $r->budget_spent;

            $pct = 0;
            if ($planned > 0) $pct = round(min(100, ($spent / $planned) * 100), 2);

            return [
                "project_code" => (string) ($r->project_code ?? ""),
                "project_name" => (string) ($r->project_name ?? ""),
                "project_type" => (string) ($r->project_type ?? ""),
                "implementing_ministry" => (string) ($r->implementing_ministry ?? ""),
                
                "budget_planned" => $planned,
                "budget_spent" => $spent,
                "implementation_percentage" => $pct,
                "project_status" => $this->mapProcessStatus($r->process_status),
                "project_value_category" => $this->valueCategory($planned),
                "region" => (string) ($r->region ?? ""),
                "district" => (string) ($r->district ?? ""),
                "latitude" => (float) ($r->latitude ?? 0),
                "longitude" => (float) ($r->longitude ?? 0),
            ];
        })->values();

        return response()->json($out, 200);
    }

    private function detectFirstExistingColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $col) {
            if (Schema::hasColumn($table, $col)) return $col;
        }
        return null;
    }

    private function mapProcessStatus($processStatus): string
    {
        $map = [
            0 => 'Draft',
            1 => 'Submitted',
            2 => 'Approved',
            3 => 'Returned',
            4 => 'Rejected',
            5 => 'Closed',
            6 => 'Implementation',
        ];
        return $map[(int)$processStatus] ?? 'Unknown';
    }

    private function valueCategory(float $planned): string
    {
        if ($planned >= 1000000000) return 'Large';
        if ($planned >= 100000000)  return 'Medium';
        return 'Small';
    }



public function dashboard(Request $request)
{
    // Planned budget per concept_note
    $plannedSub = DB::table('concept_note_finance_arrangement')
        ->select('concept_note_id', DB::raw('COALESCE(SUM(total_project_cost),0) AS budget_planned'))
        ->groupBy('concept_note_id');

    // Spent budget per concept_note (auto-detect column)
    $spentAmountColumn = $this->detectFirstExistingColumn('add_disbursement_schedules', [
        'amount_spent', 'spent_amount', 'disbursed_amount', 'amount', 'paid_amount', 'actual_amount'
    ]);
    $spentSumExpr = $spentAmountColumn ? "COALESCE(SUM($spentAmountColumn),0)" : "0";

    $spentSub = DB::table('add_disbursement_schedules')
        ->select('concept_note_id', DB::raw("$spentSumExpr AS budget_spent"))
        ->groupBy('concept_note_id');

    // Base query: Proposal Note only (NO status filter here because dashboard needs both 6 and 60)
    $rows = DB::table('concept_notes as cn')
        ->leftJoinSub($plannedSub, 'pl', fn ($j) => $j->on('pl.concept_note_id', '=', 'cn.id'))
        ->leftJoinSub($spentSub, 'sp', fn ($j) => $j->on('sp.concept_note_id', '=', 'cn.id'))
        ->where('cn.type', 'Proposal Note')
        ->where('cn.process_status', 6)
        ->select([
            'cn.id',
            'cn.process_status',
            DB::raw('COALESCE(pl.budget_planned,0) AS budget_planned'),
            DB::raw('COALESCE(sp.budget_spent,0) AS budget_spent'),
        ])
        ->get();

    $totalProjects = $rows->count();

    // ✅ Status-based counts
    $ongoing   = $rows->where('process_status', 6)->count();
    $completed = $rows->where('process_status', 60)->count();

    // Not started = anything else (optional logic)
    $notStarted = $totalProjects - ($ongoing + $completed);
    if ($notStarted < 0) $notStarted = 0;

    // Budgets (sum across all Proposal Notes)
    $totalPlanned = (float) $rows->sum('budget_planned');
    $totalSpent   = (float) $rows->sum('budget_spent');

    // Value category (based on planned budget)
    $above1b = $rows->filter(fn ($r) => (float)$r->budget_planned >= 1000000000)->count();
    $below1b = $rows->filter(fn ($r) => (float)$r->budget_planned <  1000000000)->count();

    return response()->json([
        "total_projects" => $totalProjects,
        "ongoing" => $ongoing,           // process_status = 6
        "completed" => $completed,       // process_status = 60
        "not_started" => $notStarted,    // remaining statuses
        "total_budget_planned" => $totalPlanned,
        "total_budget_spent" => $totalSpent,
        "above_1b" => $above1b,
        "below_1b" => $below1b,
    ], 200);
}


    public function byMinistry()
    {
        $rows = DB::table('concept_notes as cn')
            ->leftJoin('institutions as ins', 'ins.id', '=', 'cn.organization_name')
            ->where('cn.type', 'Proposal Note')
            ->where('cn.process_status', 6)
            ->selectRaw("
                COALESCE(ins.name, 'Unknown') as ministry,
                COUNT(*) as total_projects,
                SUM(CASE WHEN cn.process_status = 6  THEN 1 ELSE 0 END) as ongoing,
                SUM(CASE WHEN cn.process_status = 60 THEN 1 ELSE 0 END) as completed
            ")
            ->groupBy('ins.name')
            ->orderBy('ministry', 'asc')
            ->get();

        // compute not_started = total - ongoing - completed
        $data = $rows->map(function ($r) {
            $total = (int) $r->total_projects;
            $ongo  = (int) $r->ongoing;
            $comp  = (int) $r->completed;

            return [
                'ministry' => (string) $r->ministry,
                'total_projects' => $total,
                'ongoing' => $ongo,
                'completed' => $comp,
                'not_started' => max(0, $total - $ongo - $comp),
            ];
        });

        return response()->json($data);
    }

    public function large()
    {
        // 1) Planned budget
        $plannedSub = DB::table('concept_note_finance_arrangement')
            ->select('concept_note_id', DB::raw('COALESCE(SUM(total_project_cost),0) AS budget_planned'))
            ->groupBy('concept_note_id');

        // 2) Spent budget (detect amount column)
        $spentAmountColumn = $this->detectFirstExistingColumn('add_disbursement_schedules', [
            'amount_spent', 'spent_amount', 'disbursed_amount', 'amount', 'paid_amount', 'actual_amount'
        ]);

        $spentSumExpr = $spentAmountColumn ? "COALESCE(SUM($spentAmountColumn),0)" : "0";

        $spentSub = DB::table('add_disbursement_schedules')
            ->select('concept_note_id', DB::raw("$spentSumExpr AS budget_spent"))
            ->groupBy('concept_note_id');

        // 3) Region/District
        $regionSub = DB::table('concept_note_locations')
            ->select('concept_note_id', DB::raw('MAX(location_name) AS region'))
            ->where('location_level', 'Region')
            ->groupBy('concept_note_id');

        $districtSub = DB::table('concept_note_locations')
            ->select('concept_note_id', DB::raw('MAX(location_name) AS district'))
            ->where('location_level', 'District')
            ->groupBy('concept_note_id');

        // 4) Optional lat/lon if exists
        $latCol = $this->detectFirstExistingColumn('concept_note_locations', ['latitude', 'lat']);
        $lonCol = $this->detectFirstExistingColumn('concept_note_locations', ['longitude', 'lng', 'lon']);

        $latLonSub = DB::table('concept_note_locations')
            ->select(
                'concept_note_id',
                DB::raw('MAX(' . ($latCol ? $latCol : 'NULL') . ') AS latitude'),
                DB::raw('MAX(' . ($lonCol ? $lonCol : 'NULL') . ') AS longitude')
            )
            ->groupBy('concept_note_id');

        // 5) Main query + FILTER LARGE
        $rows = DB::table('concept_notes as cn')
            ->leftJoinSub($plannedSub, 'pl', fn ($j) => $j->on('pl.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($spentSub, 'sp', fn ($j) => $j->on('sp.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($regionSub, 'rg', fn ($j) => $j->on('rg.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($districtSub, 'ds', fn ($j) => $j->on('ds.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($latLonSub, 'll', fn ($j) => $j->on('ll.concept_note_id', '=', 'cn.id'))
            ->select([
                'cn.id',
                'cn.project_code',
                DB::raw('cn.projectname AS project_name'),
                DB::raw('cn.type AS project_type'),
                DB::raw('cn.organization_name AS implementing_ministry'),
                DB::raw('COALESCE(pl.budget_planned,0) AS budget_planned'),
                DB::raw('COALESCE(sp.budget_spent,0) AS budget_spent'),
                DB::raw('COALESCE(rg.region,"") AS region'),
                DB::raw('COALESCE(ds.district,"") AS district'),
                DB::raw('COALESCE(ll.latitude,0) AS latitude'),
                DB::raw('COALESCE(ll.longitude,0) AS longitude'),
                DB::raw('cn.process_status AS process_status'),
            ])
            ->where('cn.type', 'Proposal Note')
            ->where('cn.process_status', 6)
            ->whereRaw('COALESCE(pl.budget_planned,0) >= ?', [1000000000])  // ✅ LARGE ONLY
            ->orderBy('cn.id', 'desc')
            ->get();

        // 6) Output format (ARRAY)
        $out = $rows->map(function ($r) {
            $planned = (float) $r->budget_planned;
            $spent   = (float) $r->budget_spent;

            $pct = 0;
            if ($planned > 0) $pct = round(min(100, ($spent / $planned) * 100), 2);

            return [
                "project_code" => (string) ($r->project_code ?? ""),
                "project_name" => (string) ($r->project_name ?? ""),
                "project_type" => (string) ($r->project_type ?? ""),
                "implementing_ministry" => (string) ($r->implementing_ministry ?? ""),
                "budget_planned" => $planned,
                "budget_spent" => $spent,
                "implementation_percentage" => $pct,
                "project_status" => $this->mapProcessStatus($r->process_status),
                "project_value_category" => "Large",
                "region" => (string) ($r->region ?? ""),
                "district" => (string) ($r->district ?? ""),
                "latitude" => (float) ($r->latitude ?? 0),
                "longitude" => (float) ($r->longitude ?? 0),
            ];
        })->values();

        return response()->json($out, 200);
    }

    public function small()
    {
        // 1) Planned budget
        $plannedSub = DB::table('concept_note_finance_arrangement')
            ->select('concept_note_id', DB::raw('COALESCE(SUM(total_project_cost),0) AS budget_planned'))
            ->groupBy('concept_note_id');

        // 2) Spent budget (detect amount column)
        $spentAmountColumn = $this->detectFirstExistingColumn('add_disbursement_schedules', [
            'amount_spent', 'spent_amount', 'disbursed_amount', 'amount', 'paid_amount', 'actual_amount'
        ]);

        $spentSumExpr = $spentAmountColumn ? "COALESCE(SUM($spentAmountColumn),0)" : "0";

        $spentSub = DB::table('add_disbursement_schedules')
            ->select('concept_note_id', DB::raw("$spentSumExpr AS budget_spent"))
            ->groupBy('concept_note_id');

        // 3) Region/District
        $regionSub = DB::table('concept_note_locations')
            ->select('concept_note_id', DB::raw('MAX(location_name) AS region'))
            ->where('location_level', 'Region')
            ->groupBy('concept_note_id');

        $districtSub = DB::table('concept_note_locations')
            ->select('concept_note_id', DB::raw('MAX(location_name) AS district'))
            ->where('location_level', 'District')
            ->groupBy('concept_note_id');

        // 4) Optional lat/lon if exists
        $latCol = $this->detectFirstExistingColumn('concept_note_locations', ['latitude', 'lat']);
        $lonCol = $this->detectFirstExistingColumn('concept_note_locations', ['longitude', 'lng', 'lon']);

        $latLonSub = DB::table('concept_note_locations')
            ->select(
                'concept_note_id',
                DB::raw('MAX(' . ($latCol ? $latCol : 'NULL') . ') AS latitude'),
                DB::raw('MAX(' . ($lonCol ? $lonCol : 'NULL') . ') AS longitude')
            )
            ->groupBy('concept_note_id');

        // 5) Main query + FILTER SMALL
        $rows = DB::table('concept_notes as cn')
            ->leftJoinSub($plannedSub, 'pl', fn ($j) => $j->on('pl.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($spentSub, 'sp', fn ($j) => $j->on('sp.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($regionSub, 'rg', fn ($j) => $j->on('rg.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($districtSub, 'ds', fn ($j) => $j->on('ds.concept_note_id', '=', 'cn.id'))
            ->leftJoinSub($latLonSub, 'll', fn ($j) => $j->on('ll.concept_note_id', '=', 'cn.id'))
            ->select([
                'cn.id',
                'cn.project_code',
                DB::raw('cn.projectname AS project_name'),
                DB::raw('cn.type AS project_type'),
                DB::raw('cn.organization_name AS implementing_ministry'),
                DB::raw('COALESCE(pl.budget_planned,0) AS budget_planned'),
                DB::raw('COALESCE(sp.budget_spent,0) AS budget_spent'),
                DB::raw('COALESCE(rg.region,"") AS region'),
                DB::raw('COALESCE(ds.district,"") AS district'),
                DB::raw('COALESCE(ll.latitude,0) AS latitude'),
                DB::raw('COALESCE(ll.longitude,0) AS longitude'),
                DB::raw('cn.process_status AS process_status'),
            ])
            ->where('cn.type', 'Proposal Note')
            ->where('cn.process_status', 6)
            ->whereRaw('COALESCE(pl.budget_planned,0) < ?', [1000000000]) // ✅ SMALL ONLY (< 1B)
            ->orderBy('cn.id', 'desc')
            ->get();

        // 6) Output format (ARRAY)
        $out = $rows->map(function ($r) {
            $planned = (float) $r->budget_planned;
            $spent   = (float) $r->budget_spent;

            $pct = 0;
            if ($planned > 0) $pct = round(min(100, ($spent / $planned) * 100), 2);

            return [
                "project_code" => (string) ($r->project_code ?? ""),
                "project_name" => (string) ($r->project_name ?? ""),
                "project_type" => (string) ($r->project_type ?? ""),
                "implementing_ministry" => (string) ($r->implementing_ministry ?? ""),
                "budget_planned" => $planned,
                "budget_spent" => $spent,
                "implementation_percentage" => $pct,
                "project_status" => $this->mapProcessStatus($r->process_status),
                "project_value_category" => "Small",
                "region" => (string) ($r->region ?? ""),
                "district" => (string) ($r->district ?? ""),
                "latitude" => (float) ($r->latitude ?? 0),
                "longitude" => (float) ($r->longitude ?? 0),
            ];
        })->values();

        return response()->json($out, 200);
    }

   
    public function map()
    {
        // detect lat/lon columns in concept_note_locations
        $latCol = $this->detectFirstExistingColumn('concept_note_locations', ['latitude', 'lat']);
        $lonCol = $this->detectFirstExistingColumn('concept_note_locations', ['longitude', 'lng', 'lon']);

        // subquery: get one lat/lon per concept_note_id (MAX used to pick available value)
        $latLonSub = DB::table('concept_note_locations')
            ->select(
                'concept_note_id',
                DB::raw('MAX(' . ($latCol ? $latCol : 'NULL') . ') AS latitude'),
                DB::raw('MAX(' . ($lonCol ? $lonCol : 'NULL') . ') AS longitude')
            )
            ->groupBy('concept_note_id');

        $rows = DB::table('concept_notes as cn')
            ->leftJoinSub($latLonSub, 'll', fn ($j) => $j->on('ll.concept_note_id', '=', 'cn.id'))
            ->select([
                DB::raw('cn.projectname AS project_name'),
                DB::raw('COALESCE(ll.latitude,0) AS latitude'),
                DB::raw('COALESCE(ll.longitude,0) AS longitude'),
                DB::raw('cn.process_status AS process_status'),
            ])
            ->where('cn.type', 'Proposal Note')
            ->where('cn.process_status', 6)
            // only points with valid coordinates
            ->whereRaw('COALESCE(ll.latitude,0) <> 0')
            ->whereRaw('COALESCE(ll.longitude,0) <> 0')
            ->orderBy('cn.id', 'desc')
            ->get();

        $out = $rows->map(function ($r) {
            return [
                "project_name"   => (string) ($r->project_name ?? ""),
                "latitude"       => (float) ($r->latitude ?? 0),
                "longitude"      => (float) ($r->longitude ?? 0),
                "project_status" => $this->mapProcessStatus($r->process_status),
            ];
        })->values();

        return response()->json($out, 200);
    }

   
    
}
