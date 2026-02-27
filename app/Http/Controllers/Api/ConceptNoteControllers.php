<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{ConceptNote, ScreeningReport, Proposal, AppraisalReport, Contract, Expenditure};
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ConceptNoteControllers extends Controller
{
    //
    public function index() { return ConceptNote::all(); }

    public function show($id) { return ConceptNote::findOrFail($id); }

    public function byInstitution($id) {
        return ConceptNote::where('institution_id', $id)->get();
    }

    public function byYear($year) {
        return ConceptNote::whereYear('created_at', $year)->get();
    }

    public function approvedList() {
        return ConceptNote::where('approval_status', 'approved')->get();
    }
}
