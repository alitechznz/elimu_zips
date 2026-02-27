<div x-data="data()" class="m-2">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>External Financing Implementation Plan</h3>
                </div>
                {{-- <div class="col-sm-6 p-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">
                            <svg class="stroke-icon">
                                <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg></a>
                        </li>
                        <li class="breadcrumb-item">Budget Term</li>
                    </ol>
                </div> --}}
            </div>
        </div>
    </div>

    <div class="container-fluid default-dashboard">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="input-group">
                            <input type="search" wire:model="search_keyword" class="form-control form-control-sm w-auto" placeholder="Search Implementation...">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-end">


                            @can('print implementation request')

                            {{-- <a href="#" class="btn btn-sm btn-primary">
                                <i class="fa fa-print"></i> Print
                            </a> --}}
                            <a href="" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fa fa-print"></i> Print
                            </a>

                            @endcan


                        </div>
                    </div>
                </div>

                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
                        <thead class="table-light">
                            <tr class="text-capitalize">
                                <th>SN</th>
                                <th>Project_Title</th>
                                <th>Code</th>
                                <th>Status</th>
                                <th>Financing_Status</th>
                                <th>Funding_Agency</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $sn =1; @endphp
                            @foreach ($concept_note as $concept)
                                <tr>
                                    <td>{{ $sn }}</td>
                                    <td width="1000">{{ $concept->projectname }}</td>
                                    <td>{{ $concept->project_code }}</td>
                                    <td>
                                        @if($concept->requested_status == 1)
                                                @foreach ($concept->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =="Initiated" && $decisionFlow->action=="Initiated" && $decisionFlow->page =="Request")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"> <i class="fa fa-eye"></i>&nbsp;&nbsp;Initiated</span>
                                                    @elseif($decisionFlow->status =="Initiated" && $decisionFlow->action=="reject")
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"> <i class="fa fa-eye"></i>&nbsp;&nbsp;Returned</span>
                                                    @endif
                                                @endforeach
                                            {{-- <span class="badge badge-light-success"> Initiated</span> --}}
                                        @elseif($concept->requested_status == 2)
                                             @foreach ($concept->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =="Verified" && $decisionFlow->action=='accept' && $decisionFlow->page =="Request")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Verified</span>
                                                    @elseif($decisionFlow->status =='Verified' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;DPPR Returned</span>
                                                    @endif
                                             @endforeach
                                            {{-- <span class="badge badge-light-success">Verified</span> --}}
                                        @elseif($concept->requested_status == 3)
                                            @foreach ($concept->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =='Submitted' && $decisionFlow->action=='accept' && $decisionFlow->page =="Request")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Submitted</span>
                                                    @elseif($decisionFlow->status =='Submitted' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;PS Returned</span>
                                                    @endif
                                            @endforeach
                                            {{-- <span class="badge badge-light-success">Submitted</span> --}}
                                        @elseif($concept->requested_status == 4)
                                            @foreach ($concept->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =='ZPC Received' && $decisionFlow->action=='accept' && $decisionFlow->page =="Request")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Received</span>
                                                    @elseif($decisionFlow->status =='ZPC Received' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC Returned</span>
                                                    @endif
                                            @endforeach
                                            {{-- <span class="badge badge-light-success">Accepted</span> --}}
                                        @elseif($concept->requested_status == 5)
                                             @foreach ($concept->decisionFlows as $decisionFlow)
                                                    @if($decisionFlow->status =='ZPC Process' && $decisionFlow->action=='accept' && $decisionFlow->page =="Request")
                                                        <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Process</span>
                                                    @elseif($decisionFlow->status =='ZPC Process' && $decisionFlow->action=='reject')
                                                        <span class="badge badge-danger" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;ZPC-Returned</span>
                                                    @endif
                                            @endforeach
                                            {{-- <span class="badge badge-light-success">Approved</span> --}}
                                        @elseif($concept->requested_status == 6)
                                            <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Approved</span>
                                            {{-- <span class="badge badge-light-success">Rejected</span> --}}
                                        @else
                                             @if($concept->requested_status == 50)
                                                <span class="badge badge-success" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Rejected</span>
                                            @else
                                                <span class="badge badge-warning" wire:click="feedbackConfirm({{$concept->id}})" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote"><i class="fa fa-eye"></i>&nbsp;&nbsp;Created</span>
                                            @endif
                                            {{-- <span class="badge badge-light-success">Ongoing</span> --}}
                                        @endif
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-nowrap">
                                        @can('add financing agreement')
                                            <a href="{{ route('add-financing-agreements', ['conceptNoteId' => $concept->id]) }}" class="btn btn-sm btn-warning">
                                                + Financing Agreement
                                            </a>
                                        @endcan
                                        @can('initiate concept note')
                                            <a href="{{ route('implementation-plan', ['conceptNote' => $concept->id]) }}" class="btn btn-sm btn-primary">
                                                    + Implementation Plan
                                            </a>
                                            @if($concept->requested_status == 11)
                                                <a href="{{ route('request-implementations', ['id' => $concept->id]) }}" class="btn btn-sm btn-warning">
                                                    + Request
                                                </a>
                                            @endif
                                        @endcan

                                                        {{-- @can('view implementation request') --}}
                                            <a href="{{ route('request-implementations-view', ['id' => $concept->id]) }}"  class="btn btn-sm btn-info">View Plan</a>
                                        {{-- @endcan --}}

                                        {{-- @can('edit implementation request')
                                            <a href="#"  class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-request-implementation">Edit</a>
                                        @endcan

                                        @can('delete implementation request')
                                            <a href="#"  class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modal-request-implementation">Delete</a>
                                        @endcan --}}

                                        {{-- @can('comment implementation request')

                                            <a href="#"  wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#FeedbackConceptNote">Comment</a>
                                        @endcan --}}

                                        @can('initiate implementation request')
                                            @if($concept->requested_status == 111 ||  $concept->requested_status == 10 || $concept->return_status ==1)
                                                <a href="#" wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-initiateconcept">
                                                    Initiate
                                                </a>
                                            @endif
                                            {{-- <a href="#"  class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal-initiateconcept">Initiate</a> --}}
                                        @endcan

                                        @can('submit implementation request')
                                            @if($concept->requested_status == 1)
                                                <a href="#"  wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal-verifyconcept">Verify</a>
                                            @endif
                                        @endcan

                                        @can('submit implementation request')
                                            @if($concept->requested_status == 2)
                                                <a href="#"  wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-submitconcept">Submit</a>
                                            @endif
                                        @endcan

                                        @can('receieve implementation request')
                                            @if($concept->requested_status == 3)
                                                <a href="#"  wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-receiveconcept">Received</a>
                                            @endif
                                        @endcan
                                         @can('open concept note')
                                            @if($concept->requested_status == 4)
                                                <a href="#"  wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-open">Open</a>
                                            @endif
                                        @endcan
                                        @can('approve implementation request')
                                            @if($concept->requested_status == 5)
                                                <a href="#"  wire:click="Initiate({{ $concept->id }})" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal-approveconcept">Approve</a>
                                            @endif
                                        @endcan

                                    </td>
                                </tr>
                                @php $sn = $sn + 1; @endphp
                            @endforeach
                        </tbody>
                        {{-- <tbody>
                            @forelse ($requestImplementations as $requestImplementation)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $requestImplementation->year }}</td>
                                    <td>{{ $requestImplementation->start_date }}</td>
                                    <td>{{ $requestImplementation->end_date }}</td>
                                    <td>
                                        <span class="badge {{ $requestImplementation->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($requestImplementation->status) }}
                                        </span>
                                    </td>
                                    <td style="display: flex; gap:5px;">
                                        <a href="#" wire:click="edit({{ $requestImplementation->id }})" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modal-request-implementation">Request</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-danger">No Request Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $requestImplementations->links() }} --}}
                </table>
                </div>

            </div>
        </div>
    </div>


       <!-- Feedback Modal -->
<div wire:ignore.self class="modal fade" id="FeedbackConceptNote" data-backdrop="false" tabindex="-1" role="dialog"
     aria-labelledby="FeedbackConceptNote" aria-hidden="true">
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
                                        {{-- <h6 class="f-w-600"><a href="#">{{$decisionFlow->status}}</a><span class="pull-right">{{ $decisionFlow->created_at->diffForHumans() }}</span></h6> --}}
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

                        <div class="mb-3">
                            <label class="form-label">E-Office Reference No <span class="required">*</span></label>
                            <input type="text" class="form-control" wire:model.defer="eoffice_reference_no"
                                placeholder="Eg: EOFF/SMZ/2026/00123">
                            @error('eoffice_reference_no') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">E-Office Letter Attachment <span class="required">*</span></label>
                            <input type="file" class="form-control" wire:model="eoffice_letter">
                            <small class="text-muted">Allowed: pdf, jpg, png, doc, docx (max 5MB)</small>
                            @error('eoffice_letter') <small class="text-danger">{{ $message }}</small> @enderror

                            <div wire:loading wire:target="eoffice_letter" class="text-primary mt-1">
                                Uploading file...
                            </div>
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
