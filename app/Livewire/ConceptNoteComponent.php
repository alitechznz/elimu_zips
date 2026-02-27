<?php

namespace App\Livewire;

use App\Models\ConceptNote;
use App\Models\DecisionFlow;
use App\Models\User;
use App\Models\Institution;
use App\Models\Ministry;
use App\Models\Sector;
use App\Notifications\ConceptNoteNotification;
use Livewire\WithPagination;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\DB;


class ConceptNoteComponent extends Component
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
    public $FeedbackStatus = "";
    public $action;
    public $remark;
    public $feedback;

    public $cn_action_v1, $cn_action_v2, $cn_action_v3, $cn_action_v4, $cn_action_v5, $cn_action_v6, $cn_action_v7;
    public $cn_remark_v1, $cn_remark_v2, $cn_remark_v3, $cn_remark_v4, $cn_remark_v5, $cn_remark_v6, $cn_remark_v7;
    public $ministries = [];
    public $institutions = [], $sectors = [];
    public function mount()
    {
        //
        if (auth()->check() && auth()->user()->hasAnyRole(['Admin','Super admin','Chairman ZPC','ZPC Planning Officer','NP Commissioner'])) {
            $this->autoApproveConceptsFromScreening();
        }

        $this->ministries = Ministry::all();
        $this->sectors = Sector::all();
    }

    public $ministry, $institution, $sector;
    public function updatedMinistry($value)
    {
        $this->institutions = Institution::where('ministry_id', $value)->get();
    }

    private function autoApproveConceptsFromScreening(): void
    {
        $passMark = (float) DB::table('screening_appraisal_question_scores')
                    ->where('page', 'screening')
                    ->where('status', 1)              // kama status=1 ni active
                    ->value('score_value');

        $passMark = $passMark ?: 60; // fallback kama hakuna record (optional)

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
            ->where('type', 'National Concept Note')
            ->where('process_status', '!=', 6)   // bado haijaingia implementation
            ->get();

        foreach ($concepts as $cn) {

            // prevent duplicate approve flow
            $alreadyApproved = DecisionFlow::where('page', 'Concept')
                ->where('status', 'Approve')
                ->where('conceptnote_id', $cn->id)
                ->exists();

            if ($alreadyApproved) continue;

            // Create decision flow (auto)
            DecisionFlow::create([
                'conceptnote_id' => $cn->id,
                'status' => 'Approve',
                'comment' => 'Auto-approved: Screening total score >= 60',
                'action' => 'accept',
                'user_id' => auth()->id(),
                'role_id' => auth()->id(), // kama role_id ni tofauti, badilisha
                'page' => 'Concept',
            ]);

            // Update concept status
            $cn->process_status = 6;
            $cn->return_status  = 0;

            if (empty($cn->project_code)) {
                $cn->project_code = self::generateProjectCode($cn);
            }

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

    public function feedbackConfirm(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;

        if(auth()->user()->hasAnyRole(['MDA Planning Officer', 'DPPR', 'PS'])){
            $this->feedback = DecisionFlow::where('page', 'Concept')
                ->whereIn('status', ['Verified', 'Submitted', 'Initiated'])
                ->where('conceptnote_id', $this->delete_confirm->id)
                ->get();
        } elseif(auth()->user()->hasAnyRole(['ES', 'NP Commissioner', 'ZPC Planning Officer'])){
            $this->feedback = DecisionFlow::where('page', 'Concept')
                ->whereIn('status', ['Approve', 'ZPC Received', 'ZPC Process'])
                ->where('conceptnote_id', $this->delete_confirm->id)
                ->get();
        } else {
            $this->feedback = DecisionFlow::where('page', 'Concept')
                ->where('conceptnote_id', $this->delete_confirm->id)
                ->get();
        }
    }

    public function verifyConcept()
    {
        $this->FeedbackStatus = 'Verified';

        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v1,
            'action' => $this->cn_action_v1,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Concept',
        ]);

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->process_status = 2;
            $conceptNote->return_status = ($this->cn_action_v1 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        // ✅ Notify PS of SAME Institution
        $_user = auth()->user();
        $institutionId = $_user->institution_id ?? $conceptNote?->organization_name;

        if ($institutionId) {
            $users = User::role('PS')->where('institution_id', $institutionId)->get();

            $title = "Concept Note has been verified";
            $message = $_user->getRoleNames()->first() . " has verified a new Concept Note, please check it";
            $url = "/concept-note-list";

            foreach ($users as $user) {
                $user->notify(new ConceptNoteNotification($message, $title, $url, $_user->full_name));
            }
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function submitConcept()
    {
        $this->FeedbackStatus = 'Submitted';

        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v2,
            'action' => $this->cn_action_v2,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Concept',
        ]);

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->process_status = 3;
            $conceptNote->return_status = ($this->cn_action_v2 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        // (Hii mara nyingi ni ES wa ngazi ya juu; kama unataka iwe kwa institution pia, niambie)
        $_user = auth()->user();
        $organization_id = $_user->type_id;

        $users = User::role('ES')->where('type_id', $organization_id)->get();
        $title = "Concept Note has been submitted";
        $message = $_user->getRoleNames()->first() . " has submitted a new Concept Note, please check it";
        $url = "/concept-note-list";

        foreach ($users as $user) {
            $user->notify(new ConceptNoteNotification($message, $title, $url, $_user->full_name));
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function ReceiveConcept()
    {
        $this->FeedbackStatus = 'ZPC Received';

        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v3,
            'action' => $this->cn_action_v3,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Concept',
        ]);

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->process_status = 4;
            $conceptNote->return_status = ($this->cn_action_v3 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        $_user = auth()->user();
        $organization_id = $_user->type_id;

        $users = User::role('NP Commissioner')->where('type_id', $organization_id)->get();
        $title = "Concept Note has been received";
        $message = $_user->getRoleNames()->first() . " has received a new Concept Note, please check it";
        $url = "/concept-note-list";

        foreach ($users as $user) {
            $user->notify(new ConceptNoteNotification($message, $title, $url, $_user->full_name));
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function openConcept()
    {
        $this->FeedbackStatus = 'ZPC Process';

        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v4,
            'action' => $this->cn_action_v4,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Concept',
        ]);

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->process_status = 5;
            $conceptNote->return_status = ($this->cn_action_v4 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        $_user = auth()->user();
        $organization_id = $_user->type_id;

        $users = User::role('ZPC Planning Officer')->where('type_id', $organization_id)->get();
        $title = "Concept Note has been received";
        $message = $_user->name . " has received a new Concept Note, please check it";
        $url = "/concept-note-list";

        foreach ($users as $user) {
            $user->notify(new ConceptNoteNotification($message, $title, $url, $_user->full_name));
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function ApproveConcept()
    {
        $this->FeedbackStatus = 'Approve';

        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v5,
            'action' => $this->cn_action_v5,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Concept',
        ]);

        $conceptNotes = ConceptNote::find($this->conceptID);
        if ($conceptNotes) {
            $conceptNotes->process_status = 6;
            $conceptNotes->return_status = ($this->cn_action_v5 === 'accept') ? 0 : 1;

            if ($this->cn_action_v5 === 'accept') {
                $conceptNotes->project_code = self::generateProjectCode($conceptNotes);
            }

            $conceptNotes->save();
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    /**
     * ✅ Project Code:
     * - Use Institution vote_number if available
     * - Else use Ministry vote_number (from institutions.ministry_id)
     * - Else fallback M04
     */
    public static function generateProjectCode(ConceptNote $conceptNote)
    {
        $financing = $conceptNote->finacialAggrement;

        // Institution ID (ConceptNote organization_name should store institution_id in your new design)
        $institutionId = $conceptNote->organization_name ?? auth()->user()->institution_id;

        $institutionVote = null;
        $ministryVote = null;

        if ($institutionId) {
            $institution = Institution::find($institutionId);
            $institutionVote = $institution?->vote_number;

            if (!$institutionVote && $institution?->ministry_id) {
                $ministryVote = Ministry::find($institution->ministry_id)?->vote_number;
            }
        }

        $voteNumber = $institutionVote ?: $ministryVote ?: 'M04';

        // Project type code
        $projectTypeCode = $conceptNote->description === 'A:Strategic' ? 'A' : 'B';

        // Financial modality code
        if ($financing) {
            switch ($financing->financing_modality) {
                case "SMZ Central":   $financialModalityCode = 'G.1'; break;
                case "SMZ LGAs":      $financialModalityCode = 'G.2'; break;
                case "SMZ & Donor":   $financialModalityCode = 'G.D'; break;
                case "Donor Grant":   $financialModalityCode = 'D.1'; break;
                case "Donor Loan":    $financialModalityCode = 'D.2'; break;
                case "Investment":    $financialModalityCode = 'P';   break;
                case "PPP":           $financialModalityCode = 'I';   break;
                case "NGO":           $financialModalityCode = 'N';   break;
                default:              $financialModalityCode = 'X';
            }
        } else {
            $financialModalityCode = 'X';
        }

        // Time period
        $startYear = Carbon::parse($conceptNote->start_date)->format('Y');
        $endYear   = Carbon::parse($conceptNote->end_date)->format('Y');
        $timePeriod = ($startYear === $endYear) ? $startYear : "{$startYear}-{$endYear}";

        // Count projects per institution
        $org_id = $conceptNote->organization_name;
        $projectCount = ConceptNote::where('organization_name', $org_id)
            ->where('process_status', 6)
            ->count() + 1;

        if ($projectCount < 10) {
            $serial = "000{$projectCount}";
        } elseif ($projectCount < 100) {
            $serial = "00{$projectCount}";
        } elseif ($projectCount < 1000) {
            $serial = "0{$projectCount}";
        } else {
            $serial = (string) $projectCount;
        }

        return "{$voteNumber}/{$projectTypeCode}{$financialModalityCode}/{$timePeriod}/{$serial}";
    }

    public function Initiate(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;
        $this->concept_name = $concept_id->projectname;
        $this->conceptID = $concept_id->id;
    }

    public function initiateConcept()
    {
        $this->FeedbackStatus = 'Initiated';

        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->initiateComment,
            'action' => $this->FeedbackStatus,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Concept',
        ]);

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->process_status = 1;
            if ($conceptNote->return_status == 1) {
                $conceptNote->return_status = 0;
            }
            $conceptNote->save();
        }

        // ✅ Notify DPPR of SAME Institution (instead of MinistryHelper/organization_id)
        $_user = auth()->user();
        $institutionId = $_user->institution_id ?? $conceptNote?->organization_name;

        if ($institutionId) {
            $users = User::role('DPPR')->where('institution_id', $institutionId)->get();

            $title = "Concept Note has been initiated";
            $message = $_user->getRoleNames()->first() . " has initiated a new Concept Note, please check it";
            $url = "/concept-note-list";

            foreach ($users as $user) {
                $user->notify(new ConceptNoteNotification($message, $title, $url, $_user->full_name));
            }
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function destroy()
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:info', title: 'Ministry User Deleted');
    }

    public function render()
    {
        $user = auth()->user();
        $ConceptNote = ConceptNote::with('decisionFlows')
            ->where('type', 'National Concept Note')
            ->orderBy('id', 'desc');

        /* ROLE BASED STATUS */
        if ($user->hasAnyRole(['Admin', 'Super admin', 'Chairman ZPC'])) {
            $ConceptNote->whereIn('process_status', [0,1,2,3,4,5,10,50]);
        } elseif ($user->hasRole('MDA Planning Officer')) {
            $ConceptNote->whereIn('process_status', [0,1,2,3,4,5,10,50]);
        } elseif ($user->hasRole('DPPR')) {
            $ConceptNote->whereIn('process_status', [1,2,3,4,5,10,50]);
        } elseif ($user->hasRole('PS')) {
            $ConceptNote->whereIn('process_status', [2,3,4,5,10,50]);
        } elseif ($user->hasRole('ES')) {
            $ConceptNote->whereIn('process_status', [3,4,5,10,50]);
        } elseif ($user->hasRole('NP Commissioner')) {
            $ConceptNote->whereIn('process_status', [4,5,10,50]);
        } elseif ($user->hasAnyRole(['ZPC Planning Officer', 'ZPC Head of Sectors'])) {
            $ConceptNote->whereIn('process_status', [5,10,50]);
        } else {
            abort(403);
        }

        /* DATA OWNERSHIP */
        // if (!$user->hasAnyRole(['Admin', 'Super admin', 'Chairman ZPC'])) {
        //     $ConceptNote->where(function ($q) use ($user) {
        //         $q->where('ministry_id', $user->ministry_id)
        //         ->orWhere('institution_id', $user->institution_id)
        //         ->orWhere('sector_id', $user->sector_id);
        //     });
        // }
        /* DATA OWNERSHIP */
        if (!$user->hasAnyRole(['Admin', 'Super admin', 'Chairman ZPC'])) {
            $ConceptNote->where(function ($q) use ($user) {

                // Filter by user's ministry via Institution relation
                if (!empty($user->ministry_id)) {
                    $q->orWhereHas('organization_inst', function ($qq) use ($user) {
                        $qq->where('ministry_id', $user->ministry_id);
                    });
                }

                // Filter by user's institution (organization_name holds institution_id)
                if (!empty($user->institution_id)) {
                    $q->orWhere('organization_name', $user->institution_id);
                }

                // Filter by sector_id (exists in concept_notes)
                if (!empty($user->sector_id)) {
                    $q->orWhere('sector_id', $user->sector_id);
                }
            });
        }

        /* FILTERS */
        if ($this->ministry) {
            $ConceptNote->whereHas('organization_inst', function ($q) {
                $q->where('organization_name', $this->ministry);
            });
        }

        if ($this->institution) {
            $ConceptNote->where('organization_name', $this->institution);
        }

        if ($this->sector) {
            $ConceptNote->where('sector_id', $this->sector);
        }

        /* SEARCH */
        if ($this->search_keyword) {
            $ConceptNote->where(function ($q) {
                $q->where('id', $this->search_keyword)
                ->orWhere('projectname', 'like', '%' . $this->search_keyword . '%');
            });
        }

        $ConceptNote = $ConceptNote->paginate();

        return view('livewire.concept-note-component', [
            'conceptnote' => $ConceptNote
        ])->layout('layouts.app');
    }
}
