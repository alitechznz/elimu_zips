<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use App\Models\ConceptNote;
use App\Models\ConceptNoteExplanation;
use App\Models\ConceptNoteFinanceArrangement;
use Illuminate\Support\Facades\View;
use Mpdf\Mpdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class ConceptNotePDFComponent extends Component
{
    public $conceptNote;
    public $cn_id = 0;

    // General
    public $sector_name, $responsible_officer, $administrative_unit, $outcome;

    // Explanation
    public $project_background, $project_justification, $proposed_outcomes;
    public $project_outline_approach, $project_outline_outputs, $project_outline_inputs, $project_outline_sustainabilityRisk;

    // Finance (multi)
    public $financeRows = [];
    public $totalsByCurrency = [];

    private function loadFinances(): void
    {
        $this->financeRows = ConceptNoteFinanceArrangement::where('concept_note_id', $this->cn_id)
            ->select('id', 'financing_modality', 'currency_type', 'total_project_cost', 'tentative_financing_arrangement')
            ->orderBy('currency_type')
            ->orderByDesc('id')
            ->get();

        $this->totalsByCurrency = $this->financeRows
            ->groupBy('currency_type')
            ->map(fn($rows) => $rows->sum('total_project_cost'))
            ->toArray();
    }

    private function loadReportData($id): void
    {
        $this->cn_id = (int) $id;

        // ConceptNote + relations
        $this->conceptNote = ConceptNote::with([
            'sector',
            'user',
            'outcome',
            'projectLocations',
            'organization',
        ])->where('id', $this->cn_id)->firstOrFail();

        // Basic fields
        $this->sector_name = $this->conceptNote->sector?->name;
        $this->responsible_officer = $this->conceptNote->user?->name;
        $this->outcome = $this->conceptNote->outcome?->name;

        // Administrative Unit (DB)
        $this->administrative_unit = $this->conceptNote->organization?->name;

        // Explanations
        
        $explanations = ConceptNoteExplanation::where('conceptNote_id', $this->cn_id)->first();

        $this->project_background = $explanations->background ?? null;
        $this->project_justification = $explanations->justification ?? null;
        $this->proposed_outcomes = $this->normalizeToListHtml($explanations->outcome ?? ($explanations->outcomes ?? null) );

        $this->project_outline_approach = $this->normalizeToListHtml($explanations->overall_approach ?? null);
        $this->project_outline_outputs  = $this->normalizeToListHtml($explanations->outputs ?? null);
        $this->project_outline_inputs   = $this->normalizeToListHtml($explanations->overall_inputs ?? ($explanations->inputs ?? null));
        $this->project_outline_sustainabilityRisk = $this->normalizeToListHtml($explanations->overall_sustainabilityRisk ?? ($explanations->sustainabilityRisk ?? null));

        // Finance (MULTIPLE rows)
        $this->loadFinances();

        $this->administrative_unit = $this->conceptNote->organization_inst?->name;
       
        if (!$this->administrative_unit) {
            $this->administrative_unit = \App\Models\Institution::where('id', $this->conceptNote->organization_name)->value('name');
        }
    }

    public function generateQrCodeBase64($text)
    {
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($text)
            ->size(120)
            ->margin(10)
            ->build();

        return 'data:image/png;base64,' . base64_encode($result->getString());
    }

    public function printConceptNotePdf($id)
    {
        $this->loadReportData($id);

        $qrText = route('download.pdf', ['id' => $this->cn_id]);
        $qrCode = $this->generateQrCodeBase64($qrText);

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_top' => 15,
            'margin_bottom' => 25,
            'margin_header' => 10,
            'margin_footer' => 0,
            'tempDir' => storage_path('app/public/documents')
        ]);

        $footerHtml = View::make('livewire.reports.partials.mpdffooter', [
            'qrCode' => $qrCode
        ])->render();
        $mpdf->SetHTMLFooter($footerHtml);

        $contentHtml = View::make('livewire.reports.concept-note-p-d-f-component', [
            'conceptNote' => $this->conceptNote,
            'sector_name' => $this->sector_name,
            'outcome' => $this->outcome,
            'responsible_officer' => $this->responsible_officer,
            'administrative_unit' => $this->administrative_unit,

            'project_background' => $this->project_background,
            'project_justification' => $this->project_justification,
            'proposed_outcomes' => $this->proposed_outcomes,
            'project_outline_approach' => $this->project_outline_approach,
            'project_outline_outputs' => $this->project_outline_outputs,
            'project_outline_inputs' => $this->project_outline_inputs,
            'project_outline_sustainabilityRisk' => $this->project_outline_sustainabilityRisk,

            // Finance
            'financeRows' => $this->financeRows,
            'totalsByCurrency' => $this->totalsByCurrency,

            'projectLocations' => $this->conceptNote->projectLocations ?? [],
            'qrCode' => $qrCode,
        ])->render();

        $mpdf->WriteHTML($contentHtml);

        $filePath = storage_path("app/public/documents/{$this->cn_id}.pdf");
        $mpdf->Output($filePath, 'F');

        $mpdf->Output("Concept_Note_{$this->cn_id}.pdf", 'I');
    }

    public function mount($id)
    {
        $this->loadReportData($id);
    }

