<?php

namespace App\Livewire;

use App\Models\Institution;
use App\Models\Ministry;
use App\Models\Sector;
use Livewire\Component;
use Livewire\WithPagination;

class InstitutionComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;

    public $name, $ministry, $address, $code, $web_url, $institution_id, $type, $phone_number = null;
    public $vote_number;

    // ===== Assign Sectors Modal =====
    public $sectorInstitutionId = null;
    public array $selectedSectors = [];
    public $allSectors = []; // collection (loaded when modal opens)

    public function create()
    {
        $this->resetField();
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'ministry' => 'required',
            'address' => 'required|max:3000',
            'code' => 'required',
            'type' => 'required',
            'phone_number' => 'nullable',
            'vote_number' => 'required_if:type,VOTE|nullable',
        ]);

        Institution::updateOrCreate(['id' => $this->institution_id], [
            'name' => $this->name,
            'ministry_id' => $this->ministry,
            'address' => $this->address,
            'vote_number' => $this->vote_number,
            'code' => $this->code,
            'web_url' => $this->web_url,
            'type' => $this->type,
            'phone_number' => $this->phone_number,
        ]);

        $this->dispatch('swal:info', title: $this->institution_id ? 'Institution Updated.' : 'Institution Created');

        $this->resetField();
        $this->dispatch('closeModal'); // close institution modal
    }

    public function edit($institution_id)
    {
        $this->resetErrorBag();
        $this->update  = true;
        $this->institution_id = $institution_id;

        $institution = Institution::findOrFail($institution_id);
        $this->name = $institution->name;
        $this->ministry = $institution->ministry_id;
        $this->address = $institution->address;
        $this->code = $institution->code;
        $this->vote_number = $institution->vote_number;
        $this->web_url = $institution->web_url;
        $this->type = $institution->type;
        $this->phone_number = $institution->phone_number;
    }

    public function deleteConfirm(Institution $institution)
    {
        $this->delete_confirm = $institution;
    }

    public function destroy()
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:info', title: 'Institution Deleted');
    }

    public function updatedType($value)
    {
        if ($value !== 'VOTE') {
            $this->vote_number = null;
        }
    }

    // =========================
    // Assign Sectors
    // =========================
    public function openSectorModal($institutionId): void
    {
        $this->resetErrorBag();

        $this->sectorInstitutionId = $institutionId;

        // load all sectors for multi select
        // $this->allSectors = Sector::orderBy('name')->get();
        $this->allSectors = Sector::orderBy('name', 'asc')->get();


        // pre-select existing
        $inst = Institution::with('sectors:id')->findOrFail($institutionId);
        $this->selectedSectors = $inst->sectors->pluck('id')->map(fn ($x) => (string)$x)->toArray();

        $this->dispatch('openSectorModal');
    }


    public function selectAllSectors(): void
    {
        $this->selectedSectors = collect($this->allSectors)->pluck('id')->map(fn($x)=>(string)$x)->toArray();
    }

    public function clearAllSectors(): void
    {
        $this->selectedSectors = [];
    }


    public function saveInstitutionSectors(): void
    {
        $this->validate([
            'sectorInstitutionId' => 'required|exists:institutions,id',
            'selectedSectors'     => 'array|min:1',
            'selectedSectors.*'   => 'exists:sectors,id',
        ]);

        $inst = Institution::findOrFail($this->sectorInstitutionId);

        // replace all selected sectors
        $inst->sectors()->sync($this->selectedSectors);

        $this->dispatch('swal:info', title: 'Sectors Assigned Successfully');

        $this->sectorInstitutionId = null;
        $this->selectedSectors = [];
        $this->dispatch('closeSectorModal');
    }

    private function resetField()
    {
        $this->reset('name', 'ministry', 'web_url', 'code', 'vote_number', 'address', 'institution_id', 'update', 'type', 'phone_number');
    }

    public function render()
    {
        $institutions = Institution::query()
            ->with('sectors:id,name') // optional (to display badges)
            ->latest();

        if ($this->search_keyword) {
            $institutions->where('id', $this->search_keyword)
                ->orWhere('name', 'like', '%' . $this->search_keyword . '%')
                ->orWhere('ministry_id', 'like', '%' . $this->search_keyword . '%')
                ->orWhere('address', 'like', '%' . $this->search_keyword . '%');
        }

        $institutions = $institutions->paginate(100);

        return view('livewire.institution-component', [
            'institutions' => $institutions,
            'ministries' => Ministry::all(),
        ])->layout('layouts.app');
    }
}
