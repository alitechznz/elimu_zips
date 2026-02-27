<?php

namespace App\Livewire;
use App\Models\ProjectQuestion;
use App\Models\Screening;
use Livewire\Component;
use App\Models\ConceptNote;
use App\Models\Sector;
use App\Models\ConceptNoteExplanation;
use App\Models\ConceptNoteLocation;
use App\Models\ConceptNoteOutcome;
use App\Models\Ministry;
use App\Models\Institution;
use App\Models\Region;
use App\Models\District;
use App\Models\Shehia;
use App\Models\ConceptNoteFinanceArrangement;
use App\Models\ConceptNoteFinancing;


class ProjectProposalAppraisal extends Component
{
    public $answers = [];
    public $comments = [];
    public $conceptNote;
    public $scores = [];
    public $cn_id;

    public $selectedConceptNote;
    public $project_background;
    public $project_justification;
    public $proposed_outcomes;
    public $project_outline_approach;
    public $project_outline_outputs;
    public $project_outline_inputs;
    public $project_outline_sustainabilityRisk;
    public $total_project_cost;


    public $sector_name, $sector_policy, $medium_term_plan, $responsible_officer, $administrative_unit;
    public $project_outline, $financing_modality;
    public $project_outline_timeframeResponsibility;
    public $tentative_financing_arrangement;

    public $loading = false;
    public $yesCount = 0;
    public $totalScore = 0;

    public $totalQuestions = 0; // To keep track of the total number of questions
    public $totalPossibleScore = 0; // To keep track of the total possible score


    public function mount($id)
    {
        $this->conceptNote = ConceptNote::with([
            'sector',
            'user',
            'plans',
            'outcome',
            'projectLocations'
        ])->findOrFail($id);

        // $this->conceptNote = ConceptNote::with(['sector', 'user'])->findOrFail($id);
        $this->cn_id = $id;
         // Set related data
         $this->sector_name = $this->conceptNote->sector->name ?? null;
         $this->medium_term_plan = $this->conceptNote->plan->name ?? null;
         $this->responsible_officer = $this->conceptNote->user->name ?? null;
         $this->administrative_unit = auth()->user()->ministryUser?->ministry->name;

           // Explanations
        $explanations = ConceptNoteExplanation::where('conceptNote_id', $id)->first();
        $financing = ConceptNoteFinanceArrangement::where('concept_note_id', $id)->first();

        $this->project_background = $explanations->background ?? null;
        $this->project_justification = $explanations->justification ?? null;
        $this->proposed_outcomes = $explanations->outcomes ?? null;
        $this->project_outline_approach = $explanations->overall_approach ?? null;
        $this->project_outline_outputs = $explanations->outputs ?? null;
        $this->project_outline_inputs = $explanations->overall_inputs ?? null;
        $this->project_outline_timeframeResponsibility  = $explanations->timeframeResponsibility  ?? null;
        $this->project_outline_sustainabilityRisk = $explanations->overall_sustainabilityRisk ?? null;

        $this->financing_modality = $financing->financing_modality ?? null;
        $this->total_project_cost  = $financing->total_project_cost  ?? null;
        $this->tentative_financing_arrangement  = $financing->tentative_financing_arrangement ?? null;



        // Load existing screenings
        $screenings = Screening::where('conceptnote_id', $id)->get();
        $questions = ProjectQuestion::where('page', 'appraisal')->get(); //
        $this->totalQuestions = $questions->count(); // Set total number of questions
        $this->totalPossibleScore = $questions->sum('score_weight'); // Summing the score weights

        foreach ($screenings as $screening) {
            $this->answers[$screening->projectquestion_id] = $screening->answer;
            $this->comments[$screening->projectquestion_id] = $screening->comment;
            $this->scores[$screening->projectquestion_id] = $screening->score;

            if ($screening->answer === 'yes') {
                $this->yesCount++;
            }
            $this->totalScore += $screening->score;
        }
    }


