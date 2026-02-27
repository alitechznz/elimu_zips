<?php

namespace App\Livewire\Programs;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use App\Models\Program;
use App\Models\Ministry;
use App\Models\Institution;
use App\Models\Sector;
use App\Models\SectorInstitutionProgram;
use App\Models\ConceptNote;
use App\Models\ProgramProjectAssignment;

class ProgramComponent extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;

    public $program_name = '';
    public $expected_start_date = '';
    public $expected_end_date = '';
    public $status = '';
    public $program_id = null;

    public $selected_sectors = [];
    public $selected_institutions = [];
    public $institutions;
    public $sectors;

    /** 🔥 NEW */
    public $programSuggestions = [];
    public $programExists = false;

    /** 📋 PROJECT ASSIGNMENT PROPERTIES */
    public $current_program_id = null;
    public $available_projects = [];
    public $assigned_project_ids = [];
    public $selected_project_ids = [];
    public $projects_by_institution = [];
    public $search_project = '';

    #[On('loadOptions')]
    public function loadOptions()
    {
        $this->sectors = Sector::with('ministry')
            ->orderBy('name')
            ->get();

        $this->institutions = Institution::orderBy('name')
            ->select('id', 'name')
            ->get();
    }

    public function mount()
    {
        $this->loadOptions();
    }

    public function create()
    {
        $this->resetField();
    }

    /**
     * 🔥 LIVE SEARCH WHEN TYPING PROGRAM NAME
     */
    public function updatedProgramName($value)
    {
        if (strlen($value) < 2) {
            $this->programSuggestions = [];
            $this->programExists = false;
            return;
        }

        $this->programSuggestions = Program::where(
            'program_name',
            'like',
            '%' . $value . '%'
        )
            ->limit(5)
            ->get();

        $this->programExists = Program::where(
            'program_name',
            $value
        )
            ->exists();
    }

    /**
     * 🔥 WHEN USER CLICKS A SUGGESTION
     */
    public function selectProgram($name)
    {
        $this->program_name = $name;
        $this->programSuggestions = [];
        $this->programExists = true;
    }

    public function store()
    {
        if ($this->programExists && !$this->update) {
            $this->addError('program_name', 'This program is already registered.');
            return;
        }

        $this->validate([
            'program_name' => 'required|string|unique:programs,program_name,' . $this->program_id,
            'expected_start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:expected_start_date',
            'status' => 'required|in:active,inactive',
            'selected_sectors' => 'required|array|min:1',
            'selected_institutions' => 'required|array|min:1',
        ], [
            'program_name.required' => 'Program name is required',
            'program_name.unique' => 'This program is already registered',
            'expected_start_date.required' => 'Start date is required',
            'expected_end_date.required' => 'End date is required',
            'expected_end_date.after' => 'End date must be after start date',
            'status.required' => 'Status is required',
            'selected_sectors.required' => 'At least one sector must be selected',
            'selected_institutions.required' => 'At least one institution must be selected',
        ]);

        $program = Program::updateOrCreate(
            ['id' => $this->program_id],
            [
                'program_name' => $this->program_name,
                'expected_start_date' => $this->expected_start_date,
                'expected_end_date' => $this->expected_end_date,
                'status' => $this->status,
            ]
        );

        SectorInstitutionProgram::where('program_id', $program->id)->delete();

        foreach ($this->selected_sectors as $sector_id) {
            foreach ($this->selected_institutions as $institution_id) {
                SectorInstitutionProgram::create([
                    'program_id' => $program->id,
                    'sector_id' => $sector_id,
                    'institution_id' => $institution_id,
                ]);
            }
        }

        $this->dispatch(
            'swal:info',
            title: $this->program_id
                ? 'Program Updated Successfully.'
                : 'Program Created Successfully'
        );

        $this->resetField();
        $this->loadOptions();
        $this->dispatch('closeModal');
    }

    public function edit($program_id)
    {
        $this->resetErrorBag();
        $this->update = true;
        $this->program_id = $program_id;

        $program = Program::findOrFail($program_id);

        $this->program_name = $program->program_name;
        $this->expected_start_date = $program->expected_start_date;
        $this->expected_end_date = $program->expected_end_date;
        $this->status = $program->status;

        $pivot = SectorInstitutionProgram::where('program_id', $program_id)->get();

        $this->selected_sectors = $pivot->pluck('sector_id')->unique()->values()->toArray();
        $this->selected_institutions = $pivot->pluck('institution_id')->unique()->values()->toArray();
    }

    public function deleteConfirm(Program $program)
    {
        $this->delete_confirm = $program;
    }

    public function destroy()
    {
        SectorInstitutionProgram::where('program_id', $this->delete_confirm->id)->delete();
        $this->delete_confirm->delete();

        $this->dispatch('swal:info', title: 'Program Deleted Successfully');
        $this->loadOptions();
    }

    private function resetField()
    {
        $this->reset(
            'program_name',
            'expected_start_date',
            'expected_end_date',
            'status',
            'program_id',
            'update',
            'selected_sectors',
            'selected_institutions',
            'programSuggestions',
            'programExists'
        );
    }

    /**
     * 🔥 LOAD PROJECTS FOR ASSIGNMENT MODAL
     * Fetch projects from concept_notes table based on conditions:
     * - organization_name matches institution_id from sector_institution_program
     * - process_status == 6
     * - type == "Propose Note"
     */

    public $test = false;
    public function loadProjectsForAssignment($program_id)
    {
        //  dd('PROGRAM ID is: ', $program_id);
        // $this->current_program_id = $program_id;
        $this->resetAssignmentFields();

        // Get institution IDs for this program
        $institution_ids = SectorInstitutionProgram::where('program_id', $program_id)
            ->pluck('institution_id')
            ->unique()
            ->values()
            ->toArray();
            // dd('INSTITUTION IDS', $institution_ids);

        if (empty($institution_ids)) {
            $this->available_projects = [];
            $this->projects_by_institution = [];
            return;
        }

        // Fetch projects
        $this->available_projects = ConceptNote::whereIn('organization_name', $institution_ids)
            ->where('process_status', 6)
            ->where(function ($q) {
                $q->where('type', 'Propose Note')
                    ->orWhere('type', 'Proposal Note');
            })
            ->select(
                'id',
                'projectname',
                'shortname',
                'sector_id',
                'organization_name'
            )
            ->orderBy('projectname')
            ->get()
            ->toArray();

            // dd('PROJECTS', $this->available_projects);

        // Existing assignments
        $existing_assignment = ProgramProjectAssignment::where(
            'program_id',
            $program_id
        )->first();

        // dd('ASSIGNMENT', $existing_assignment?->project_ids);

        $this->assigned_project_ids = $existing_assignment
            ? $existing_assignment->project_ids
            : [];

        $this->selected_project_ids = $this->assigned_project_ids;

        $this->groupProjectsByInstitution();
        // dd('GROUPED', $this->projects_by_institution);
        $this->test = true;
          $this->current_program_id = $program_id;
    }


    /**
     * 🔥 GROUP PROJECTS BY INSTITUTION
     * Groups available projects by their organization_name (institution_id)
     */
    private function groupProjectsByInstitution()
    {
        $this->projects_by_institution = [];

        $institutions = Institution::whereIn(
            'id',
            collect($this->available_projects)
                ->pluck('organization_name')
                ->unique()
        )->pluck('name', 'id');

        foreach ($this->available_projects as $project) {
            $institution_id = $project['organization_name'];
            // dd($institution_id);

            if (!isset($this->projects_by_institution[$institution_id])) {
                $this->projects_by_institution[$institution_id] = [
                    'name' => $institutions[$institution_id] ?? 'Unknown Institution',
                    'projects' => [],
                ];
            }

            $this->projects_by_institution[$institution_id]['projects'][] = $project;
        //    dd( $this->projects_by_institution['projects'][] = $project);
        }

        // dd( $this->projects_by_institution);
    }



    /**
     * 🔥 SELECT A PROJECT FOR ASSIGNMENT
     */
    public function selectProject($project_id)
    {
        if (!in_array($project_id, $this->selected_project_ids)) {
            $this->selected_project_ids[] = $project_id;
        }
    }

    /**
     * 🔥 REMOVE A PROJECT FROM ASSIGNMENT
     */
    public function removeProject($project_id)
    {
        $this->selected_project_ids = array_filter(
            $this->selected_project_ids,
            fn($id) => $id != $project_id
        );
        $this->selected_project_ids = array_values($this->selected_project_ids);
    }

    /**
     * 🔥 SAVE PROJECT ASSIGNMENTS
     */
    public function saveProjectAssignments()
    {
        if (!$this->current_program_id) {
            $this->dispatch('swal:error', title: 'Error', message: 'Program ID not found');
            return;
        }

        if (empty($this->selected_project_ids)) {
            $this->dispatch('swal:warning', title: 'Warning', message: 'Please select at least one project');
            return;
        }

        // Create or update assignment
        ProgramProjectAssignment::updateOrCreate(
            ['program_id' => $this->current_program_id],
            [
                'project_ids' => $this->selected_project_ids,
                'created_by' => auth()->id(),
            ]
        );

        $this->dispatch(
            'swal:success',
            title: 'Project Assignments Saved Successfully'
        );

        $this->resetAssignmentFields();
        $this->dispatch('closeAssignmentModal');
    }

    /**
     * 🔥 RESET ASSIGNMENT FIELDS
     */
    private function resetAssignmentFields()
    {
        $this->reset(
            'current_program_id',
            'available_projects',
            'assigned_project_ids',
            'selected_project_ids',
            'projects_by_institution',
            'search_project'
        );
    }

    public function render()
    {
        $programs = Program::with([
            'sectorInstitutionPrograms.sector.ministry',
            'sectorInstitutionPrograms.institution'
        ])->latest();

        if ($this->search_keyword) {
            $programs->where('program_name', 'like', "%{$this->search_keyword}%");
        }

        return view('livewire.programs.program-component', [
            'programs' => $programs->paginate(10),
            'sectors' => $this->sectors,
            'institutions' => $this->institutions,
            // Assignment Modal Data
            'current_program_id' => $this->current_program_id,
            'available_projects' => $this->available_projects,
            'assigned_project_ids' => $this->assigned_project_ids,
            'selected_project_ids' => $this->selected_project_ids,
            'projects_by_institution' => $this->projects_by_institution,
            'search_project' => $this->search_project,
        ])->layout('layouts.app');
    }
}
