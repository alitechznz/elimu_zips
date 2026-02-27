<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\ConceptNote;

class ImplementationPlanIndexComponent extends Component
{
    public int $conceptNoteId;
    public $conceptNote;

    public array $financialYears = [];
    public ?string $newPlanYear = null;

    public array $plans = []; // list

    public bool $canCreate = false;
    public bool $canSubmit = false;
    public bool $canApprove = false;

    public function mount($conceptNote): void
    {
        $this->conceptNoteId = (int) $conceptNote;
        $this->conceptNote   = ConceptNote::findOrFail($this->conceptNoteId);

        $this->loadFinancialYears();
        $this->loadPlans();
        $this->loadPermissions();
    }

    private function loadPermissions(): void
    {
        $u = auth()->user();

        // ✅ adjust role names to yours
        $this->canCreate = $u?->hasAnyRole(['Admin','Super admin','MDA Planning Officer','DPPR','PS','ES']) ?? false;
        $this->canSubmit = $this->canCreate;
        $this->canApprove = $u?->hasAnyRole(['Admin','Super admin','Chairman ZPC','NP Commissioner','ZPC Planning Officer']) ?? false;
    }

    private function loadFinancialYears(): void
    {
        $rows = DB::table('budget_terms')
            ->select(['year','status'])
            ->orderByRaw("CASE WHEN status='active' THEN 0 ELSE 1 END")
            ->orderBy('year','desc')
            ->get();

        $this->financialYears = $rows->pluck('year')->toArray();
        $this->newPlanYear = $this->financialYears[0] ?? null;
    }

    public function loadPlans(): void
    {
        $this->plans = DB::table('implementation_plans')
            ->where('concept_note_id', $this->conceptNoteId)
            ->orderBy('financial_year', 'desc')
            ->orderBy('revision_no', 'desc')
            ->select([
                'id',
                'financial_year',
                'revision_no',
                'status',
                'created_at',
                'submitted_at',
                'approved_at',
                'created_by',
            ])
            ->get()
            ->map(function($p){
                $linesCount = DB::table('implementation_plan_lines')
                    ->where('implementation_plan_id', $p->id)
                    ->count();

                return [
                    'id' => (int)$p->id,
                    'financial_year' => $p->financial_year,
                    'revision_no' => (int)$p->revision_no,
                    'status' => $p->status ?? 'draft',
                    'created_at' => $p->created_at,
                    'submitted_at' => $p->submitted_at,
                    'approved_at' => $p->approved_at,
                    'lines_count' => $linesCount,
                ];
            })
            ->toArray();
    }

    public function createNewDraft(): void
    {
        if (!$this->canCreate) return;

        $year = $this->newPlanYear;
        if (!$year) return;

        // next revision for that year
        $maxRev = (int) DB::table('implementation_plans')
            ->where('concept_note_id', $this->conceptNoteId)
            ->where('financial_year', $year)
            ->max('revision_no');

        $rev = $maxRev > 0 ? $maxRev + 1 : 1;

        $planId = (int) DB::table('implementation_plans')->insertGetId([
            'concept_note_id' => $this->conceptNoteId,
            'financial_year'  => $year,
            'revision_no'     => $rev,
            'status'          => 'draft',
            'created_by'      => auth()->id(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $this->loadPlans();

        // go to editor
    //    return redirect()->route('impl.plan.edit', ['plan' => $planId]);

    }

    public function render()
    {
        return view('livewire.implementation-plan-index-component')
            ->layout('layouts.app');
    }
}