    public function SaveProjectDetails()
    {

        $this->loading = true;

        try {
            $rules = [
                'answers.*' => 'required|string',
                'comments.*' => 'nullable|string',
            ];


            foreach ($this->scores as $questionId => $score) {
                $maxScore = ProjectQuestion::find($questionId)->score_weight; // Get max score from DB
                $rules["scores.$questionId"] = "required|numeric|min:0|max:$maxScore";
            }


                 $this->validate($rules);
                 //dd($this->answers, $this->comments, $this->scores);

            foreach ($this->answers as $questionId => $answer) {

                $comment = $this->comments[$questionId] ?? null;
                $score = $this->scores[$questionId] ?? 0;

                Screening::updateOrCreate(
                    [
                        'conceptnote_id' => $this->cn_id,
                        'projectquestion_id' => $questionId,
                        'created_by' => auth()->id(),
                    ],
                    [
                        'answer' => $answer,
                        'comment' => $comment,
                        'score' => $score,
                        'page' => 'appraisal',
                    ]
                );
            }

            $conceptNote = ConceptNote::find($this->cn_id);
            if ($conceptNote) {
                $conceptNote->process_status = 50;
                $conceptNote->return_status = 0;
                $conceptNote->save();
            }

            //dd('ali');
            session()->flash('success', 'Project appraisal submitted successfully!');
            $this->dispatch('swal', title:'Project appraisal submitted successfully!');

        } catch (\Exception $e) {

            $this->dispatch('swal', title: $e->getMessage());

        }

        $this->loading = false;
    }

    public function loadConceptNote($id)
    {
        $this->selectedConceptNote = ConceptNote::with([
            'sector',
            'user',
            'plans',
            'outcome',
            'projectLocations'
        ])->findOrFail($id);

        // Optional: refresh background info if modal uses these
        $this->project_background = optional($this->selectedConceptNote->explanation)->background;
        $this->project_justification = optional($this->selectedConceptNote->explanation)->justification;
        $this->proposed_outcomes = optional($this->selectedConceptNote->explanation)->outcomes;
        $this->project_outline_approach = optional($this->selectedConceptNote->explanation)->overall_approach;
        $this->project_outline_outputs = optional($this->selectedConceptNote->explanation)->outputs;
        $this->project_outline_inputs = optional($this->selectedConceptNote->explanation)->overall_inputs;
        $this->project_outline_sustainabilityRisk = optional($this->selectedConceptNote->explanation)->overall_sustainabilityRisk;
        $this->total_project_cost = optional($this->selectedConceptNote->financeArrangement)->total_project_cost;
    }

    public function render()
    {


        $questions = ProjectQuestion::where('page', 'appraisal')->get();
        // Fetch all questions from the database
        // return view('livewire.project-proposal-appraisal', [
        //     'questions' => $questions,])->layout('layouts.app');


        // return view('livewire.project-proposal-appraisal', [
        //         'conceptNote' => $this->conceptNote,
        //         'questions' => $questions,
        //     ])->layout('layouts.app');

        return view('livewire.project-proposal-appraisal', [
                'conceptNote' => $this->conceptNote,
                'questions' => $questions,
                'selectedConceptNote' => $this->conceptNote, // for the modal
                'project_background' => optional($this->conceptNote->explanation)->background,
                'project_justification' => optional($this->conceptNote->explanation)->justification,
                'proposed_outcomes' => optional($this->conceptNote->explanation)->outcomes,
                'project_outline_approach' => optional($this->conceptNote->explanation)->overall_approach,
                'project_outline_outputs' => optional($this->conceptNote->explanation)->outputs,
                'project_outline_inputs' => optional($this->conceptNote->explanation)->overall_inputs,
                'project_outline_sustainabilityRisk' => optional($this->conceptNote->explanation)->overall_sustainabilityRisk,
                'total_project_cost' => optional($this->conceptNote->financeArrangement)->total_project_cost,
        ])->layout('layouts.app');

    }
}
