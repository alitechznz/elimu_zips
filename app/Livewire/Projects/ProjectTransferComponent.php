<?php

namespace App\Livewire\Projects;

use App\Models\ConceptNote;
use App\Models\Institution;
use App\Models\Ministry;
use App\Models\ProjectTransfer;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectTransferComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;
    public $institutions = [];

    public $project, $institution, $responsible_user, $attachment, $notes, $projecttransfer_id, $concept_note_id, $ministry = null;

    public function mount(ConceptNote $project)
    {
        $this->concept_note_id = $project->id;
        $this->project = $project;
    }


    public function create()
    {
        $this->resetField();
    }

    public function updatedMinistry($value)
    {
        $this->institutions = Institution::where('ministry_id', $value)->get();
    }

    public $institution_users = [];
    public function updatedInstitution($value)
    {
        $this->institution_users = User::where('institution_id', $value)->get();
    }

    public function store()
    {
        $this->validate([
            'ministry' => 'required',
            'institution' => 'required',
            'responsible_user' => 'required',
            'attachment' => 'nullable',
            'notes' => 'required|max:230',
        ]);
        $filePath = null;
        if ($this->attachment) {
            $this->validate(['attachemnent' => 'required|file|mimes:pdf|max:3072']);
            $filePath = $this->attachemnent->store('project-transfer', 'public');
        }

        ProjectTransfer::updateOrCreate(['id' => $this->projecttransfer_id], [
            'concept_note_id' => $this->concept_note_id,
            'institution_id' => $this->project->organization_name,
            'responsible_user_id' => $this->project->responsible_user,
            'attachment' => $filePath,
            'notes' => $this->notes,
            'user_id' => auth()->user()->id
        ]);

        $this->project->update([
            'organization_name' => $this->institution,
            'responsible_user' => $this->responsible_user,
        ]);

        $this->dispatch('swal:info', title: $this->projecttransfer_id ? 'Project Transfer Updated.' : 'Project Transfer Created');

        $this->resetField();

        //close modal
        $this->dispatch('closeModal');
    }

    public function rollback($projecttransfer_id)
    {
        $this->resetErrorBag();
        $this->update  = true;
        $this->projecttransfer_id = $projecttransfer_id;

        $projecttransfer = ProjectTransfer::findOrFail($projecttransfer_id);
        $this->institution = $projecttransfer->institution_id;
        $this->responsible_user = $projecttransfer->responsible_user;
        $this->attachment = $projecttransfer->attachment;
        $this->notes = $projecttransfer->notes;
    }

    private function resetField()
    {
        $this->reset('ministry','institution', 'responsible_user', 'attachment', 'notes', 'projecttransfer_id', 'update');
    }

    public function render()
    {
        $projecttransfers = ProjectTransfer::query()->latest();
        if ($this->search_keyword) {
            $projecttransfers->where('id', $this->search_keyword)
                ->orWhere('institution_id', 'like', '%' . $this->search_keyword . '%')->orWhere('responsible_user_id', 'like', '%' . $this->search_keyword . '%');
        }

        $projecttransfers = $projecttransfers->paginate();


        return view('livewire.projects.project-transfer-component', [
            'projecttransfers' => $projecttransfers,
            'ministries' => Ministry::all(),
        ])->layout('layouts.app');
    }
}
