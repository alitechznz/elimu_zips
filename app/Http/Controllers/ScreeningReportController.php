<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConceptNote;
use App\Models\Screening;
use App\Models\ProjectQuestion;
use Mpdf\Mpdf;


use Illuminate\Support\Facades\Storage;
// use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use view;


use SimpleSoftwareIO\QrCode\Facades\QrCode;


class ScreeningReportController extends Controller
{
    //
    public function export($id)
    {

        $conceptNote = ConceptNote::with(['sector', 'user'])->findOrFail($id);
        $questions = ProjectQuestion::where('page', 'screening')->get();
        $screenings = Screening::where('conceptnote_id', $id)->get()->keyBy('projectquestion_id');

        // Prepare mapping for answers, comments, and scores
        $answers = [];
        $comments = [];
        $scores = [];

        // foreach ($screenings as $screening) {
        //     $answers[$screening->question_id] = $screening->answer;
        //     $comments[$screening->question_id] = $screening->comment;
        //     $scores[$screening->question_id] = $screening->score;
        // }

        foreach ($screenings as $screening) {
            $answers[$screening->projectquestion_id] = $screening->answer;
            $comments[$screening->projectquestion_id] = $screening->comment;
            $scores[$screening->projectquestion_id] = (int) $screening->score;
        }


        $totalQuestions = $questions->count();
        $yesCount = collect($answers)->filter(fn($a) => $a === 'yes')->count();
        $totalScore = array_sum($scores);
        $totalPossibleScore = $questions->sum('score_weight');

        

    //   // Define the text and filename
    //     $qrText = 'Screening Report for Concept Note ID: ' . $conceptNote->id;
    //     $qrFileName = "qr-{$conceptNote->id}.png";

    //    // Define text and filename
    //     $qrText = 'Screening Report for Concept Note ID: ' . $conceptNote->id;
    //     $qrFileName = "qr-{$conceptNote->id}.png";

    //     // Generate QR using Endroid QrCode
    //     $result = Builder::create()
    //         ->writer(new PngWriter())
    //         ->data($qrText)
    //         ->size(150)
    //         ->margin(10)
    //         ->build();

    //     // Save to storage/public
    //     Storage::disk('public')->put($qrFileName, $result->getString());

    //     // Get full public path for embedding in PDF
    //     $qrPath = public_path("storage/{$qrFileName}");

        // Save the PDF first to generate a public URL for the QR code
        $pdfFileName = "screening-report-{$conceptNote->id}.pdf";
        $pdfPath = storage_path("app/public/{$pdfFileName}");
        $pdfUrl = asset("storage/{$pdfFileName}");

        // Generate the QR code that links to the PDF
        $qrResult = Builder::create()
            ->writer(new PngWriter())
            ->data($pdfUrl)
            ->size(150)
            ->margin(5)
            ->build();

        // Save QR code to file
        $qrFileName = "qr-{$conceptNote->id}.png";
        Storage::disk('public')->put($qrFileName, $qrResult->getString());
        $qrPath = public_path("storage/{$qrFileName}");



        // Use global view() helper
        $html = view('pdf.screening-report', compact(


            'conceptNote', 'questions', 'answers', 'comments', 'scores',
            'totalQuestions', 'yesCount', 'totalScore', 'totalPossibleScore', 'qrPath'
        ))->render();


        $mpdf = new Mpdf(['tempDir' => storage_path('app/mpdf')]);
        // Set footer: page number in center, printed date on right
        $printedDate = now()->format('d M Y, H:i');
        $mpdf->SetFooter('{PAGENO} │ Printed: ' . $printedDate);
        $mpdf->WriteHTML($html);
        $mpdf->Output($pdfPath, 'F'); // Save first (for QR download)

        return $mpdf->Output('screening-report.pdf', 'I'); // I = inline browser, D = download


    }
}
