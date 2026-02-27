<?php

namespace App\Livewire;

use App\Models\RequestImplementation;
use Livewire\Component;
use App\Models\ConceptNote;
use App\Models\DecisionFlow;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\RequestApprovedMail;
use App\Models\ImplementationPlanApproval;


class ViewImplementationRequestComponent extends Component
{
    use WithFileUploads, WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search_keyword = null;
    public $update = false;
    public $delete_confirm = null;

    public $project_title, $file_type, $attachement, $requested_status, $requested_id = null;
    public $concept_note, $concept_note_id;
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

    public $organization_id, $organization_name;
    public $eoffice_reference_no;
public $eoffice_letter; // file


    public function mount()
    {
        // Keep empty at mount; we will load in render() based on roles + finance modalities
        $this->concept_note = collect();
    }

    public function edit($concept_id)
    {
        return view('livewire.concept-note-form-component')->layout('layouts.app');
    }

    public function view($concept_id)
    {
        return view('livewire.concept-note-form-component')->layout('layouts.app');
    }

    public function feedbackConfirm(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;

        if (auth()->user()->hasAnyRole(['MDA Planning Officer', 'DPPR', 'PS'])) {
            $this->feedback = DecisionFlow::where('page', 'Request')
                ->whereIn('status', ['Verified', 'Submitted', 'Initiated'])
                ->where('conceptnote_id', $this->delete_confirm->id)
                ->get();
        } elseif (auth()->user()->hasAnyRole(['ES', 'NP Commissioner', 'ZPC Planning Officer'])) {
            $this->feedback = DecisionFlow::where('page', 'Request')
                ->whereIn('status', ['Approve', 'ZPC Received', 'ZPC Process'])
                ->where('conceptnote_id', $this->delete_confirm->id)
                ->get();
        }

        $ConceptNote = ConceptNote::where('id', $this->delete_confirm->id)->first();
    }

