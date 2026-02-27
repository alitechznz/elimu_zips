<?php

namespace App\Livewire\Proposal;

use App\Models\ConceptNote;
use App\Models\ConceptNoteFinanceArrangement;
use Livewire\Component;

class FinancialArrangementComponent extends Component
{
    public $is_step5 = true;

    public $type;
    public $concept_note_id;

    public $financingModality = null;
    public $totalProjectCost = ''; // UI (with commas)
    public $tentativeFinancingArrangement = '';
    public $gfsCode = '';
    public $currency_type = 'TZS';

    // NEW
    public $financeRows = [];
    public $editFinanceId = null;

    protected $listeners = ['conceptNoteSaved' => 'updateConceptNoteId'];

    public function updateConceptNoteId($id)
    {
        $this->concept_note_id = $id;
        $this->loadFinanceRows();
    }

    public function mount($concept_note_id, $type)
    {
        $this->concept_note_id = $concept_note_id;
        $this->type = $type;

        $this->loadFinanceRows();
        $this->resetFinanceForm(); // start empty for adding
    }

    public function loadFinanceRows()
    {
        $this->financeRows = ConceptNoteFinanceArrangement::where('concept_note_id', $this->concept_note_id)
            ->orderByDesc('id')
            ->get();
    }

    public function editFinance($id)
    {
        $row = ConceptNoteFinanceArrangement::where('concept_note_id', $this->concept_note_id)
            ->where('id', $id)
            ->firstOrFail();

        $this->editFinanceId = $row->id;
        $this->financingModality = $row->financing_modality;
        $this->currency_type = $row->currency_type ?: 'TZS';
        $this->totalProjectCost = $row->total_project_cost ? number_format((int)$row->total_project_cost) : '';
        $this->tentativeFinancingArrangement = $row->tentative_financing_arrangement ?? '';

        // Force re-render so textarea contains value (editor will pick it up from hook)
        $this->dispatch('$refresh');
    }

    public function deleteFinance($id)
    {
        ConceptNoteFinanceArrangement::where('concept_note_id', $this->concept_note_id)
            ->where('id', $id)
            ->delete();

        // if deleted row was being edited
        if ((int)$this->editFinanceId === (int)$id) {
            $this->resetFinanceForm();
        }

        $this->loadFinanceRows();
        $this->dispatch('swal:info', title: 'Deleted successfully');
    }

    public function resetFinanceForm()
    {
        $this->editFinanceId = null;
        $this->financingModality = null;
        $this->currency_type = 'TZS';
        $this->totalProjectCost = '';
        $this->tentativeFinancingArrangement = '';
        $this->gfsCode = '';

        $this->resetErrorBag();
        $this->dispatch('$refresh');
    }

    private function sanitizeMoney($value): int
    {
        $digits = preg_replace('/[^\d]/', '', (string)$value);
        return $digits ? (int)$digits : 0;
    }

    public function SaveProjectFinance()
    {
        $this->validate([
            'financingModality' => 'required|string|max:100',
            'currency_type' => 'required|string|max:20',
            'totalProjectCost' => 'required|string',
            'tentativeFinancingArrangement' => 'required|string',
        ]);

        $cleanCost = $this->sanitizeMoney($this->totalProjectCost);

        if ($cleanCost <= 0) {
            $this->addError('totalProjectCost', 'Total project cost must be greater than 0.');
            return;
        }

        $data = [
            'financing_modality' => $this->financingModality,
            'gfs_code' => $this->gfsCode ?: '',
            'currency_type' => $this->currency_type,
            'total_project_cost' => $cleanCost,
            'tentative_financing_arrangement' => $this->tentativeFinancingArrangement,
            'concept_note_id' => $this->concept_note_id,
        ];

        if ($this->editFinanceId) {
            // UPDATE selected row
            ConceptNoteFinanceArrangement::where('concept_note_id', $this->concept_note_id)
                ->where('id', $this->editFinanceId)
                ->update($data);

            $this->dispatch('swal:info', title: 'Updated successfully');
        } else {
            // CREATE new row (multiple records)
            ConceptNoteFinanceArrangement::create($data);
            $this->dispatch('swal:info', title: 'Saved successfully');
        }

        $this->loadFinanceRows();
        $this->resetFinanceForm();

        $this->dispatch('isFinished', 'step 5');
    }

    public function ConceptFinish()
    {
        $concept = ConceptNote::find($this->concept_note_id);

        if (!$concept) {
            $this->dispatch('swal:error', title: 'Concept Note not found');
            return;
        }

        if ($concept->projectLocations()->count() == 0) {
            $this->dispatch('swal:error', title: 'Location Not Entered');
            return;
        }

        if (!$concept->explaination()->whereNotNull('justification')->exists()) {
            $this->dispatch('swal:error', title: 'Project Details Not Entered');
            return;
        }

        if (!$concept->explaination()->whereNotNull('outputs')->exists()) {
            $this->dispatch('swal:error', title: 'Project Outcome Not Entered');
            return;
        }

        // MULTI: at least one finance row
        $hasFinancial = ConceptNoteFinanceArrangement::where('concept_note_id', $this->concept_note_id)->exists();
        if (!$hasFinancial) {
            $this->dispatch('swal:error', title: 'Financial Not Entered');
            return;
        }

        if ($concept->class == "Program" && $concept->projectPrograms()->count() == 0) {
            $this->dispatch('swal:error', title: 'Program Project Not Entered');
            return;
        }

        $concept->process_status = 10;
        $concept->save();

        $this->dispatch('swal:info', title: 'Process Finished');
        return redirect()->route('concept-note-list');
    }

    public function render()
    {
        return view('livewire.proposal.financial-arrangement-component');
    }
}
