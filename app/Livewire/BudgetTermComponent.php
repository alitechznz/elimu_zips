<?php
// app/Livewire/BudgetTermComponent.php

namespace App\Livewire;

use App\Models\BudgetTerm;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class BudgetTermComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;

    public $year, $start_date, $end_date, $status, $budgetterm_id = null;

    public function mount(): void
    {
        // 1) Ensure FY terms exist for current FY (and optionally next)
        $this->ensureCurrentFinancialYearExists();

        // 2) Set status active/inactive automatically by date
        $this->syncStatusesByDate();
    }

    public function create()
    {
        $this->resetField();
        // Auto-fill form with current FY defaults
        [$fy, $start, $end] = $this->getCurrentFinancialYearDates();
        $this->year = $fy;
        $this->start_date = $start;
        $this->end_date = $end;
        $this->status = 'active';
    }

    public function store()
    {
        $this->validate([
            'year' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        // Before saving: auto-update all statuses based on dates
        $this->syncStatusesByDate();

        // If user sets this term active, make others inactive (single active term policy)
        if ($this->status === 'active') {
            BudgetTerm::where('id', '!=', $this->budgetterm_id)->update(['status' => 'inactive']);
        }

        BudgetTerm::updateOrCreate(
            ['id' => $this->budgetterm_id],
            [
                'year' => $this->year,
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'status' => $this->status,
            ]
        );

        // After saving: re-sync so date rule wins
        $this->syncStatusesByDate();

        $this->dispatch('swal:info', title: $this->budgetterm_id ? 'Budget Term Updated.' : 'Budget Term Created');
        $this->resetField();
        $this->dispatch('closeModal');
    }

    public function edit($budgetterm_id)
    {
        $this->resetErrorBag();
        $this->update  = true;
        $this->budgetterm_id = $budgetterm_id;

        $budgetterm = BudgetTerm::findOrFail($budgetterm_id);
        $this->year = $budgetterm->year;
        $this->start_date = optional($budgetterm->start_date)->format('Y-m-d');
        $this->end_date = optional($budgetterm->end_date)->format('Y-m-d');
        $this->status = $budgetterm->status;
    }

    public function deleteConfirm(BudgetTerm $budgetterm)
    {
        $this->delete_confirm = $budgetterm;
    }

    public function destroy()
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:info', title: 'Budget Term Deleted');

        // Re-sync after delete
        $this->syncStatusesByDate();
    }

    private function resetField()
    {
        $this->reset('year', 'start_date', 'end_date', 'status', 'budgetterm_id', 'update');
    }

    // ==========================================================
    // FINANCIAL YEAR LOGIC
    // FY runs: 1 July -> 30 June
    // Example: if "current year is 2026" => FY "2026/27"
    // ==========================================================

    private function getCurrentFinancialYearDates(): array
    {
        $today = Carbon::today();

        // If month >= July -> FY starts current year July 1
        if ($today->month >= 7) {
            $startYear = $today->year;
        } else {
            // Jan-Jun -> FY started previous year July 1
            $startYear = $today->year - 1;
        }

        $endYear = $startYear + 1;

        $start = Carbon::create($startYear, 7, 1)->format('Y-m-d');
        $end   = Carbon::create($endYear, 6, 30)->format('Y-m-d');

        $fy = $this->formatFinancialYearLabel($startYear, $endYear);

        return [$fy, $start, $end];
    }

    private function formatFinancialYearLabel(int $startYear, int $endYear): string
    {
        // 2026/27 where 27 is last two digits of endYear
        $endTwoDigits = str_pad((string)($endYear % 100), 2, '0', STR_PAD_LEFT);
        return $startYear . '/' . $endTwoDigits;
    }

    private function ensureCurrentFinancialYearExists(): void
    {
        [$fy, $start, $end] = $this->getCurrentFinancialYearDates();

        // Create current FY if missing
        BudgetTerm::firstOrCreate(
            ['year' => $fy],
            ['start_date' => $start, 'end_date' => $end, 'status' => 'active']
        );

        // Optional: also ensure NEXT FY exists (inactive) for planning
        $startYear = (int)substr($fy, 0, 4);
        $nextStartYear = $startYear + 1;
        $nextEndYear = $nextStartYear + 1;

        $nextFy = $this->formatFinancialYearLabel($nextStartYear, $nextEndYear);
        $nextStart = Carbon::create($nextStartYear, 7, 1)->format('Y-m-d');
        $nextEnd   = Carbon::create($nextEndYear, 6, 30)->format('Y-m-d');

        BudgetTerm::firstOrCreate(
            ['year' => $nextFy],
            ['start_date' => $nextStart, 'end_date' => $nextEnd, 'status' => 'inactive']
        );
    }

    /**
     * Set ACTIVE only for the term where today is between start_date and end_date.
     * All others become INACTIVE.
     * This enforces your rule automatically.
     */
    private function syncStatusesByDate(): void
    {
        $today = Carbon::today()->format('Y-m-d');

        // Make all inactive first
        BudgetTerm::query()->update(['status' => 'inactive']);

        // Activate the term matching today
        BudgetTerm::query()
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->update(['status' => 'active']);
    }

    public function render()
    {
        $budgetterms = BudgetTerm::query()->latest();

        if ($this->search_keyword) {
            $budgetterms->where(function ($q) {
                $q->where('id', $this->search_keyword)
                  ->orWhere('year', 'like', '%' . $this->search_keyword . '%')
                  ->orWhere('status', 'like', '%' . $this->search_keyword . '%');
            });
        }

        return view('livewire.budget-term-component', [
            'budgetterms' => $budgetterms->paginate()
        ])->layout('layouts.app');
    }
}
