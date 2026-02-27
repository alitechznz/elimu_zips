<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\ImplementationDecision;
use App\Models\ProjectProposalActivity;
use App\Models\ProjectProposalOutcome;
use App\Models\ProjectProposalOutput;
use App\Models\RequestExtension;
use Livewire\Component;

class ManageExtensionComponent extends Component
{
    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;

    public $selectedRequest = null;
    public $action, $comment, $comment_id;

    // public function loadRequestDetails($requestId)
    // {
    //     $this->selectedRequest = RequestExtension::with(['conceptNote', 'outcome', 'output', 'proposalActivity'])
    //         ->findOrFail($requestId);
    // }

    public function loadRequestDetails($requestId)
    {
        $this->selectedRequest = RequestExtension::with(['conceptNote', 'outcome', 'output', 'proposalActivity'])
            ->findOrFail($requestId);
    }


    public function addComment()
    {
        $this->validate([
            'action' => 'required',
            'comment' => 'required|string',
        ]);

        if (!$this->selectedRequest) {
            session()->flash('error', 'No selected request.');
            return;
        }

        // Hifadhi comment
        ImplementationDecision::create([
            'implementationreport_id' => $this->selectedRequest->id,
            'comment' => $this->comment,
            'action' => $this->action,
            'decision_status' => 6,
        ]);

        // Update concept_note status
        if ($this->selectedRequest->id) {
            ConceptNote::where('id', $this->selectedRequest->id)->update([
                'requested_status' => 6,
            ]);
        }

        $this->dispatch('swal:info', title: $this->comment_id ? 'Comment  Updated.' : 'Comment  Created');

        $this->resetField();

        //close modal
        $this->dispatch('closeModal');
    }

    private function resetField()
    {
        $this->reset('action', 'comment', 'comment_id');
    }

    public function render()
    {
        $requestExtensions = RequestExtension::query()
            ->with(['conceptNote', 'proposalActivity'])
            ->latest();

        if ($this->search_keyword) {
            // Adjust query to search within relationship fields
            $requestExtensions->whereHas('conceptNote', function ($query) {
                $query->where('projectname', 'like', '%' . $this->search_keyword . '%');
            })
                ->orWhereHas('output', function ($query) {
                    $query->where('reporting_period', 'like', '%' . $this->search_keyword . '%');
                });
        }

        $requestExtensions = $requestExtensions->paginate();

        return view('livewire.manage-extension-component', [
            'requestExtensions' => $requestExtensions,
            'projects' => ConceptNote::where('type', 'proposal')->where('process_status', 6)->get(),
            'outcomes' => ProjectProposalOutcome::all(),
            'outputs' => ProjectProposalOutput::all(),
            'activities' => ProjectProposalActivity::all(),
        ])->layout('layouts.app');
    }
}
