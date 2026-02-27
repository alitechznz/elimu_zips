<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mpdf\Mpdf;
use App\Models\ConceptNote;
use App\Models\DecisionFlow;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class RequestListImplementationController extends Controller
{
    public $organization_id, $organization_name;
    public $concept_note;
    //
    public function printImplementationRequests()
    {
        $concepts = ConceptNote::with('decisionFlows')->get();

        $now = Carbon::now(); // This returns a Carbon instance for the current date and time
        if (auth()->check()) {
            $userId = auth()->id();

            $user_org = auth()->user()->ministryUser?->ministry?->name;
            $user_org_short = auth()->user()->ministryUser?->ministry?->short_name;
            $user_org_id = auth()->user()->ministryUser?->ministry?->id;

            $this->organization_id = $user_org_id;
            $this->organization_name = $user_org.' ('.$user_org_short.')';

        }
        // $this->concept_note = ConceptNote::where('type', 'Proposal Note')->where('requested_status','<', 6)->get();

        if (auth()->check()) {
            if (auth()->user()->hasAnyRole(['Admin', 'Super admin', 'Chairman ZPC'])) {
                // Fetch all items from each mod
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [0, 1, 2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('MDA Planning Officer')){

                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [0, 1, 2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('DPPR')){
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [1, 2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('PS')){
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('ES')){
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [3, 4, 5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('NP Commissioner')){
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [4, 5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('ZPC Planning Officer')){
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [5, 10, 50])->where('type','Proposal Note')->get();

            } elseif(auth()->user()->hasRole('M&E Commissioner')){
                $this->concept_note = ConceptNote::with('decisionFlows')->whereIn('requested_status', [5, 10, 50])->where('type','Proposal Note')->get();

            } else {
                $this->concept_note = ConceptNote::where('requested_status', 0)->where('type','Proposal Note')->get();

            }
        }
        // if ($this->concept_note) {
        //     // $this->concept_note_id = $concept_note->id;
        // }

        $html = view('pdf.implementation-requests', compact('concepts'))->render();

        $mpdf = new Mpdf();
        $mpdf->SetTitle('Implementation Request List');
        $mpdf->WriteHTML($html);
        return $mpdf->Output('Implementation_Requests.pdf', 'I'); // 'I' for inline view
    }
}
