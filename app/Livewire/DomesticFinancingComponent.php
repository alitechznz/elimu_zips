<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ConceptNote;
use Carbon\Carbon;

class DomesticFinancingComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = '';

    public function updatingSearchKeyword()
    {
        $this->resetPage();
    }

    public function render()
    {
        // IMPORTANT: change this if your project budget field name is different
        // Example: concept_notes may have budget_planned / total_budget / project_cost etc.
        $plannedBudgetField = 'budget_planned'; // <-- CHANGE if needed

        $projects = ConceptNote::query()
            ->where('type', 'Project')
            ->when($this->search_keyword, function ($q) {
                $kw = '%' . trim($this->search_keyword) . '%';
                $q->where(function ($qq) use ($kw) {
                    $qq->where('projectname', 'like', $kw)
                        ->orWhere('project_code', 'like', $kw);
                });
            })
            ->withSum(['domesticDisbursements as total_disbursed' => function ($q) {
                // count only released as actual disbursed (you can remove this if you want all)
                $q->where('disbursement_status', 'Released');
            }], 'amount')
            ->withMax(['domesticDisbursements as last_disbursed_date' => function ($q) {
                $q->where('disbursement_status', 'Released');
            }], 'actual_date')
            ->with(['domesticDisbursements' => function ($q) {
                $q->where('disbursement_status', 'Released')->latest('actual_date')->limit(1);
            }])
            ->orderByDesc('id')
            ->paginate(15);

        // We'll compute last disbursed amount in blade using the eager loaded 1 record above

        return view('livewire.domestic-financing-component', [
            'projects' => $projects,
            'plannedBudgetField' => $plannedBudgetField
        ])->layout('layouts.app');
    }
}
