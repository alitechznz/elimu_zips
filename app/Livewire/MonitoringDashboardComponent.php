<?php

namespace App\Livewire;

use Livewire\Component;

class MonitoringDashboardComponent extends Component
{
    // ===== Blade variables used in your view =====
    public array $cards = [];

    public array $statusLabels = [];
    public array $statusSeries = [];

    public array $progressBucketsLabels = [];
    public array $progressBucketsSeries = [];

    public array $months = [];
    public array $plannedMilestones = [];
    public array $actualMilestones = [];

    public array $topDelayed = [];
    public array $missingUpdates = [];

    public array $sdgLabels = [];
    public array $sdgSeries = [];

    public array $indicatorTop = [];
    public array $riskTop = [];

    public array $mapMarkers = [];

    // ===== Filters expected by livewire.shared.filters =====
public string $fy = '';
public array $fyOptions = [];

public string $plan_id = '';
public array $planOptions = [];

public string $pillar_id = '';
public array $pillarOptions = [];

public string $type = '';          // Project/Program/Proposal Note/Concept Note
public array $typeOptions = [];

public string $status = '';
public array $statusOptions = [];

public string $sector_id = '';
public array $sectorOptions = [];



public array $institutionOptions = [];

// filters used by shared/filters.blade.php

public ?int $institution_id = null;

public string $search_keyword = '';


    // ===== (optional) filters you include via @include('livewire.shared.filters') =====
    // Add only if your filter partial expects them
    public string $filterType = 'ALL';
    public string $filterStatus = 'ALL';
    public string $search = '';

    // Turn demo on/off
    public bool $demoMode = true;


    private function loadDemoFilters(): void
{
    $this->fyOptions = ['2023/2024', '2024/2025', '2025/2026'];

    $this->planOptions = [
        (object)['id' => 8,  'name' => 'Zanzibar Development Vision 2050'],
        (object)['id' => 11, 'name' => 'ZANZIBAR DEVELOPMENT PLAN (ZADEP)'],
        (object)['id' => 12, 'name' => 'MWELEKEO WA HALI YA UCHUMI 2024/2025'],
        (object)['id' => 16, 'name' => 'Africa Agenda 2063'],
        (object)['id' => 17, 'name' => 'Sustainable Development Goals (SDGs)'],
    ];

    $this->pillarOptions = [
        (object)['id' => 9,  'name' => '2. HUMAN CAPITAL AND SOCIAL SERVICES'],
        (object)['id' => 10, 'name' => '1. ECONOMIC TRANSFORMATION'],
        (object)['id' => 11, 'name' => '3. INFRASTRUCTURAL LINKAGES'],
        (object)['id' => 12, 'name' => '4. GOVERNANCE AND RESILIENCE'],
    ];

    // ✅ Sector options (DEMO now, real DB later)
    $this->sectorOptions = [
        (object)['id' => 1, 'name' => 'Health'],
        (object)['id' => 2, 'name' => 'Education'],
        (object)['id' => 3, 'name' => 'Infrastructure & Roads'],
        (object)['id' => 4, 'name' => 'Agriculture & Blue Economy'],
        (object)['id' => 5, 'name' => 'Water & Sanitation'],
    ];

    $this->institutionOptions = [
    (object)['id' => 10, 'name' => 'MoH'],
    (object)['id' => 11, 'name' => 'MoEVT'],
    (object)['id' => 12, 'name' => 'MoWEM'],
    (object)['id' => 13, 'name' => 'ZPC'],
    (object)['id' => 14, 'name' => 'PO-RALG'],
];

    $this->typeOptions = ['Project', 'Program', 'Proposal Note', 'National Concept Note'];
    $this->statusOptions = ['On Track', 'At Risk', 'Off Track', 'Completed'];
}

    public function mount(): void
    {
        $this->loadDemoFilters(); // <== ADD THIS
        if ($this->demoMode) {
            $this->loadDemoData();
        } else {
            // later: loadRealData();
        }
    }

