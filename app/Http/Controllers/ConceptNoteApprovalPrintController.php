<?php

namespace App\Http\Controllers;

use App\Models\ConceptNote;
use Illuminate\Http\Request;

class ConceptNoteApprovalPrintController extends Controller
{
    public function printaa(Request $request)
    {
        $query = ConceptNote::query()
            ->where('process_status', 6) // ✅ Approved only
            ->orderBy('id', 'desc');

        // Apply search
        if ($request->search_keyword) {
            $query->where('projectname', 'like', '%' . $request->search_keyword . '%');
        }

        // 🔥 NO pagination – print everything
        $conceptNotes = $query->get();

        return view('prints.concept-note-approval-list', compact('conceptNotes'));
    }


    public function print(Request $request)
{
    $query = ConceptNote::query()
        ->where('process_status', 6) // Approved only
        ->orderBy('id', 'desc');

    // ✅ APPLY SEARCH FROM LIVEWIRE
    if ($request->filled('search_keyword')) {
        $query->where('projectname', 'like', '%' . $request->search_keyword . '%')
              ->orWhere('project_code', 'like', '%' . $request->search_keyword . '%');
    }

    // 🔥 PRINT CURRENT LIST ONLY (NO PAGINATION)
    $conceptNotes = $query->get();

    return view('prints.concept-note-approval-list', compact('conceptNotes'));
}

}
