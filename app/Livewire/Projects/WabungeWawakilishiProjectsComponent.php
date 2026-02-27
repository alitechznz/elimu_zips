<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\MpProject;

class WabungeWawakilishiProjectsComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $modalTitle = 'Add Project';
    public $editId = null;

    public $member_type = 'MBUNGE';
    public $project_title = '';
    public $constituency = '';
    public $amount = null;
    public $currency = 'TZS';
    public $status = 'Draft';
    public $description = '';

    public $deleteId = null;

    protected function rules()
    {
        return [
            'member_type'   => 'required|in:MBUNGE,WAKILISHI',
            'project_title' => 'required|string|min:3',
            'constituency'  => 'nullable|string|max:255',
            'amount'        => 'nullable|numeric|min:0',
            'currency'      => 'required|string|max:10',
            'status'        => 'required|in:Draft,Submitted,Approved,Ongoing,Completed',
            'description'   => 'nullable|string',
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function resetForm()
    {
        $this->reset([
            'editId','member_type','project_title','constituency','amount','currency','status','description'
        ]);
        $this->member_type = 'MBUNGE';
        $this->currency = 'TZS';
        $this->status = 'Draft';
        $this->modalTitle = 'Add Project';
    }

    public function openCreate()
    {
        $this->resetForm();
        $this->dispatch('open-mp-modal');
    }

    public function openEdit($id)
    {
        $row = MpProject::findOrFail($id);

        $this->editId = $row->id;
        $this->member_type = $row->member_type;
        $this->project_title = $row->project_title;
        $this->constituency = $row->constituency;
        $this->amount = $row->amount;
        $this->currency = $row->currency;
        $this->status = $row->status;
        $this->description = $row->description;

        $this->modalTitle = 'Edit Project';
        $this->dispatch('open-mp-modal');
    }

    public function save()
    {
        $data = $this->validate();
        $data['created_by'] = $data['created_by'] ?? (Auth::id() ?? null);

        if ($this->editId) {
            MpProject::where('id', $this->editId)->update($data);
            session()->flash('success', 'Project updated successfully.');
        } else {
            MpProject::create($data);
            session()->flash('success', 'Project created successfully.');
        }

        $this->dispatch('close-mp-modal');
        $this->resetForm();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->dispatch('open-delete-modal');
    }

    public function delete()
    {
        if ($this->deleteId) {
            MpProject::where('id', $this->deleteId)->delete();
            session()->flash('success', 'Project deleted.');
        }
        $this->deleteId = null;
        $this->dispatch('close-delete-modal');
    }

    public function render()
    {
        $rows = MpProject::query()
            ->when($this->search, function ($q) {
                $q->where('project_title', 'like', '%' . $this->search . '%')
                  ->orWhere('constituency', 'like', '%' . $this->search . '%')
                  ->orWhere('id', $this->search);
            })
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.projects.wabunge-wawakilishi-projects-component', compact('rows'))->layout('layouts.app');
    }
}
