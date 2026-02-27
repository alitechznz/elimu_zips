<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ConceptNote;

class NgoProjectsComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';

    public function updatingSearch() { $this->resetPage(); }

    public function render()
    {
        $rows = ConceptNote::query()
            ->whereHas('financeArrangements', function ($q) {
                $q->where('financing_modality', 'NGO');
            })
            ->with(['financeArrangement'])
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('projectname', 'like', '%' . $this->search . '%')
                       ->orWhere('project_code', 'like', '%' . $this->search . '%')
                       ->orWhere('id', $this->search);
                });
            })
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.projects.ngo-projects-component', compact('rows'))->layout('layouts.app');
    }
}
