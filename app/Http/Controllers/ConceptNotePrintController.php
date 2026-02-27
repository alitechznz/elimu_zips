<?php

namespace App\Http\Controllers;

use App\Models\ConceptNote;
use Illuminate\Http\Request;

class ConceptNotePrintController extends Controller
{
    public function print(Request $request)
    {
        $query = ConceptNote::with('decisionFlows')
            ->where('type', 'National Concept Note')
            ->orderBy('id', 'desc');

        // Apply search (same as Livewire)
        if ($request->search_keyword) {
            $query->where('projectname', 'like', '%' . $request->search_keyword . '%');
        }

        // 🔥 IMPORTANT: get ALL records (no pagination)
        $conceptNotes = $query->get();

        return view('prints.concept-note-list', compact('conceptNotes'));
    }
}
