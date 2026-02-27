<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use App\Models\ConceptNote;

class ImplementationPlanEditorComponent extends Component
{
    public int $planId;
    public string $mode = 'edit'; // edit|view

    public int $conceptNoteId;
    public $conceptNote;

    public string $planStatus = 'draft';
    public ?string $financialYear = null;

    public bool $readonly = false;

    // (keep your existing public properties here…)
    // selectedActivityId, indicators, amounts, savedLines, modals fields, etc.

    public function mount($plan): void
    {
        $this->planId = (int)$plan;

        $p = DB::table('implementation_plans')->where('id', $this->planId)->first();
        abort_if(!$p, 404);

        $this->conceptNoteId = (int)$p->concept_note_id;
        $this->conceptNote   = ConceptNote::findOrFail($this->conceptNoteId);

        $this->planStatus = $p->status ?? 'draft';
        $this->financialYear = $p->financial_year;

        // if route is /view OR plan status is not draft => readonly
        $route = request()->route()?->getName();
        $this->mode = ($route === 'impl.plan.view') ? 'view' : 'edit';
        $this->readonly = ($this->mode === 'view') || in_array($this->planStatus, ['submitted','approved'], true);

        // Load all your existing data using $this->conceptNoteId + $this->financialYear + $this->planId
        // IMPORTANT: saved lines should query where implementation_plan_id = $this->planId
        $this->loadAll();
    }

    private function loadAll(): void
    {
        // TODO: copy your existing loader methods here
        // loadActivities(), loadIndicatorTargets(), loadSavedLines(), etc.
        // make sure saved lines: where('implementation_plan_id', $this->planId)
    }

    // ✅ SUBMIT should only work if not readonly
    public function submitPlan(): void
    {
        if ($this->readonly) return;

        DB::transaction(function () {
            DB::table('implementation_plans')->where('id', $this->planId)->update([
                'status' => 'submitted',
                'submitted_by' => auth()->id(),
                'submitted_at' => now(),
                'updated_at' => now(),
            ]);
        });

        $this->planStatus = 'submitted';
        $this->readonly = true;

        $this->dispatch('swal:success', title: 'Submitted successfully. Now view-only.');
    }

    public function render()
    {
        return view('livewire.implementation-plan-editor-component')
            ->layout('layouts.app');
    }
}