    public function refresh(): void
    {
        if ($this->demoMode) {
            $this->loadDemoData(true);
        } else {
            // later: loadRealData();
        }
    }

    private function loadDemoData(bool $randomize = false): void
    {
        // ===== KPI Cards =====
        $totalProjects = 174;
        $onTrack = 92;
        $atRisk = 51;
        $offTrack = 19;
        $completed = 12;

        $avgProgress = 63; // %
        $overdue = 28;
        $dueThisMonth = 16;

        $this->cards = [
            [
                'title' => 'Total Projects / Concepts',
                'subtitle' => 'All types combined',
                'value' => $totalProjects,
                'icon' => 'fa fa-layer-group',
            ],
            [
                'title' => 'Average Progress',
                'subtitle' => 'Across active projects',
                'value' => $avgProgress . '%',
                'icon' => 'fa fa-chart-line',
            ],
            [
                'title' => 'Overdue Items',
                'subtitle' => 'Past due date & < 100%',
                'value' => $overdue,
                'icon' => 'fa fa-triangle-exclamation',
            ],
            [
                'title' => 'Due This Month',
                'subtitle' => 'Upcoming deadlines',
                'value' => $dueThisMonth,
                'icon' => 'fa fa-calendar-days',
            ],
        ];

        // ===== Status Donut =====
        $this->statusLabels = ['On Track', 'At Risk', 'Off Track', 'Completed'];
        $this->statusSeries = [$onTrack, $atRisk, $offTrack, $completed];

        // ===== Progress Buckets (Bar) =====
        $this->progressBucketsLabels = ['0–20%', '21–40%', '41–60%', '61–80%', '81–99%', '100%'];
        $this->progressBucketsSeries = [14, 22, 38, 44, 32, 12];

        // ===== Planned vs Actual Milestones (Line) =====
        $this->months = $this->lastNMonthsLabels(7); // last 7 months
        $this->plannedMilestones = [18, 22, 26, 28, 24, 30, 27];
        $this->actualMilestones  = [10, 15, 19, 20, 18, 22, 21];

        if ($randomize) {
            $this->plannedMilestones = array_map(fn() => rand(18, 34), $this->plannedMilestones);
            $this->actualMilestones  = array_map(fn() => rand(8, 26), $this->actualMilestones);
        }

        // ===== Top Delayed (table) =====
        $this->topDelayed = [
            [
                'name' => 'Upgrade & Construction of Rural Roads (Unguja/Pemba)',
                'code' => 'P01/AX/2026/0001',
                'type' => 'Proposal Note',
                'due_date' => '2026-01-10',
                'days_late' => 22,
                'progress' => 47,
            ],
            [
                'name' => 'Construction of Hanyegwa Mchana Correctional Facility',
                'code' => 'D01/BX/2026/0012',
                'type' => 'Proposal Note',
                'due_date' => '2026-01-06',
                'days_late' => 26,
                'progress' => 30,
            ],
            [
                'name' => 'Health Facility Rehabilitation & Equipment Support',
                'code' => 'H02/CX/2026/0007',
                'type' => 'Project',
                'due_date' => '2025-12-28',
                'days_late' => 35,
                'progress' => 55,
            ],
            [
                'name' => 'School Water & Sanitation Improvement (WASH)',
                'code' => 'E03/DX/2026/0009',
                'type' => 'National Concept Note',
                'due_date' => '2026-01-02',
                'days_late' => 30,
                'progress' => 18,
            ],
        ];

        // ===== Missing Updates (table) =====
        $this->missingUpdates = [
            [
                'name' => 'ICT Infrastructure Expansion – Hostels WiFi',
                'code' => 'ICT/UU/2025/0041',
                'type' => 'Project',
                'last_update' => '2025-12-15',
                'age_days' => 47,
            ],
            [
                'name' => 'Agriculture Value Chain Support Program',
                'code' => 'AG/PR/2025/0019',
                'type' => 'Program',
                'last_update' => '2025-12-20',
                'age_days' => 42,
            ],
            [
                'name' => 'Waste Management Community Awareness',
                'code' => 'ENV/PR/2025/0030',
                'type' => 'Project',
                'last_update' => '2025-12-10',
                'age_days' => 52,
            ],
        ];

        // ===== SDG Coverage (demo) =====
        $this->sdgLabels = ['SDG 3', 'SDG 4', 'SDG 6', 'SDG 8', 'SDG 9', 'SDG 13', 'SDG 16'];
        $this->sdgSeries = [24, 31, 18, 27, 20, 22, 16];

        // ===== Top Indicators (demo) =====
        $this->indicatorTop = [
            ['name' => 'Health facilities upgraded', 'baseline' => 12, 'target' => 40, 'achieved' => 18, 'pct' => 45],
            ['name' => 'Km of roads improved', 'baseline' => 0, 'target' => 163, 'achieved' => 71, 'pct' => 44],
            ['name' => 'Schools with WASH access', 'baseline' => 55, 'target' => 110, 'achieved' => 80, 'pct' => 73],
            ['name' => 'ICT sites connected', 'baseline' => 9, 'target' => 25, 'achieved' => 21, 'pct' => 84],
        ];

        // ===== Top Risks (demo) =====
        $this->riskTop = [
            ['title' => 'Procurement delays', 'category' => 'Operations', 'score' => 9, 'status' => 'Active mitigation'],
            ['title' => 'Budget disbursement lag', 'category' => 'Finance', 'score' => 8, 'status' => 'Escalated'],
            ['title' => 'Contractor performance issues', 'category' => 'Delivery', 'score' => 7, 'status' => 'Monitoring'],
        ];

        // ===== Map Markers (Zanzibar demo points) =====
        // IMPORTANT: your JS expects lat/lng + bucket keys: on_track / at_risk / off_track / completed
        $this->mapMarkers = [
            [
                'name' => 'Roads Upgrade – Central Corridor',
                'code' => 'P01/AX/2026/0001',
                'type' => 'Proposal Note',
                'region' => 'Mjini Magharibi',
                'district' => 'Magharibi A',
                'lat' => -6.1659,
                'lng' => 39.2026,
                'progress' => 47,
                'bucket' => 'at_risk',
                'due_date' => '2026-01-10',
                'updated_at' => '2026-01-12',
            ],
            [
                'name' => 'Correctional Facility Construction',
                'code' => 'D01/BX/2026/0012',
                'type' => 'Proposal Note',
                'region' => 'Kusini Unguja',
                'district' => 'Kati',
                'lat' => -6.3534,
                'lng' => 39.5230,
                'progress' => 30,
                'bucket' => 'off_track',
                'due_date' => '2026-01-06',
                'updated_at' => '2026-01-09',
            ],
            [
                'name' => 'Health Facility Rehabilitation',
                'code' => 'H02/CX/2026/0007',
                'type' => 'Project',
                'region' => 'Kaskazini Unguja',
                'district' => 'Kaskazini A',
                'lat' => -5.7840,
                'lng' => 39.3020,
                'progress' => 70,
                'bucket' => 'on_track',
                'due_date' => '2026-02-12',
                'updated_at' => '2026-01-28',
            ],
            [
                'name' => 'WASH in Schools (Pilot)',
                'code' => 'E03/DX/2026/0009',
                'type' => 'National Concept Note',
                'region' => 'Kusini Pemba',
                'district' => 'Chake Chake',
                'lat' => -5.2450,
                'lng' => 39.7660,
                'progress' => 100,
                'bucket' => 'completed',
                'due_date' => '2025-12-30',
                'updated_at' => '2026-01-03',
            ],
        ];

        // Tell your JS to re-render charts + map
        $this->dispatch('me-dashboard-updated');
    }

    private function lastNMonthsLabels(int $n): array
    {
        $out = [];
        $now = now();
        for ($i = $n - 1; $i >= 0; $i--) {
            $out[] = $now->copy()->subMonths($i)->format('M Y');
        }
        return $out;
    }

    public function render()
    {
        return view('livewire.monitoring-dashboard-component')->layout('layouts.app');
    }
}
