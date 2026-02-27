<?php

namespace App\Livewire\Shared\Services;

use App\Models\ConceptNote;
use App\Models\ConceptNoteFinanceArrangement;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function baseConceptQuery(?string $fy, ?int $sector_id, ?int $institution_id)
    {
        $q = ConceptNote::query();

        if ($fy) $q->where('budget_year', $fy);
        if ($sector_id) $q->where('sector_id', $sector_id);
        if ($institution_id) $q->where('organization_name', $institution_id);

        return $q;
    }

    public function financeQuery(?string $fy, ?int $sector_id, ?int $institution_id)
    {
        $q = ConceptNoteFinanceArrangement::query()
            ->join('concept_notes', 'concept_notes.id', '=', 'concept_note_finance_arrangement.concept_note_id');

        if ($fy) $q->where('concept_notes.budget_year', $fy);
        if ($sector_id) $q->where('concept_notes.sector_id', $sector_id);
        if ($institution_id) $q->where('concept_notes.organization_name', $institution_id);

        return $q;
    }

    public function totalsByCurrency($financeQ): array
    {
        return $financeQ
            ->select('currency_type', DB::raw('SUM(total_project_cost) AS total'))
            ->groupBy('currency_type')
            ->orderBy('currency_type')
            ->pluck('total', 'currency_type')
            ->toArray();
    }
}
