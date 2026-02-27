<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ConceptNote;
use App\Models\DomesticDisbursement;

class DomesticFinancingReportComponent extends Component
{
    public $concept_note_id;

    public function mount($concept_note_id)
    {
        $this->concept_note_id = $concept_note_id;
    }

    public function render()
    {
        $project = ConceptNote::where('type', 'Project')->findOrFail($this->concept_note_id);

        $disbursements = DomesticDisbursement::where('concept_note_id', $this->concept_note_id)
            ->orderBy('actual_date', 'desc')
            ->get();

        $totalReleased = $disbursements->where('disbursement_status', 'Released')->sum('amount');
        $totalAll = $disbursements->sum('amount');

        return view('livewire.domestic-financing-report-component', [
            'project' => $project,
            'disbursements' => $disbursements,
            'totalReleased' => $totalReleased,
            'totalAll' => $totalAll,
        ])->layout('layouts.app');
    }
}
