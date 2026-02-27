<?php

namespace App\Livewire;
use App\Models\ConceptNote;
use App\Models\DecisionFlow;
use App\Models\Plan;
use App\Models\District;
use App\Models\Region;
use App\Models\Shehia;
use App\Models\Sector;
use App\Models\MinistryUser;
use App\Models\ConceptNoteOutcome;
use App\Models\ConceptNoteLocation;
use App\Models\ConceptNoteExplanation;
use App\Models\ConceptNoteFinanceArrangement;
use Livewire\WithPagination;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class ProjectProposalComponent extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;
    public $title, $section, $number, $result, $section_number, $projectquestion_id = null;

    public $conceptNoteId;
    public $initiateComment;
    public $concept_name;

    public $conceptID;
    public $FeedbackStatus="";
    public $action;
    public $remark;

    public $organization_id;
    public $organization_name;
    public $project_title;
    public $start_date;
    public $end_date;
    public $main_sector;
    public $project_outcome;
    public $plan;
    public $contribution_sector;
    public $userId;

    public $is_step1=false;
    public $is_step2=false;
    public $is_step3=false;
    public $is_step4=false;
    public $is_step5=false;
    public $is_step6=false;
    public $is_step7=false;
    public $is_step8=false;
    public $is_step9=false;
    public $is_step10=false;
    public $is_step11=false;
    public $is_step12=false;

    public $responsible_user;
    public $name, $cn_project_id;
    public $concept_note_id;
    public $region_field, $district_field, $shehia_field, $selectedShehia, $selectedDistrict;
    public $selectedRegion;
    public $selectedLocationLevel;
    public $project;
    public $cn_project_location_list=[];
    public $project_category;

    public $background;
    public $justification;
    public $outcomes;

    public $overallApproach;
    public $outputs;
    public $inputs;
    public $timeframeResponsibility;
    public $sustainabilityRisk;
    public $conceptnote;

    public $financingModality;
    public $gfsCode;
    public $totalProjectCost;
    public $tentativeFinancingArrangement;
    public $terms;

    public $feedback;

    public $cn_action_v1, $cn_action_v2, $cn_action_v3, $cn_action_v4, $cn_action_v5, $cn_action_v6, $cn_action_v7;
    public $cn_remark_v1, $cn_remark_v2, $cn_remark_v3, $cn_remark_v4, $cn_remark_v5, $cn_remark_v6, $cn_remark_v7;



    public function mount()
    {
        $this->cn_project_id = $this->concept_note_id;
         if (auth()->check() && auth()->user()->hasAnyRole(['Admin','Super admin','Chairman ZPC','ZPC Planning Officer','NP Commissioner'])) {
            $this->autoApproveConceptsFromScreening();
        }
    }


    private function autoApproveConceptsFromScreening(): void
    {
        $passMark = (float) DB::table('screening_appraisal_question_scores')
                    ->where('page', 'appraisal')
                    ->where('status', 1)              // kama status=1 ni active
                    ->value('score_value');

        $passMark = $passMark ?: 60; // fallback kama hakuna record (optional)


        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'Approve';

        


        if($this->cn_action_v5 == 'accept') {
            
            $conceptNotes = ConceptNote::find($this->conceptID);
            if ($conceptNotes) {
                // $projectCode = self::generateProjectCode($conceptNotes);
                // $conceptNotes->project_code = $projectCode;
                $conceptNotes->process_status = 6;
                $conceptNotes->return_status = 0;
                $conceptNotes->save();
                // dd($projectCode);
            }
        } else {
            $conceptNotes = ConceptNote::find($this->conceptID);
            if ($conceptNotes) {
                $conceptNotes->return_status = 1;
                $conceptNotes->process_status = 6;
                $conceptNotes->save();
            }
        }

        

        $eligibleIds = DB::table('screenings')
                ->select('conceptnote_id')
                ->whereNotNull('conceptnote_id')
                ->groupBy('conceptnote_id')
                ->havingRaw('SUM(COALESCE(score,0)) >= ?', [$passMark])
                ->pluck('conceptnote_id');
        // 1) pata conceptnote_id zenye total score >= 60
       

        if ($eligibleIds->isEmpty()) return;

        // 2) chagua concept ambazo bado hazija-approve (avoid duplicates)
        $concepts = ConceptNote::whereIn('id', $eligibleIds)
            ->where('type', 'Proposal Note')
            ->where('process_status', '!=', 6)   // bado haijaingia implementation
            ->get();

        foreach ($concepts as $cn) {

            // prevent duplicate approve flow
            $alreadyApproved = DecisionFlow::where('page', 'Proposal')
                ->where('status', 'Approve')
                ->where('conceptnote_id', $cn->id)
                ->exists();

            if ($alreadyApproved) continue;

            // Create decision flow (auto)
            DecisionFlow::create([
                'conceptnote_id' => $cn->id,
                'status' => 'Approve',
                'comment' => 'Auto-approved: appraisal total score >= 60',
                'action' => 'accept',
                'user_id' => auth()->id(),
                'role_id' => auth()->id(), // kama role_id ni tofauti, badilisha
                'page' => 'Proposal',
            ]);

            // Update concept status
            $cn->process_status = 6;
            $cn->return_status  = 0;

            // if (empty($cn->project_code)) {
            //     $cn->project_code = self::generateProjectCode($cn);
            // }

            $cn->save();
        }
    }


    public function edit($concept_id){
        return view('livewire.concept-note-form-component')->layout('layouts.app');
    }

    public function view($concept_id){
        return view('livewire.concept-note-form-component')->layout('layouts.app');
    }

    public function deleteConfirm(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;
    }

    public function SaveGeneralDetail()
    {
        // If you need to convert it to a string
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30

        $project = new ConceptNote([
            'projectname' => $this->project_title,
            'startdate' => $this->start_date,
            'enddate' => $this->end_date,
            'sector_id' => $this->main_sector,
            'selected_plans' => $this->plan,
            'contribution_sector' => $this->contribution_sector,
            'organization_name' => $this->organization_id,
            'responsible_user' => $this->responsible_user,
            'process_status' => 0,
            'createdby' => auth()->id(),
            'shortname' => '',
            'description' => $this->project_category
        ]);
        $project->save();


        $project_outcome = new ConceptNoteOutcome([
            'name' => $this->project_outcome,
            'conceptnote_id' => $project->id
        ]);
        $project_outcome->save();
        $this->is_step1 = true;
        $this->concept_note_id = $project->id;
        session()->flash('message', 'Project details saved successfully.');
    }

    public function SaveProjectLocation()
    {

        $location_id =0;
        $location_name="";
        if($this->selectedLocationLevel =="Region"){
            $location_id = $this->region_field;
        } elseif($this->selectedLocationLevel =="District"){
            $location_id = $this->district_field;
        } elseif($this->selectedLocationLevel =="Shehia"){
            $location_id = $this->shehia_field;
        }
        // dd($this->concept_note_id);
        $location = new ConceptNoteLocation([
            'location_name' =>$location_name,
            'location_id' => $location_id,
            'location_level' =>$this->selectedLocationLevel,
            'concept_note_id' =>$this->concept_note_id
        ]);

        $location->save();
        $this->is_step2 = true;

        //fetch location list
        $this->cn_project_location_list =ConceptNoteLocation::where('concept_note_id', $this->concept_note_id)->get();
        session()->flash('message', 'Location saved successfully.');
    }

    public function SaveProjectDetails()
    {
        $projectDetail = new ConceptNoteExplanation([
            'background' => $this->background,
            'justification' => $this->justification,
            'outcomes' => $this->outcomes,
            'conceptNote_id' =>$this->concept_note_id
        ]);

        $projectDetail->save();
        $this->is_step3 = true;
        session()->flash('message', 'Project details saved successfully.');
    }

    public function SaveProjectOutline()
    {
        $projectOutline = ConceptNoteExplanation::find($this->concept_note_id);

        if ($projectOutline) {
            $projectOutline->update([
                'overall_approach' => $this->overallApproach,
                'outputs' => $this->outputs,
                'inputs' => $this->inputs,
                'timeframeResponsibility' => $this->timeframeResponsibility,
                'sustainabilityRisk' => $this->sustainabilityRisk
            ]);
            $this->is_step4 = true;
            session()->flash('message', 'Project outline updated successfully!');
        } else {
            session()->flash('error', 'Project outline not found.');
        }
        $this->is_step4 = true;
    }

    public function SaveProjectFinance()
    {
        $projectDetail = new ConceptNoteFinanceArrangement([
            'financing_modality' => $this->financingModality,
            'gfs_code' => $this->gfsCode,
            'total_project_cost' => $this->totalProjectCost,
            'tentative_financing_arrangement' => $this->tentativeFinancingArrangement,
            'conceptNote_id' => $this->concept_note_id
        ]);
        $this->is_step5 = true;
        session()->flash('message', 'Project finance details saved successfully.');
    }

    public function ConceptFinish()
    {
        $conceptNote = ConceptNote::find($this->concept_note_Id);
        if ($conceptNote) {
            $conceptNote->process_status = 10;
            $conceptNote->save();

            session()->flash('message', 'Concept note process status updated successfully!');
            dd($this->concept_note_Id);
        } else {
            session()->flash('error', 'Concept note not found.');
        }
    }



    public function feedbackConfirm(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;

        if(auth()->user()->hasAnyRole(['MDA Planning Officer', 'DPPR', 'PS'])){
            $this->feedback = DecisionFlow::where('page', 'Proposal')->whereIn('status', ['Verified', 'Submitted', 'Initiated'])->where('conceptnote_id', $this->delete_confirm->id)->get();
        } elseif(auth()->user()->hasAnyRole(['ES', 'NP Commissioner', 'ZPC Planning Officer'])){
            $this->feedback = DecisionFlow::where('page', 'Proposal')->whereIn('status', ['Approve', 'ZPC Received', 'ZPC Process'])->where('conceptnote_id', $this->delete_confirm->id)->get();
        } else {
            $this->feedback = DecisionFlow::where('page', 'Proposal')->where('conceptnote_id', $this->delete_confirm->id)->get();
        }

        // if(auth()->user()->hasAnyRole(['MDA Planning Officer', 'DPPR', 'PS'])){
        //     $this->feedback = DecisionFlow::with('feedbackUser')->where('page', 'Proposal')->whereIn('status', ['Verified', 'Submitted', 'Initiated'])->where('conceptnote_id', $this->delete_confirm->id)->get();
        // } elseif(auth()->user()->hasAnyRole(['ES', 'NP Commissioner', 'ZPC Planning Officer'])){
        //     $this->feedback = DecisionFlow::with('feedbackUser')->where('page', 'Proposal')->whereIn('status', ['Approve', 'ZPC Received', 'ZPC Process'])->where('conceptnote_id', $this->delete_confirm->id)->get();
        // }

        // $this->feedback = DecisionFlow::where('page', 'Concept')->where('conceptnote_id', $this->delete_confirm->id)->get();
        $ConceptNote = ConceptNote::where('id', $this->delete_confirm->id)->first();

    }

    public function verifyConcept()
    {
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'Verified';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v1,
            'action' => $this->cn_action_v1,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Proposal',
        ]);
        $project_flow->save();

         // Update the process_status in the concept_note table
         if($this->cn_action_v1 == 'accept') {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 2;
                $conceptNote->return_status = 0;
                $conceptNote->save();
            }
         } else {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 2;
                $conceptNote->return_status = 1;
                $conceptNote->save();
            }
         }

        $this->dispatch('swal:info', title: 'Successfully Sent');
           //close modal
        $this->dispatch('closeModal');
    }

    public function submitConcept()
    {
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'Submitted';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v2,
            'action' => $this->cn_action_v2,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Proposal',
        ]);
        $project_flow->save();

         // Update the process_status in the concept_note table
         if($this->cn_action_v2 == 'accept') {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 3;
                $conceptNote->return_status = 0;
                $conceptNote->save();
            }
         } else {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 3;
                $conceptNote->return_status = 1;
                $conceptNote->save();
            }
         }
        $this->dispatch('swal:info', title: 'Successfully Sent');
           //close modal
        $this->dispatch('closeModal');
    }

    public function ReceiveConcept()
    {
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'ZPC Received';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v3,
            'action' => $this->cn_action_v3,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Proposal',
        ]);
        $project_flow->save();

         // Update the process_status in the concept_note table
         if($this->cn_action_v3 == 'accept') {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 4;
                $conceptNote->return_status = 0;
                $conceptNote->save();
            }
         } else {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 4;
                $conceptNote->return_status = 1;
                $conceptNote->save();
            }
         }
        $this->dispatch('swal:info', title: 'Successfully Sent');
           //close modal
        $this->dispatch('closeModal');
    }

    public function openConcept()
    {
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'ZPC Process';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v4,
            'action' => $this->cn_action_v4,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Proposal',
        ]);
        $project_flow->save();

         // Update the process_status in the concept_note table
         if($this->cn_action_v4 == 'accept') {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 5;
                $conceptNote->return_status = 0;
                $conceptNote->save();
            }
         } else {
            $conceptNote = ConceptNote::find($this->conceptID);
            if ($conceptNote) {
                $conceptNote->process_status = 5;
                $conceptNote->return_status = 1;
                $conceptNote->save();
            }
         }
        $this->dispatch('swal:info', title: 'Successfully Sent');
           //close modal
        $this->dispatch('closeModal');
    }


    public function ApproveConcept()
    {
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'Approve';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v5,
            'action' => $this->cn_action_v5,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Proposal',
        ]);
        $project_flow->save();


        if($this->cn_action_v5 == 'accept') {
            
            $conceptNotes = ConceptNote::find($this->conceptID);
            if ($conceptNotes) {
                // $projectCode = self::generateProjectCode($conceptNotes);
                // $conceptNotes->project_code = $projectCode;
                $conceptNotes->process_status = 6;
                $conceptNotes->return_status = 0;
                $conceptNotes->save();
                // dd($projectCode);
            }
        } else {
            $conceptNotes = ConceptNote::find($this->conceptID);
            if ($conceptNotes) {
                $conceptNotes->return_status = 1;
                $conceptNotes->process_status = 6;
                $conceptNotes->save();
            }
        }

         // Update the process_status in the concept_note table
        //  $conceptNote = ConceptNote::find($this->conceptID);
        //  if ($conceptNote) {
        //      $conceptNote->process_status = 6;
        //      $conceptNote->save();
        //  }



        $this->dispatch('swal:info', title: 'Successfully Sent');
           //close modal
        $this->dispatch('closeModal');
    }



    public function Initiate(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;
        $this->concept_name = $concept_id->projectname;
        $this->conceptID = $concept_id->id;
    }

    public function initiateConcept()
    {
        $now = Carbon::now();
        $nowString = $now->toDateTimeString(); // 2023-10-06 12:15:30
        $this->FeedbackStatus = 'Initiated';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->initiateComment,
            'action' => $this->FeedbackStatus,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Proposal',
        ]);
        $project_flow->save();

        // Update the process_status in the concept_note table
        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            if($conceptNote->return_status == 1){
                $conceptNote->process_status = 1;
                $conceptNote->return_status = 0;
                $conceptNote->save();
            } else {
                $conceptNote->process_status = 1;
                $conceptNote->save();
            }
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
           //close modal
           $this->dispatch('closeModal');
    }

    public function render()
    {
        $now = Carbon::now(); // This returns a Carbon instance for the current date and time
        if (auth()->check()) {
            $userId = auth()->id();
            $user_org = auth()->user()->ministryUser?->ministry?->name;
            $user_org_short = auth()->user()->ministryUser?->ministry?->short_name;
            $user_org_id = auth()->user()->ministryUser?->ministry?->id;
            $this->organization_id = $user_org_id;
            $this->organization_name = $user_org.' ('.$user_org_short.')';
        }


        if (auth()->check()) {
            if (auth()->user()->hasAnyRole(['Admin', 'Super admin', 'Chairman ZPC'])) {
                // Fetch all items from each mod
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [0, 1, 2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->orderBy('id', 'desc')->get();

            } elseif(auth()->user()->hasRole('MDA Planning Officer')){

                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [0, 1, 2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->orderBy('id', 'desc')->get();
            } elseif(auth()->user()->hasRole('DPPR')){
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [1, 2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->orderBy('id', 'desc')->get();

            } elseif(auth()->user()->hasRole('PS')){
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [2, 3, 4, 5, 10, 50])->where('type','Proposal Note')->orderBy('id', 'desc')->get();

            } elseif(auth()->user()->hasRole('ES')){
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [3, 4, 5, 10, 50])->where('type','Proposal Note')->orderBy('updated_at', 'desc')->get();

            } elseif(auth()->user()->hasRole('NP Commissioner')){
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [4, 5, 10, 50])->where('type','Proposal Note')->orderBy('updated_at', 'desc')->get();

            } elseif(auth()->user()->hasRole('ZPC Planning Officer')){
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [5, 10, 50])->where('type','Proposal Note')->orderBy('updated_at', 'desc')->get();

            } elseif(auth()->user()->hasRole('M&E Commissioner')){
                $conceptNotes = ConceptNote::with('decisionFlows')->whereIn('process_status', [5, 10, 50])->where('type','Proposal Note')->orderBy('updated_at', 'desc')->get();

            } else {
                $conceptNotes = ConceptNote::where('process_status', 0)->where('type','Proposal Note')->orderBy('updated_at', 'desc')->get();

            }
        }


         $plans = Plan::all();
         $plans_middle = Plan::where('plan_period_type', 'Middle term')->get();
         $districts = District::where('region_id', $this->region_field)->get();
         $regions = Region::all();
         $shehias = Shehia::where('district_id', $this->district_field)->get();
         $sectors = Sector::all();

         //fetch the other user of the current user
         $selected_ministry_user = MinistryUser::where('ministry_id', $this->organization_id)->get();

         //check if the data steps completed
         $data_steps_1 = ConceptNoteOutcome::where('conceptnote_id', $this->concept_note_id)->count();
         if($data_steps_1 > 0){
             $this->is_step1 = true;
         } else {
             $this->is_step1 = false;
         }

         $data_steps_2 = ConceptNoteLocation::where('concept_note_id', $this->concept_note_id)->count();
         if($data_steps_2 > 0){
             $this->is_step2 = true;
         } else {
             $this->is_step2 = false;
         }

        if ($this->search_keyword) {
            $conceptNotes->where('id', $this->search_keyword)
                ->orWhere('projectname', 'like', '%' . $this->search_keyword . '%');
        }
       // $conceptNotes = $conceptNotes->paginate();

        return view('livewire.project-proposal-component', [
            'conceptNotes' => $conceptNotes,
            'plans' => $plans,
            'districts' => $districts,
            'regions' => $regions,
            'shehias' => $shehias,
            'sectors' => $sectors,
            'plans_middle' => $plans_middle,
            'selected_ministry_user'=>$selected_ministry_user,
        ])->layout('layouts.app');
    }
}
