<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ConceptNote;
use Carbon\Carbon;

class ProjectListComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search_keyword = '';
    public $fy_start_year; // e.g. 2025 => 01 Jul 2025 - 30 Jun 2026

    protected $queryString = [
        'search_keyword' => ['except' => ''],
        'fy_start_year'  => ['except' => ''],
    ];

    public function mount()
    {
        $today = Carbon::today();
        $this->fy_start_year = $this->fy_start_year ?: ($today->month < 7 ? ($today->year - 1) : $today->year);
    }

    // IMPORTANT: your blade uses wire:model.live="search_keyword"
    // so the hook must match the property name:
    public function updatingSearchKeyword()
    {
        $this->resetPage();
    }

    public function updatingFyStartYear()
    {
        $this->resetPage();
    }

    public function getFyOptionsProperty()
    {
        $today = Carbon::today();
        $currentStart = $today->month < 7 ? ($today->year - 1) : $today->year;

        $years = [];
        for ($y = $currentStart - 3; $y <= $currentStart + 1; $y++) {
            $years[] = $y;
        }
        return $years;
    }

    private function fyRange(): array
    {
        $start = Carbon::create((int)$this->fy_start_year, 7, 1)->startOfDay();
        $end   = $start->copy()->addYear()->subDay()->endOfDay(); // 30 Jun
        return [$start, $end];
    }

    public function render()
    {
        [$fyStart, $fyEnd] = $this->fyRange();

        $projects = ConceptNote::query()
            ->where('type', 'Project')

            // ✅ FY FILTER (date overlap)
            ->where(function ($q) use ($fyStart, $fyEnd) {
                // if dates exist:
                $q->where(function ($qq) use ($fyStart, $fyEnd) {
                    $qq->whereDate('startdate', '<=', $fyEnd)
                       ->whereDate('enddate', '>=', $fyStart);
                })

                // If startdate missing but enddate still inside or after FY start
                ->orWhere(function ($qq) use ($fyStart, $fyEnd) {
                    $qq->whereNull('startdate')
                       ->whereNotNull('enddate')
                       ->whereDate('enddate', '>=', $fyStart);
                })

                // If enddate missing but startdate is before FY end
                ->orWhere(function ($qq) use ($fyStart, $fyEnd) {
                    $qq->whereNull('enddate')
                       ->whereNotNull('startdate')
                       ->whereDate('startdate', '<=', $fyEnd);
                })

                // If both missing, you can decide:
                // include OR exclude. I include so user can still see them.
                ->orWhere(function ($qq) {
                    $qq->whereNull('startdate')->whereNull('enddate');
                });
            })

            // ✅ Search filter (grouped)
            ->when($this->search_keyword, function ($q) {
                $kw = '%' . trim($this->search_keyword) . '%';
                $q->where(function ($qq) use ($kw) {
                    $qq->where('projectname', 'like', $kw)
                       ->orWhere('shortname', 'like', $kw)
                       ->orWhere('project_code', 'like', $kw);
                });
            })

            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.projects.project-list-component', [
            'projects' => $projects,
        ])->layout('layouts.app');
    }
}
