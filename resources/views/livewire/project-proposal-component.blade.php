<div x-data="data()" class="m-2">
    <style>
        .compact .btn {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }

        .compact td {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }
    </style>

    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 ps-0">
                  <h3>Project Proposal </h3>
                </div>

                <div class="col-sm-6 p-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">
                                <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Project Proposal List </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="input-group">
                                    <input type="search" wire:model.live="search_keyword"
                                           class="form-control form-control-sm w-auto"
                                           placeholder="Search proposal note....">
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive custom-scrollbar">
                            <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
                                <thead class="table-light">
                                <tr class="text-capitalize">
                                    <th width="40">SN</th>
                                    <th class="text-nowrap">Project Title</th>
                                    <th class="text-nowrap">Project Time Frame </th>
                                    <th class="text-nowrap">Project Code </th>
                                    {{--<th>Project<small class="text-light">_</small>GFS<small class="text-light">_</small>Code </th>--}}
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody x-ref="tbody">
                                @forelse ($conceptNotes as $conceptnote_item)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td class="text-nowrap" title="{{ $conceptnote_item->projectname }}">{{ Str::limit($conceptnote_item->projectname, 80, ' ...') }}</td>
                                        <td class="text-nowrap">{{ date('d M, Y', strtotime($conceptnote_item->startdate)) }} - {{ date('d M, Y', strtotime($conceptnote_item->enddate)) }}</td>
                                        {{--                                            <td>loading...</td>--}}
                                        <td class="text-nowrap">{{ $conceptnote_item->project_code }}</td>
                                        <td>
                                            @if($conceptnote_item->process_status == 1)
                                                @foreach ($conceptnote_item->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =="Initiated" && $decisionFlow->action=="Initiated" && $decisionFlow->page =="Proposal")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"> <i class="fa fa-eye"></i>&nbsp;&nbsp;Initiated</span>
                                                    @elseif($decisionFlow->status =="Initiated" && $decisionFlow->action=="reject")
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"> <i class="fa fa-eye"></i>&nbsp;&nbsp;Returned</span>
                                                    @endif
                                                @endforeach
                                            @elseif($conceptnote_item->process_status == 2)
                                                @foreach ($conceptnote_item->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =="Verified" && $decisionFlow->action=='accept' && $decisionFlow->page =="Proposal")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Verified</span>
                                                    @elseif($decisionFlow->status =='Verified' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;DPPR Returned</span>
                                                    @endif
                                                @endforeach
                                            @elseif($conceptnote_item->process_status == 3)
                                                @foreach ($conceptnote_item->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =='Submitted' && $decisionFlow->action=='accept' && $decisionFlow->page =="Proposal")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Submitted</span>
                                                    @elseif($decisionFlow->status =='Submitted' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;PS Returned</span>
                                                    @endif
                                                @endforeach
                                            @elseif($conceptnote_item->process_status == 4)
                                                @foreach ($conceptnote_item->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =='ZPC Received' && $decisionFlow->action=='accept' && $decisionFlow->page =="Proposal")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Received</span>
                                                    @elseif($decisionFlow->status =='ZPC Received' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC Returned</span>
                                                    @endif
                                                @endforeach
                                            @elseif($conceptnote_item->process_status == 5)
                                                @foreach ($conceptnote_item->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =='ZPC Process' && $decisionFlow->action=='accept' && $decisionFlow->page =="Proposal")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Process</span>
                                                    @elseif($decisionFlow->status =='ZPC Process' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Returned</span>
                                                    @else
                                                        {{-- <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Process</span> --}}
                                                    @endif
                                                @endforeach
                                            @elseif($conceptnote_item->process_status == 6)
                                                <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Approved</span>
                                            @else
                                                @if($conceptnote_item->process_status == 50)
                                                    <span class="badge badge-success" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Appraisal</span>
                                                @else
                                                    <span class="badge badge-warning" wire:click="feedbackConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Created</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td style="display: flex; gap: 5px;">
                                            <!-- Link to the View page -->
                                        {{-- <a href="{{ route('proposal-form-view', $conceptnote_item->id) }}" class="btn btn-sm btn-primary">View</a>
                                        <!-- Link to the Edit page -->
                                        <a href="{{ route('proposal-form', $conceptnote_item->id) }}" class="btn btn-sm btn-secondary">Edit </a>
                                        <a href="#" class="btn btn-sm btn-danger" wire:click="deleteConfirm({{$conceptnote_item->id}})" data-bs-toggle="modal" data-bs-target="#deleteConceptNote">Delete</a>
                                        <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-initiateconcept">Initiate </a>
                                        <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-verifyconcept">Verify </a>
                                        <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal-submitconcept">Submit </a>
                                        <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-receiveconcept">Receive </a>
                                        <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal-approveconcept">Approve </a> --}}
                                         <!-- Link to the View page -->
                                            @can('view project proposal')
                                                <a href="{{ route('proposal-form-view', $conceptnote_item->id) }}" class="btn btn-sm btn-info">View</a>
                                            @endcan

                                            <!-- Link to the Edit page -->
                                            @can('edit project proposal')
                                                @if($conceptnote_item->process_status == 0 ||  $conceptnote_item->process_status == 10 || $conceptnote_item->return_status ==1)
                                                    <a href="{{ route('proposal-edit-form', $conceptnote_item->id) }}" class="btn btn-sm btn-success">Edit</a>
                                                @endif
                                            @endcan

                                            @can('initiate project proposal')
                                                @if($conceptnote_item->process_status == 0 ||$conceptnote_item->process_status == 10 || $conceptnote_item->return_status ==1)
                                                    <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})"
                                                        class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#modal-initiateconcept">
                                                        Initiate </a>
                                                @endif
                                            @endcan

                                            @can('verify project proposal')
                                                @if($conceptnote_item->process_status == 1)
                                                    <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})"
                                                        class="btn btn-sm btn-secondary" data-bs-toggle="modal"
                                                        data-bs-target="#modal-verifyconcept">
                                                        Verify </a>
                                                @endif
                                            @endcan

                                            @can('submit project proposal')
                                                @if($conceptnote_item->process_status == 2)
                                                    <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})"
                                                        class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                        data-bs-target="#modal-submitconcept">
                                                        Submit </a>
                                                @endif
                                            @endcan

                                            @can('receive project proposal')
                                                @if($conceptnote_item->process_status == 3)
                                                    <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})"
                                                        class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                        data-bs-target="#modal-receiveconcept">
                                                        Receive </a>
                                                @endif
                                            @endcan

                                            @can('open concept note')
                                                @if($conceptnote_item->process_status == 4)
                                                <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})"
                                                    class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#modal-open">
                                                    Open </a>
                                                @endif
                                            @endcan

                                            @can('approve concept note')
                                                @if($conceptnote_item->process_status == 50)
                                                    <a href="#" wire:click="Initiate({{ $conceptnote_item->id }})"
                                                        class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                        data-bs-target="#modal-approveconcept">
                                                        Approve </a>
                                                @endif
                                            @endcan

                                            @can('screening concept note')
                                                @if($conceptnote_item->process_status == 5)
                                                <a href="{{ route('proposal-appraisal', $conceptnote_item->id) }}"
                                                    class="btn btn-sm btn-info">Appraisal</a>
                                                @endif
                                            @endcan

                                            @can('comment concept note')
                                                    <a href="{{ route('concept-note-decision', $conceptnote_item->id) }}"
                                                        class="btn btn-sm btn-warning">Feedback
                                                    </a>
                                            @endcan

                                            @can('screening concept note')
                                                @if($conceptnote_item->process_status == 50)
                                                    <a href="{{ route('concept-note-screening-report', $conceptnote_item->id) }}"
                                                        class="btn btn-sm btn-success">Appraisal Report
                                                    </a>
                                                @endif
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-danger text-center"> No Appraisal Question Found</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                            {{-- {{ $conceptNotes->links() }} --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-projectquestion" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    {{-- <h2 class="h6 modal-title">@if($update) Update @else Add @endif Appraisal Question</h2> --}}
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div  class="row">
                        <div class="modal-footer">
                            {{-- <button type="button" wire:click.prevent="store" class="btn btn-secondary"> @if($update) Update @else Add @endif</button> --}}
                            <button type="button" class="btn btn-link text-gray-600 ms-auto" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Modal -->
    <div wire:ignore.self class="modal fade" id="deleteConceptNote" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="deleteConceptNote" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Confirm </h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete <strong>{{ $delete_confirm? $delete_confirm->projectname: ''  }}</strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="destroy()" class="btn btn-danger close-modal" data-bs-dismiss="modal">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div wire:ignore.self class="modal fade" id="FeedbackConceptNote" data-backdrop="false" tabindex="-1" role="dialog" aria-labelledby="FeedbackConceptNote" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Feedback Status  <strong>{{ $delete_confirm? $delete_confirm->projectname: ''  }}</strong> </h5>
            </div>
            <div class="modal-body">
                    <div class="col-xxl-9 col-xl-8 box-col-8">

                        @forelse($feedback ?? [] as $decisionFlow)
                            <div class="card ribbon-vertical-left-wrapper">
                                @if($decisionFlow->action =='accept')
                                    <div class="ribbon ribbon-bookmark ribbon-vertical-left ribbon-success"><i class="icofont icofont-love"></i></div>
                                @elseif ($decisionFlow->status =='Initiated')
                                    <div class="ribbon ribbon-bookmark ribbon-vertical-left ribbon-success"><i class="icofont icofont-love"></i></div>
                                @else
                                    <div class="ribbon ribbon-bookmark ribbon-vertical-left ribbon-danger"><i class="icofont icofont-love"></i></div>
                                @endif

                                <div class="job-search">
                                <div class="card-body">
                                    <div class="d-flex"><i class="fa fa-user fa-3x"></i>
                                    <div class="flex-grow-1">
                                        {{-- @if($decisionFlow->status=='') --}}
                                        @php
                                            $user = $decisionFlow->feedbackUser;
                                            $roleName = $user->roles->first()->name ?? 'No Role';
                                        @endphp
                                        <h6 class="f-w-600">
                                            <a href="#">{{ $decisionFlow->status }}</a>
                                            <span class="pull-center">
                                                &nbsp;&nbsp; By <small class="text-muted">({{ $roleName }})</small>
                                            </span>
                                            <span class="pull-right">{{ $decisionFlow->created_at->diffForHumans() }}</span>
                                        </h6>
                                        {{-- <h6 class="f-w-600"><a href="#">{{$decisionFlow->status}}::{{$decisionFlow->status}}</a><span class="pull-center"> &nbsp;&nbsp; By {{ $decisionFlow->feedbackUser->name }}</span></span><span class="pull-right">{{ $decisionFlow->created_at->diffForHumans() }}</span></h6> --}}
                                        <p>{{$decisionFlow->created_at->format('d-m-Y H:i:s')}}</p>
                                    </div>
                                    </div>
                                    @if($decisionFlow->action =='accept')
                                        <span class="badge badge-success">{{ucfirst($decisionFlow->action)}}</span>
                                    @elseif ($decisionFlow->status =='Initiated')
                                        <span class="badge badge-success">{{ucfirst($decisionFlow->action)}}</span>
                                    @else
                                        <span class="badge badge-danger">{{ucfirst($decisionFlow->action)}}</span>
                                    @endif

                                    <p>{{$decisionFlow->comment}}</p>
                                </div>
                                </div>
                            </div>
                        @empty
                            <p>No feedback available.</p>
                        @endforelse

                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Cancel</button>

            </div>
        </div>
        </div>
    </div>
    <!-- Modal Structure for Initiate -->
    <div wire:ignore.self class="modal fade" id="modal-initiateconcept" data-backdrop="false" tabindex="-1"
         role="dialog" aria-labelledby="modal-initiateconcept" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="initiateModalLabel"><b>Initiate Project:</b> {{ $concept_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form for initiation with textarea for comments -->
                    <form wire:submit.prevent="initiateConcept">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" wire:model="conceptID"/>
                            <label for="initiateComment" class="form-label">Comments <span class="required">*</span></label>
                            <textarea class="form-control" id="initiateComment" wire:model.defer="initiateComment"
                                      rows="4" required></textarea>
                        </div>
                        <p>Are you sure you want to initiate this project?</p>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Initiate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Structure for Verify -->
    <div wire:ignore.self class="modal fade" id="modal-verifyconcept" data-backdrop="false" tabindex="-1" role="dialog"
         aria-labelledby="modal-verifyconcept" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="initiateModalLabel"><b>Verify Project:</b> {{ $concept_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="verifyConcept">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" wire:model="conceptID"/>
                            <label for="action" class="form-label">Action <span class="required">*</span></label>
                            <select class="form-control" id="action" wire:model.defer="cn_action_v1" required>
                                <option value="" selected>Select Action</option>
                                <option value="accept">Accept</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark <span class="required">*</span></label>
                            <textarea class="form-control" id="remark" wire:model.defer="cn_remark_v1" rows="4"
                                      placeholder="Add your remark" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Structure for Verify -->
    <div wire:ignore.self class="modal fade" id="modal-submitconcept" data-backdrop="false" tabindex="-1" role="dialog"
         aria-labelledby="modal-submitconcept" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="initiateModalLabel"><b>Submit Project:</b> {{ $concept_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="submitConcept">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" wire:model="conceptID"/>
                            <label for="action" class="form-label">Action <span class="required">*</span></label>
                            <select class="form-control" id="action" wire:model.defer="cn_action_v2" required>
                                <option value="" selected>Select Action</option>
                                <option value="accept">Accept</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark <span class="required">*</span></label>
                            <textarea class="form-control" id="remark" wire:model.defer="cn_remark_v2" rows="4"
                                      placeholder="Add your remark" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Structure for Verify -->
    <div wire:ignore.self class="modal fade" id="modal-receiveconcept" data-backdrop="false" tabindex="-1" role="dialog"
         aria-labelledby="modal-receiveconcept" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="initiateModalLabel"><b>Receive Project:</b> {{ $concept_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="ReceiveConcept">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" wire:model="conceptID"/>
                            <label for="action" class="form-label">Action <span class="required">*</span></label>
                            <select class="form-control" id="action" wire:model.defer="cn_action_v3" required>
                                <option value="" selected>Select Action</option>
                                <option value="accept">Accept</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark <span class="required">*</span></label>
                            <textarea class="form-control" id="remark" wire:model.defer="cn_remark_v3" rows="4"
                                      placeholder="Add your remark" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modal-approveconcept" data-backdrop="false" tabindex="-1" role="dialog"
         aria-labelledby="modal-approveconcept" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="initiateModalLabel"><b>Approve Project:</b> {{ $concept_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="ApproveConcept">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" wire:model="conceptID"/>
                            <label for="action" class="form-label">Action <span class="required">*</span></label>
                            <select class="form-control" id="action" wire:model.defer="cn_action_v5" required>
                                <option value="" selected>Select Action</option>
                                <option value="accept">Accept</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark <span class="required">*</span></label>
                            <textarea class="form-control" id="remark" wire:model.defer="cn_remark_v5" rows="4"
                                      placeholder="Add your remark" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="modal-open" data-backdrop="false" tabindex="-1" role="dialog"
         aria-labelledby="modal-open" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="initiateModalLabel"><b> Project:</b> {{ $concept_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="openConcept">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" wire:model="conceptID"/>
                            <label for="action" class="form-label">Action <span class="required">*</span></label>
                            <select class="form-control" id="action" wire:model.defer="cn_action_v4" required>
                                <option value="" selected>Select Action</option>
                                <option value="accept">Accept</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="remark" class="form-label">Remark <span class="required">*</span></label>
                            <textarea class="form-control" id="remark" wire:model.defer="cn_remark_v4" rows="4"
                                      placeholder="Add your remark" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function data() {
            return {
                sortBy: "",
                sortAsc: false,
                sortByColumn($event) {
                    if (this.sortBy === $event.target.innerText) {
                        if (this.sortAsc) {
                            this.sortBy = "";
                            this.sortAsc = false;
                        } else {
                            this.sortAsc = !this.sortAsc;
                        }
                    } else {
                        this.sortBy = $event.target.innerText;
                    }

                    this.getTableRows()
                        .sort(
                            this.sortCallback(
                                Array.from($event.target.parentNode.children).indexOf(
                                    $event.target
                                )
                            )
                        )
                        .forEach((tr) => {
                            this.$refs.tbody.appendChild(tr);
                        });
                },
                getTableRows() {
                    return Array.from(this.$refs.tbody.querySelectorAll("tr"));
                },
                getCellValue(row, index) {
                    return row.children[index].innerText;
                },
                sortCallback(index) {
                    return (a, b) =>
                        ((row1, row2) => {
                            return row1 !== "" &&
                            row2 !== "" &&
                            !isNaN(row1) &&
                            !isNaN(row2)
                                ? row1 - row2
                                : row1.toString().localeCompare(row2);
                        })(
                            this.getCellValue(this.sortAsc ? a : b, index),
                            this.getCellValue(this.sortAsc ? b : a, index)
                        );
                }
            };
        }
    </script>
    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.
            on('closeModal', (event) => {
                $('#modal-initiateconcept').modal('hide')
                $('#modal-open').modal('hide')
                $('#modal-verifyconcept').modal('hide')
                $('#modal-submitconcept').modal('hide')
                $('#modal-receiveconcept').modal('hide')
                $('#modal-approveconcept').modal('hide')
            });
        });
    </script>
    @endpush
</div>