private function normalizeToListHtml(?string $text): string
{
    $text = trim((string)$text);
    if ($text === '') return '';

    // If already HTML list from CKEditor, keep it
    if (stripos($text, '<ul') !== false || stripos($text, '<ol') !== false || stripos($text, '<li') !== false) {
        return $text;
    }

    // Normalize bullet symbols into new lines
    // $text = str_replace(["•", "●", "▪", "–", "—", "*", "-"], "\n• ", $text);
    $text = str_replace(["•", "●", "▪", "–", "—"], "\n• ", $text);

    // Split lines
    $lines = preg_split("/\r\n|\n|\r/", $text);
    $lines = array_values(array_filter(array_map('trim', $lines)));

    if (count($lines) <= 1) {
        return '<p>' . e($text) . '</p>';
    }

    // Detect list type
    $isBullet = 0;
    $isNumber = 0;
    $isRoman  = 0;

    foreach ($lines as $ln) {
        // if (preg_match('/^(•|\-|\*)\s+/', $ln)) $isBullet++;
        if (preg_match('/^(?:•\s+|\-\s+|\*\s+)/u', $ln)) $isBullet++;
        if (preg_match('/^\d+[\.\)]\s+/', $ln)) $isNumber++;
        if (preg_match('/^(?:(?:ix|iv|v?i{0,3})|[ivxlcdm]+)[\.\)]\s+/i', $ln)) $isRoman++;
    }

    // Bullet list
    if ($isBullet >= $isNumber && $isBullet >= $isRoman && $isBullet > 0) {
        // $items = array_map(fn($ln) => preg_replace('/^(•|\-|\*)\s+/', '', $ln), $lines);
        $items = array_map(fn($ln) => preg_replace('/^(?:•\s+|\-\s+|\*\s+)/u', '', $ln), $lines);
        $html = '<ul>';
        foreach ($items as $it) $html .= '<li>' . e($it) . '</li>';
        $html .= '</ul>';
        return $html;
    }

    // Roman list
    if ($isRoman > 0 && $isRoman >= $isNumber) {
        $items = array_map(fn($ln) => preg_replace('/^(?:(?:ix|iv|v?i{0,3})|[ivxlcdm]+)[\.\)]\s+/i', '', $ln), $lines);
        $html = '<ol type="i">';
        foreach ($items as $it) $html .= '<li>' . e($it) . '</li>';
        $html .= '</ol>';
        return $html;
    }

    // Number list
    if ($isNumber > 0) {
        $items = array_map(fn($ln) => preg_replace('/^\d+[\.\)]\s+/', '', $ln), $lines);
        $html = '<ol>';
        foreach ($items as $it) $html .= '<li>' . e($it) . '</li>';
        $html .= '</ol>';
        return $html;
    }

    // Default: paragraphs
    return '<p>' . e(implode("</p><p>", $lines)) . '</p>';
}



    public function render()
    {
        return view('livewire.reports.concept-note-p-d-f-component', [
            'conceptNote' => $this->conceptNote,
            'sector_name' => $this->sector_name,
            'outcome' => $this->outcome,
            'responsible_officer' => $this->responsible_officer,
            'administrative_unit' => $this->administrative_unit,

            'project_background' => $this->project_background,
            'project_justification' => $this->project_justification,
            'proposed_outcomes' => $this->proposed_outcomes,
            'project_outline_approach' => $this->project_outline_approach,
            'project_outline_outputs' => $this->project_outline_outputs,
            'project_outline_inputs' => $this->project_outline_inputs,
            'project_outline_sustainabilityRisk' => $this->project_outline_sustainabilityRisk,

            'financeRows' => $this->financeRows,
            'totalsByCurrency' => $this->totalsByCurrency,
            'projectLocations' => $this->conceptNote->projectLocations ?? [],
            'administrative_unit' => $this->administrative_unit,

        ]);
    }
}
