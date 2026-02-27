<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{ConceptNote, Screening, Proposal, AppraisalReport, Contract, Expenditure};
use App\Models\User;;
use Illuminate\Support\Facades\Hash;

class ScreeningReportController extends Controller
{
    //
    public function show($id) {
        return Screening::where('concept_note_id', $id)->firstOrFail();
    }
}