    public function verifyConcept()
    {
        $this->FeedbackStatus = 'Verified';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v1,
            'action' => $this->cn_action_v1,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Request',
        ]);
        $project_flow->save();

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->requested_status = 2;
            $conceptNote->return_status = ($this->cn_action_v1 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function submitConcept()
    {
        $this->FeedbackStatus = 'Submitted';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v2,
            'action' => $this->cn_action_v2,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Request',
        ]);
        $project_flow->save();

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->requested_status = 3;
            $conceptNote->return_status = ($this->cn_action_v2 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function ReceiveConcept()
    {
        $this->FeedbackStatus = 'ZPC Received';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v3,
            'action' => $this->cn_action_v3,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Request',
        ]);
        $project_flow->save();

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->requested_status = 4;
            $conceptNote->return_status = ($this->cn_action_v3 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function openConcept()
    {
        $this->FeedbackStatus = 'ZPC Process';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->cn_remark_v4,
            'action' => $this->cn_action_v4,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Request',
        ]);
        $project_flow->save();

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->requested_status = 5;
            $conceptNote->return_status = ($this->cn_action_v4 === 'accept') ? 0 : 1;
            $conceptNote->save();
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }


    public function ApproveConcept()
{
    $this->validate([
        'conceptID'            => 'required',
        'cn_action_v5'         => 'required|in:accept,reject',
        'cn_remark_v5'         => 'required|string|min:2',

        // NEW:
        'eoffice_reference_no' => 'required|string|min:2|max:120',
        'eoffice_letter'       => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // 5MB
    ]);

    DB::transaction(function () {

        // 1) Save decision flow
        DecisionFlow::create([
            'conceptnote_id' => $this->conceptID,
            'status'         => 'Approve',
            'comment'        => $this->cn_remark_v5,
            'action'         => $this->cn_action_v5,
            'user_id'        => auth()->id(),
            'role_id'        => auth()->user()->roles->first()->id ?? null,
            'page'           => 'Request',
        ]);

        // 2) Get concept note
        $concept = ConceptNote::findOrFail($this->conceptID);

        // 3) Upload E-Office letter
        $originalName = $this->eoffice_letter->getClientOriginalName();
        $path = $this->eoffice_letter->store('eoffice_letters', 'public');

        // 4) Update concept note approval status (your existing logic)
        if ($this->cn_action_v5 === 'accept') {
            $concept->requested_status = 6;
            $concept->return_status = 0;
            $concept->save();

            // duplicate as Project (existing logic)
            $project = $concept->replicate();
            $project->type = 'Project';
            $project->created_at = now();
            $project->updated_at = now();
            $project->save();

        } else {
            $concept->requested_status = 6;
            $concept->return_status = 1;
            $concept->save();
        }

        // 5) ✅ UPSERT in implementation_plan_approvals
        // NOTE: implementation_plan_id – if you have a way to get it, put it here.
        // If concept note has relation/column, use it. Otherwise keep null.
        $implementationPlanId = null; // <-- replace if you can fetch it

        ImplementationPlanApproval::updateOrCreate(
            [
                'concept_note_id' => $concept->id,
                // If you want unique by both:
                // 'implementation_plan_id' => $implementationPlanId,
            ],
            [
                'implementation_plan_id'        => $implementationPlanId,
                'status'                        => ($this->cn_action_v5 === 'accept') ? 'APPROVED' : 'RETURNED',
                'reviewed_by'                   => auth()->id(),
                'reviewed_at'                   => now(),
                'review_comment'                => $this->cn_remark_v5,

                'eoffice_reference_no'          => $this->eoffice_reference_no,
                'eoffice_letter_path'           => $path,
                'eoffice_letter_original_name'  => $originalName,
            ]
        );

        // (Optional) email part remains same as you had
        // If you want, we can attach the file in email too.
    });

    $this->eoffice_letter = null;

    $this->dispatch('swal:info', title: 'Successfully Sent');
    $this->dispatch('closeModal');
}


    public function Initiate(ConceptNote $concept_id)
    {
        $this->delete_confirm = $concept_id;
        $this->concept_name = $concept_id->projectname;
        $this->conceptID = $concept_id->id;

        $this->eoffice_reference_no = null;
        $this->eoffice_letter = null;
    }

    public function initiateConcept()
    {
        $this->FeedbackStatus = 'Initiated';

        $project_flow = new DecisionFlow([
            'conceptnote_id' => $this->conceptID,
            'status' => $this->FeedbackStatus,
            'comment' => $this->initiateComment,
            'action' => $this->FeedbackStatus,
            'user_id' => auth()->id(),
            'role_id' => auth()->id(),
            'page' => 'Request',
        ]);
        $project_flow->save();

        $conceptNote = ConceptNote::find($this->conceptID);
        if ($conceptNote) {
            $conceptNote->requested_status = 1;
            $conceptNote->return_status = 0;
            $conceptNote->save();
        }

        $this->dispatch('swal:info', title: 'Successfully Sent');
        $this->dispatch('closeModal');
    }

    public function destroy()
    {
        $this->delete_confirm->delete();
        $this->dispatch('swal:info', title: 'Ministry User Deleted');
    }

    private function getInstitutionEmailsByOrgName(?string $orgName): array
    {
        if (!$orgName) return [];

        $emailsA = User::query()
            ->whereNotNull('email')
            ->where('institution_id', $orgName)
            ->pluck('email')
            ->toArray();

        if (count($emailsA)) return array_values(array_unique($emailsA));

        $emailsB = User::query()
            ->whereNotNull('email')
            ->whereHas('ministryUser.ministry', function ($q) use ($orgName) {
                $q->where('name', $orgName);
            })
            ->pluck('email')
            ->toArray();

        return array_values(array_unique($emailsB));
    }

    public function render()
    {
        // Organization meta
        if (auth()->check()) {
            $user_org      = auth()->user()->ministryUser?->ministry?->name;
            $user_org_short= auth()->user()->ministryUser?->ministry?->short_name;
            $user_org_id   = auth()->user()->ministryUser?->ministry?->id;

            $this->organization_id   = $user_org_id;
            $this->organization_name = $user_org . ' (' . $user_org_short . ')';
        }

        /**
         * ✅ FINANCING MODALITY FILTER (ONLY THESE)
         */
        $allowedModalities = [
            'SMZ LGAs',
            'SMZ Central',
            'SMZ & Donor Loan',
            'SMZ & Donor Grant',
        ];

        /**
         * ✅ ROLE → STATUS MAP
         */
        $roleStatusMap = [
            'Admin'              => [0, 11, 111, 1, 2, 3, 4, 5, 50],
            'Super admin'        => [0, 11, 111, 1, 2, 3, 4, 5, 50],
            'Chairman ZPC'       => [0, 11, 111, 1, 2, 3, 4, 5, 50],

            'MDA Planning Officer'=> [0, 11, 111, 1, 2, 3, 4, 5, 50],
            'DPPR'               => [11, 111, 1, 2, 3, 4, 5, 50],
            'PS'                 => [11, 111, 2, 3, 4, 5, 50],
            'ES'                 => [11, 111, 3, 4, 5, 50],
            'NP Commissioner'    => [11, 111, 4, 5, 50],
            'ZPC Planning Officer'=> [11, 111, 5, 50],
            'ZPC Head of Sectors'=> [11, 111, 5, 50],
            'M&E Commissioner'   => [11, 111, 6],
        ];

        /**
         * ✅ Determine allowed statuses for current user
         */
        $allowedStatuses = [0]; // default fallback

        if (auth()->check()) {
            foreach ($roleStatusMap as $roleName => $statuses) {
                if (auth()->user()->hasRole($roleName)) {
                    $allowedStatuses = $statuses;
                    break;
                }
            }

            // if user has any of Admin/Super admin/Chairman ZPC handled above via hasRole loop,
            // but if you use hasAnyRole sometimes, this still works since those roles are checked.
        }

        /**
         * ✅ CONCEPT NOTE LIST (Filtered by finance arrangements + statuses + proposal note)
         */
        $this->concept_note = ConceptNote::with('decisionFlows')
            ->where('process_status', 6)
            ->where('type', 'Proposal Note')
            ->whereIn('requested_status', $allowedStatuses)
            ->whereIn('id', function ($q) use ($allowedModalities) {
                $q->select('concept_note_id')
                    ->from('concept_note_finance_arrangement')
                    ->whereIn('financing_modality', $allowedModalities);
            })
            ->orderByDesc('id')
            ->get();

        /**
         * Existing implementation requests list (kept as you had it)
         */
        $requestImplementations = RequestImplementation::query()->latest();

        if ($this->search_keyword) {
            $requestImplementations->where('id', $this->search_keyword)
                ->orWhere('project_title', 'like', '%' . $this->search_keyword . '%')
                ->orWhere('requested_status', 'like', '%' . $this->search_keyword . '%');
        }

        $requestImplementations = $requestImplementations->paginate();

        return view('livewire.view-implementation-request-component', [
            'requestImplementations' => $requestImplementations,
            'concept_note' => $this->concept_note
        ])->layout('layouts.app');
    }
}

