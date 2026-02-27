<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ConceptNote;

class InvestmentProjectsComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    public function updatingSearch() { $this->resetPage(); }
    public function updatingPerPage() { $this->resetPage(); }

    public function render()
    {
        $rows = ConceptNote::query()
            ->select(['id','projectname','project_code','type','created_at'])
            ->whereHas('financeArrangements', function ($q) {
                $q->where('financing_modality', 'Investment');
            })
            ->with([
                'financeArrangement' => function ($q) {
                    $q->select([
                        'concept_note_finance_arrangement.id',
                        'concept_note_finance_arrangement.concept_note_id',
                        'concept_note_finance_arrangement.financing_modality',
                        'concept_note_finance_arrangement.total_project_cost',
                        'concept_note_finance_arrangement.currency_type',
                        'concept_note_finance_arrangement.created_at',
                    ]);
                }
            ])
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('projectname', 'like', '%' . $this->search . '%')
                       ->orWhere('project_code', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByDesc('id')
            ->paginate((int)$this->perPage);

        return view('livewire.projects.investment-projects-component', compact('rows'))->layout('layouts.app');
    }
}
