<?php

namespace App\Livewire\Proposal;

use App\Models\ConceptNote;
use App\Models\ConceptNoteOutcome;
use App\Models\ConceptNoteProgramProject;
use App\Models\Institution;
use App\Models\Pillar;
use App\Models\Plan;
use App\Models\PriorityArea;
use App\Models\Sector;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class GeneralDetailComponent extends Component
{
    public $concept_note_id, $type, $is_step1 = true;

    public $project_title, $start_date, $end_date;
    public $main_sector = null;

    public $institution_id = null;
    public $organization_name = null;
    public $responsible_user = null;

    public $project_category = null;
    public $project_outcome = null;
    public $contribution_sector = null;

    public $selected_class = 'Project';

    // planning fields
    public $plan_id = null;
    public $strategic_area = null;
    public $priority_area = null;

    // lists
    public $sectors = [];
    public $middle_term_plans = [];
    public $institutions = [];
    public $responsible_users = [];

    public $strategic_areas = [];
    public $priority_areas = [];
    public $is_external = true;

    protected $listeners = [
        'selectedClass' => 'updateSelectedClass',
    ];

    public function updateSelectedClass($selected_class)
    {
        $this->selected_class = $selected_class ?: 'Project';
    }

    public function mount($concept_note_id, $type, $selected_class = 'Project', $is_external)
    {
        $this->concept_note_id = $concept_note_id;
        $this->type = $type;
        $this->selected_class = $selected_class ?: 'Project';

        $this->sectors = Sector::orderBy('name')->get();
        $this->middle_term_plans = Plan::where('plan_period_type', 'Middle term')->orderBy('name')->get();

        $user = auth()->user();

        // ministry id from logged user's institution
        $userMinistryId = null;
        if ($user->institution_id) {
            $userMinistryId = Institution::where('id', $user->institution_id)->value('ministry_id');
        } else {
            $userMinistryId = $user->ministryUser?->ministry_id ?? null;
        }

        $this->institutions = $userMinistryId
            ? Institution::where('ministry_id', $userMinistryId)->orderBy('name')->get()
            : collect();

        // default institution
        if ($user->institution_id) {
            $this->institution_id = $user->institution_id;
            $this->organization_name = Institution::where('id', $this->institution_id)->value('name');
            $this->responsible_users = User::where('institution_id', $this->institution_id)->orderBy('name')->get();
        }

        // load concept note
        if ($concept_note_id) {
            $concept = ConceptNote::where('createdby', Auth::id())
                ->where('id', $concept_note_id)
                ->first();
        } else {
            $concept = ConceptNote::where('createdby', Auth::id())
                ->where('process_status', 0)
                ->where('type', $this->type)
                ->latest()
                ->first();
        }

        if ($concept) {
            $this->concept_note_id = $concept->id;

            $this->project_title = $concept->projectname;
            $this->start_date = $concept->startdate ? Carbon::parse($concept->startdate)->format('Y-m-d') : null;
            $this->end_date   = $concept->enddate   ? Carbon::parse($concept->enddate)->format('Y-m-d') : null;

            $this->main_sector = $concept->sector_id;
            $this->contribution_sector = $concept->contribution_sector;
            $this->project_category = $concept->description;
            $this->selected_class = $concept->class ?? $this->selected_class;

            if ($concept->organization_name) {
                $this->institution_id = (int) $concept->organization_name;
                $this->organization_name = Institution::where('id', $this->institution_id)->value('name');
                $this->responsible_users = User::where('institution_id', $this->institution_id)->orderBy('name')->get();
            }

            $this->responsible_user = $concept->responsible_user;
            $this->project_outcome = $concept->outcome?->name;

            $project = $concept->projectPrograms()->latest()->first();
            $this->plan_id = $project?->plan_id;
            $this->strategic_area = $project?->strategic_area_id;
            $this->priority_area = $project?->priority_area_id;

            // preload dependent lists for edit
            if ($this->plan_id) {
                $this->strategic_areas = Pillar::where('plan_id', $this->plan_id)->orderBy('name')->get();
            }
            if ($this->strategic_area) {
                $this->priority_areas = PriorityArea::where('pillar_id', $this->strategic_area)->orderBy('name')->get();
            }
        }

        $this->start_date = $this->start_date ?: Carbon::today()->format('Y-m-d');
        $this->end_date   = $this->end_date   ?: Carbon::today()->format('Y-m-d');
        $this->is_external = $is_external;
    }

    // === CASCADING (PURE LIVEWIRE) ===

    public function updatedPlanId($value)
    {
        $this->plan_id = $value ?: null;

        $this->strategic_area = null;
        $this->priority_area = null;

        $this->strategic_areas = $this->plan_id
            ? Pillar::where('plan_id', $this->plan_id)->orderBy('name')->get()
            : collect();

        $this->priority_areas = collect();
    }

    public function updatedStrategicArea($value)
    {
        $this->strategic_area = $value ?: null;

        $this->priority_area = null;

        $this->priority_areas = $this->strategic_area
            ? PriorityArea::where('pillar_id', $this->strategic_area)->orderBy('name')->get()
            : collect();
    }

    public function updatedInstitutionId($value)
    {
        $this->institution_id = $value ?: null;
        $this->responsible_user = null;

        $this->organization_name = $this->institution_id
            ? Institution::where('id', $this->institution_id)->value('name')
            : null;

        $this->responsible_users = $this->institution_id
            ? User::where('institution_id', $this->institution_id)->orderBy('name')->get()
            : collect();
    }

    public function SaveGeneralDetail()
    {
        $rules = [
            'project_title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'main_sector' => 'required',
            'institution_id' => 'required',
            'responsible_user' => 'required',
            'project_outcome' => 'required|string|max:255',
        ];

        if ($this->selected_class === 'Project') {
            $rules['plan_id'] = 'required';
            $rules['strategic_area'] = 'required';
            $rules['priority_area'] = 'required';
        }

        $this->validate($rules);

        $concept = ConceptNote::updateOrCreate(
            ['id' => $this->concept_note_id],
            [
                'class' => $this->selected_class,
                'projectname' => $this->project_title,
                'startdate' => $this->start_date,
                'enddate' => $this->end_date,
                'sector_id' => $this->main_sector,
                'contribution_sector' => $this->contribution_sector,
                'organization_name' => $this->institution_id,
                'responsible_user' => $this->responsible_user,
                'process_status' => 0,
                'shortname' => '',
                'type' => $this->type,
                'is_external' => $this->is_external,
                'description' => $this->project_category,
                'createdby' => Auth::id(),
            ]
        );

        $this->concept_note_id = $concept->id;

        if ($this->selected_class === 'Project') {
            ConceptNoteProgramProject::updateOrCreate(
                ['concept_note_id' => $concept->id],
                [
                    'plan_id' => $this->plan_id,
                    'strategic_area_id' => $this->strategic_area,
                    'priority_area_id' => $this->priority_area,
                ]
            );
        }

        ConceptNoteOutcome::updateOrCreate(
            ['conceptnote_id' => $concept->id],
            ['name' => $this->project_outcome]
        );

        $this->dispatch('conceptNoteSaved', $concept->id);
        $this->dispatch('isFinished', 'step 1');
        $this->dispatch('swal:info', title: 'General Detail Saved');
    }

    public function render()
    {
        return view('livewire.proposal.general-detail-component', [
            'middle_term_plans' => $this->middle_term_plans,
            'middle_term_strategic_area' => $this->strategic_areas,
            'middle_term_priority_area' => $this->priority_areas,
        ]);
    }
}
