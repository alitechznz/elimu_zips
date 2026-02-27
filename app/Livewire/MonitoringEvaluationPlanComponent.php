<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\MonitoringPlanComment;
use Livewire\Component;
use Livewire\WithPagination;

class MonitoringEvaluationPlanComponent extends Component
{


    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $code, $remark;
    public $search_keyword = null;
    public $update = false;
    public $concept_note_id = null;

    public $action, $comment, $comment_id = null;

    public function create()
    {
        $this->resetField();
    }

    public function sendComment()
    {
        $this->validate([
            'action' => 'required',
            'comment' => 'required',
        ]);
        MonitoringPlanComment::updateOrCreate(['id' => $this->comment_id], [
            'concept_note_id' => $this->concept_note_id,
            'action' => $this->action,
            'comment' => $this->comment,
        ]);

        $this->dispatch('swal:info', title: $this->comment_id ? 'Comment Updated.' : 'Comment Created');

        $this->resetField();

        //close modal
        $this->dispatch('closeModal');
    }

    public function edit($comment_id)
    {
        $this->resetErrorBag();
        $this->update  = true;
        $this->comment_id = $comment_id;

        $sector = MonitoringPlanComment::findOrFail($comment_id);
        $this->action = $sector->action;
        $this->comment = $sector->comment;
    }

    private function resetField()
    {
        $this->reset('action', 'comment', 'comment_id', 'update', 'concept_note_id');
    }

    public function openCommentModal($conceptNoteId)
    {
        $this->resetErrorBag();
        $this->resetField();
        $this->concept_note_id = $conceptNoteId;
        $this->dispatch('openCommentModal');
    }



    public function render()
    {
        $conceptNotes = ConceptNote::query()
            ->where('type', 'proposal')
            ->where('process_status', 6)
            ->with('sector')->latest();
        if ($this->search_keyword) {
            $conceptNotes->where('id', $this->search_keyword)
                ->orWhere('projectname', 'like', '%' . $this->search_keyword . '%')->orWhere('startdate', 'like', '%' . $this->search_keyword . '%');
        }

        $conceptNotes = $conceptNotes->paginate();


        return view('livewire.monitoring-evaluation-plan-component', [
            'conceptNotes' => $conceptNotes,
        ])->layout('layouts.app');
    }
}
