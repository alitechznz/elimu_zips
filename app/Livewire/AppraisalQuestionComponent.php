<?php

namespace App\Livewire;

use App\Models\ProjectQuestion;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Models\ScreeningAppraisalQuestionScore;

class AppraisalQuestionComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $score_search_keyword = null;
    public $update = false;
    public $delete_confirm = null;
    public $page = 'appraisal';
    public $score_weight = 0;
    public $sub_section = null;

    public $title, $section, $number, $result, $status, $section_number, $score_value, $score_id = null, $projectquestion_id = null;

    public function create()
    {
        $this->resetField();
    }




    public function storeScore()
    {
        $this->validate([
            'score_value' => 'required|numeric',
            'status'      => 'required|in:1,2', // 1 = Active, 2 = Suspended
            'page'        => 'required|string',
        ]);

        DB::transaction(function () {

            /**
             * 🔥 Business Rule:
             * - Only for page = appraisal
             * - If new score is ACTIVE → suspend other ACTIVE scores of the SAME page
             */
            if (
                $this->page === 'appraisal' &&
                (int) $this->status === ScreeningAppraisalQuestionScore::ACTIVE
            ) {
                ScreeningAppraisalQuestionScore::where('page', 'appraisal')
                    ->where('status', ScreeningAppraisalQuestionScore::ACTIVE)
                    ->when($this->score_id, function ($q) {
                        // Avoid suspending the same record during update
                        $q->where('id', '!=', $this->score_id);
                    })
                    ->update(['status' => ScreeningAppraisalQuestionScore::SUSPENDED]);
            }

            // Create or Update score
            ScreeningAppraisalQuestionScore::updateOrCreate(
                ['id' => $this->score_id],
                [
                    'score_value' => $this->score_value,
                    'status'      => $this->status,
                    'page'        => $this->page,
                    'created_by'  => auth()->id(),
                ]
            );
        });

        $this->dispatch(
            'swal:success',
            title: $this->score_id
                ? 'Score value updated successfully.'
                : 'Score value created successfully.'
        );

        $this->resetField();

        // Close modal
        $this->dispatch('closeModal');
    }



    public function editScore($score_id)
    {
        $this->resetErrorBag();
        $this->update  = true;
        $this->score_id = $score_id;

        $score = ScreeningAppraisalQuestionScore::findOrFail($score_id);
        $this->score_value = $score->score_value;
        $this->status = $score->status;
        $this->page = $score->page;
    }

    public function store()
    {
        $this->validate([
            'title' => 'required',
            'page' => 'required',
            'section' => 'required',
            'result' => 'nullable',
            'number' => 'required|numeric|min:1',
            'section_number' => 'required|numeric|min:1',
            'score_weight' => 'nullable|numeric|min:0',
        ]);
        ProjectQuestion::updateOrCreate(['id' => $this->projectquestion_id], [
            'title' => $this->title,
            'page' => $this->page,
            'section' => $this->section,
            'number' => $this->number,
            'result' => $this->result,
            'section_number' => $this->section_number,
            'score_weight' => $this->score_weight,
            'sub_section' => $this->sub_section,
        ]);

        $this->dispatch('swal:info', title: $this->projectquestion_id ? 'ProjectQuestion Updated.' : 'ProjectQuestion Created');

        $this->resetField();

        //close modal
        $this->dispatch('closeModal');
    }

    public function edit($projectquestion_id)
    {
        $this->resetErrorBag();
        $this->update  = true;
        $this->projectquestion_id = $projectquestion_id;

        $projectquestion = ProjectQuestion::findOrFail($projectquestion_id);
        $this->title = $projectquestion->title;
        $this->page = $projectquestion->page;
        $this->section = $projectquestion->section;
        $this->number = $projectquestion->number;
        // $this->result = $projectquestion->result;
        $this->section_number = $projectquestion->section_number;
        $this->sub_section = $projectquestion->sub_section;
        $this->score_weight = $projectquestion->score_weight;
    }

      public function deleteScoreConfirm(ScreeningAppraisalQuestionScore $score)
    {
        $this->delete_confirm = $score;
    }

    public function destroyScore()
    
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:success', title: 'Score value Deleted');
    }


    public function deleteConfirm(ProjectQuestion $projectquestion)
    {
        $this->delete_confirm = $projectquestion;
    }

    public function destroy()
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:info', title: 'Project Question Deleted');
    }

    private function resetField()
    {
        $this->reset('title', 'page', 'score_value', 'status', 'sub_section', 'score_weight', 'section', 'number', 'result', 'section_number', 'projectquestion_id', 'update');
    }

    public function render()
    {
        $appraisalquestions = ProjectQuestion::query()
            ->where('page', 'appraisal')
            ->latest();

        if ($this->search_keyword) {
            $appraisalquestions->where(function ($query) {
                $query->where('id', 'like', '%' . $this->search_keyword . '%')
                    ->orWhere('title', 'like', '%' . $this->search_keyword . '%')
                    ->orWhere('section', 'like', '%' . $this->search_keyword . '%');
            });
        }

        $appraisalquestions = $appraisalquestions->paginate();

        $scores = ScreeningAppraisalQuestionScore::query()
            ->where('page', 'appraisal')
            ->latest();

        if ($this->score_search_keyword) {
            $scores->where(function ($query) {
                $query->where('id', 'like', '%' . $this->score_search_keyword . '%')
                    ->orWhere('page', 'like', '%' . $this->score_search_keyword . '%')
                    ->orWhere('score_value', 'like', '%' . $this->score_search_keyword . '%');
            });
        }

        $scores = $scores->paginate();

        return view('livewire.appraisal-question-component', [
            'appraisalquestions' => $appraisalquestions,
            'scores' => $scores
        ])->layout('layouts.app');
    }
}
