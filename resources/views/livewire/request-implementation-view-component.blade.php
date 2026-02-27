<div class="container-fluid">
    @php
        $fmt2 = fn($v) => number_format((float)($v ?? 0), 2, '.', ',');
        $fmt0 = fn($v) => number_format((float)($v ?? 0), 0, '.', ',');
    @endphp

    <style>
        .soft-card { border:1px solid #e6edf7; border-radius:14px; box-shadow:0 6px 18px rgba(16,24,40,.06); }
        .soft-header { background:linear-gradient(180deg,#f7fbff,#ffffff); border-bottom:1px solid #eef2f7; }
        .badge-soft { background:#eef6ff; color:#1d4ed8; border:1px solid #dbeafe; }
        .kpi-box { border:1px solid #eef2f7; border-radius:12px; background:#fbfdff; }
        .kpi-value { color:#1d4ed8; }
        .progress-thin { height:8px; border-radius:20px; }
        .tab-pill { border-radius:999px; padding:.45rem 1rem; }
        .btn-activity { border-radius:12px; }
        .btn-activity.active { background:#2563eb; border-color:#2563eb; color:#fff; }
    </style>

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-top:100px !important;">
        <div>
            <h3 class="mb-0">Officer Verification</h3>
            <small class="text-muted">
                Concept Note # {{ $conceptNoteId }} — {{ $concept?->projectname ?? '' }}
            </small>
            <small>
                <div class="ms-auto">
                    <span class="badge bg-light text-dark p-2">
                        Latest Approval:
                        <strong>{{ $planApprovalLatest['status'] ?? '-' }}</strong>
                        @if(!empty($planApprovalLatest['date']))
                            <span class="text-muted">({{ $planApprovalLatest['date'] }})</span>
                        @endif
                    </span>
                </div>
                @if(!empty($planApprovalLatest['remark']))
                    <div class="alert alert-light">
                        <strong><i class="fa fa-eye me-1"></i> M&E Remark:</strong> {{ $planApprovalLatest['remark'] }}
                    </div>
                @endif

            </small>
        </div>



        <div class="d-flex gap-2">
            @can('approve implementation request')
                @if(!$isPlanApproved)
                    <button class="btn btn-success"
                            type="button"
                            wire:click="openZpcPlanDecisionModal"
                            wire:loading.attr="disabled"
                            wire:target="openZpcPlanDecisionModal">
                        <i class="fa fa-check-circle me-1"></i> Approve ZPC-ME (Implementation Plan)
                    </button>
                @endif
            @endcan

            {{-- <button type="button" class="btn btn-outline-primary"
                    wire:click="openZpcMeApproval">
                <i class="fa fa-eye me-1"></i> View ZPC–M&E Approval
            </button> --}}

           @if($canShowPlanningButton)
                <button type="button" class="btn btn-primary"
                        wire:click="openZpcPlanningDecision">
                    <i class="fa fa-gavel me-1"></i> ZPC Planning Decision
                </button>
            @endif


            <a href="{{ url()->previous() }}" class="btn btn-light">
                <i class="fa fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    {{-- Main Tabs + Financial Year --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <button type="button"
                class="btn tab-pill {{ $activeTab === 'plan' ? 'btn-primary' : 'btn-outline-primary' }}"
                wire:click="setTab('plan')">
            <i class="fa fa-list-check me-1"></i> Implementation Plan
        </button>

        <button type="button"
                class="btn tab-pill {{ $activeTab === 'request' ? 'btn-primary' : 'btn-outline-primary' }}"
                wire:click="setTab('request')">
            <i class="fa fa-folder-open me-1"></i> Request
        </button>

        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="badge badge-soft px-3 py-2">Financial Year</span>
            <select class="form-select" style="width: 200px;" wire:model.live="financialYear">
                @foreach($financialYears as $y)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- ======================= TAB: IMPLEMENTATION PLAN ======================= --}}
    @if($activeTab === 'plan')
        <div class="row g-3">
            {{-- LEFT --}}
            <div class="col-lg-6">
                <div class="card soft-card">
                    <div class="card-header soft-header">
                        <strong>Proposal Activities</strong>
                        <div class="small text-muted">Outcome → Output → Activity (shows % saved, blocks at 100%)</div>
                    </div>

                    <div class="card-body position-relative" style="max-height: 75vh; overflow:auto;">
                        <div wire:loading class="position-absolute top-0 start-0 w-100 h-100"
                             style="background: rgba(255,255,255,.72); z-index: 10;">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <div class="text-center">
                                    <div class="spinner-border" role="status"></div>
                                    <div class="mt-2 fw-semibold">Refreshing...</div>
                                </div>
                            </div>
                        </div>

                        {{-- overall KPIs --}}
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <div class="p-2 kpi-box">
                                    <div class="small text-muted">Total Planned</div>
                                    <div class="fw-bold kpi-value">{{ $fmt2($overallPlanned) }} {{ $overallCurrency }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-2 kpi-box">
                                    <div class="small text-muted">Total Disbursed</div>
                                    <div class="fw-bold kpi-value">{{ $fmt2($overallDisbursed) }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-2 kpi-box">
                                    <div class="small text-muted">Total Balance</div>
                                    <div class="fw-bold kpi-value">{{ $fmt2($overallBalance) }}</div>
                                </div>
                            </div>
                        </div>

                        @forelse($activities as $outcome)
                            <div class="mb-3">
                                <div class="fw-bold mb-2">
                                    Outcome: <span class="text-dark">{{ $outcome['outcome_name'] }}</span>
                                </div>

                                @foreach($outcome['outputs'] as $output)
                                    <div class="ms-3 mb-2">
                                        <div class="fw-semibold">
                                            Output: <span class="text-dark">{{ $output['output_name'] }}</span>
                                        </div>

                                        <div class="ms-3">
                                            @foreach($output['activities'] as $act)
                                                @php
                                                    $locked = !empty($act['is_locked']);
                                                    $isActive = $selectedActivityId && (int)$selectedActivityId === (int)$act['activity_id'];
                                                    $pct = (float)($act['saved_percent'] ?? 0);
                                                @endphp

                                                <button type="button"
                                                        class="btn btn-outline-primary btn-activity w-100 text-start mb-2
                                                            {{ $isActive ? 'active' : '' }}
                                                            {{ $locked ? 'disabled' : '' }}"
                                                        @if($locked) disabled @endif
                                                        wire:click="selectActivity({{ (int)$act['activity_id'] }})">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="me-2" style="min-width:0;">
                                                            <div class="fw-semibold text-truncate">
                                                                <i class="fa fa-tasks me-2"></i>{{ $act['activity_name'] }}
                                                            </div>

                                                            <div class="small text-muted mt-1">
                                                                Planned: <span class="fw-semibold">{{ $fmt2($act['planning_amount']) }} {{ $act['currency'] }}</span>
                                                                &nbsp; | &nbsp;
                                                                Disbursed: <span class="fw-semibold">{{ $fmt2($act['disbursed_amount']) }}</span>
                                                                &nbsp; | &nbsp;
                                                                Balance: <span class="fw-semibold">{{ $fmt2($act['balance_amount']) }}</span>
                                                            </div>

                                                            <div class="mt-2">
                                                                <div class="progress progress-thin">
                                                                    <div class="progress-bar" role="progressbar"
                                                                         style="width: {{ $pct }}%;"
                                                                         aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                                </div>
                                                                <div class="small mt-1">
                                                                    <span class="fw-bold" style="color:blue;">{{ $fmt0($pct) }}%</span>
                                                                    <span class="text-muted">saved (annual)</span>

                                                                    @if($locked)
                                                                        <span class="text-success ms-2">
                                                                            <i class="fa fa-check-circle"></i> Saved (100%)
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="text-end">
                                                            @if($locked)
                                                                <span class="badge bg-success">Locked</span>
                                                            @else
                                                                <span class="badge bg-warning text-dark">Open</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    @if($locked)
                                                        <div class="small text-success mt-1">
                                                            Fully planned (100%). This activity is blocked.
                                                        </div>
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <div class="text-muted">No proposal activities found.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="col-lg-6">
                <div class="card soft-card">
                    <div class="card-header soft-header">
                        <strong>Implementation Plan Details</strong>
                        <div class="small text-muted">Select an activity (left) to view details</div>
                    </div>

                    <div class="card-body" style="max-height: 75vh; overflow:auto;">
                        @if(!$selectedActivityId)
                            <div class="alert alert-light mb-0">
                                <i class="fa fa-info-circle me-1"></i> Select an activity to view details.
                            </div>
                        @else
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <div class="p-2 kpi-box">
                                        <div class="small text-muted">Planned</div>
                                        <div class="fw-bold kpi-value">{{ $fmt2($plannedAmount) }} {{ $plannedCurrency }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-2 kpi-box">
                                        <div class="small text-muted">Disbursed</div>
                                        <div class="fw-bold kpi-value">{{ $fmt2($actualAmount) }}</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-2 kpi-box">
                                        <div class="small text-muted">Balance</div>
                                        <div class="fw-bold kpi-value">{{ $fmt2($balanceAmount) }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded p-3 mb-3" style="background:#fbfdff;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">Annual Saved Amount ({{ $financialYear }})</div>
                                        <div class="text-muted small">Based on implementation_plan_lines for this activity</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold kpi-value">{{ $fmt2($savedAnnualAmount) }} {{ $plannedCurrency }}</div>
                                        <span class="badge badge-soft">{{ $fmt0($savedPercent) }}% Saved</span>
                                    </div>
                                </div>

                                <div class="progress progress-thin mt-2">
                                    <div class="progress-bar" role="progressbar"
                                         style="width: {{ $savedPercent }}%;"
                                         aria-valuenow="{{ $savedPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-bold">Saved Lines (Selected Activity)</div>
                                <span class="badge bg-light text-dark">Count: {{ count($savedLinesSelected ?? []) }}</span>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-striped table-bordered align-middle">
                                    <thead class="table-light">
                                    <tr>
                                        <th style="width:60px;">SN</th>
                                        <th>Year</th>
                                        <th>Frequency</th>
                                        <th>Indicator</th>
                                        <th class="text-end">Impl Target</th>
                                        <th class="text-end">Impl Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($savedLinesSelected as $i => $l)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $l->planned_year ?? '-' }}</td>
                                            <td>{{ $l->frequency ?? '-' }}</td>
                                            <td>{{ $l->indicator_name ?? '-' }}</td>
                                            <td class="text-end">{{ $fmt2($l->implementation_target ?? 0) }}</td>
                                            <td class="text-end">{{ $fmt2($l->implementation_amount ?? 0) }} {{ $l->implementation_currency ?? '' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-muted">No saved lines for this activity.</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-white">
                        <div class="small text-muted">
                            Officer verifies if the annual saved plan matches remaining balance and aligns with request.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ======================= TAB: REQUEST ======================= --}}
    @if($activeTab === 'request')
        <div class="row g-3">
            <div class="col-lg-12">
                <div class="card soft-card">
                    <div class="card-header soft-header">
                        <strong>Request Details</strong>
                        <div class="small text-muted">Attachments + Financial Records submitted for approval</div>
                    </div>

                    <div class="card-body">
                        {{-- Removed "Decision" tab here (as requested) --}}
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#req-attachments"
                                        type="button" role="tab">
                                    Attachments <span class="badge bg-light text-dark ms-1">{{ $requestImplementations->total() }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#req-financials"
                                        type="button" role="tab">
                                    Financial <span class="badge bg-light text-dark ms-1">{{ $financialImplementations->total() }}</span>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content pt-3">
                            {{-- Attachments --}}
                            <div class="tab-pane fade show active" id="req-attachments" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-striped align-middle">
                                        <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">SN</th>
                                            <th>Type</th>
                                            <th>File</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($requestImplementations as $r)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $r->file_type }}</td>
                                                <td>
                                                    @if(!empty($r->attachment))
                                                        <a href="{{ asset('storage/'.$r->attachment) }}" target="_blank">View</a>
                                                    @else
                                                        <span class="text-muted">No file</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-danger text-center">No attachments found.</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{ $requestImplementations->links() }}
                            </div>

                            {{-- Financial --}}
                            <div class="tab-pane fade" id="req-financials" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-striped align-middle">
                                        <thead class="table-light">
                                        <tr>
                                            <th style="width:60px;">SN</th>
                                            <th>Output</th>
                                            <th class="text-end">Planned</th>
                                            <th class="text-end">Requested</th>
                                            <th class="text-end">%</th>
                                            <th>GFS</th>
                                            <th>Bank</th>
                                            <th>Account</th>
                                            <th>GPS</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($financialImplementations as $f)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td title="{{ $f->output?->output ?? '' }}">
                                                    {{ \Illuminate\Support\Str::limit($f->output?->output ?? '-', 45) }}
                                                </td>
                                                <td class="text-end">{{ $fmt2($f->proposalActivity?->planning_amount ?? 0) }} TZS</td>
                                                <td class="text-end">{{ $fmt2($f->requested_amount ?? 0) }} TZS</td>
                                                <td class="text-end">{{ $f->percent_requested ?? 0 }}%</td>
                                                <td>{{ $f->gfs_code ?? '-' }}</td>
                                                <td>{{ $f->bank_name ?? '-' }}</td>
                                                <td>{{ $f->bank_account ?? '-' }}</td>
                                                <td class="small">{{ $f->gps_lat ?? '-' }}, {{ $f->gps_lng ?? '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="9" class="text-danger text-center">No financial records found.</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                {{ $financialImplementations->links() }}
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white">
                        <div class="small text-muted">
                            Use the “ZPC Planning Decision” button (top) to approve/reject.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif


    {{-- ======================= MODAL: ZPC–M&E Approval (View only) ======================= --}}

   {{-- ======================= MODAL: ZPC–M&E Approval (View only) ======================= --}}
<div wire:ignore class="modal fade" id="modalZpcMeApproval" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approval History (ZPC – M&E)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                @if(empty($zpcMeApprovals))
                    <div class="alert alert-light mb-0">No ZPC–M&E approval data found.</div>
                @else
                    {{-- Latest summary --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <div class="p-2 kpi-box">
                                <div class="small text-muted">Latest Status</div>
                                <div class="fw-bold">{{ $zpcMeApprovalLatest['status'] ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 kpi-box">
                                <div class="small text-muted">Reviewed At</div>
                                <div class="fw-bold">{{ $zpcMeApprovalLatest['reviewed_at'] ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 kpi-box">
                                <div class="small text-muted">Reviewed By</div>
                                <div class="fw-bold">{{ $zpcMeApprovalLatest['reviewed_by'] ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- History table --}}
                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-primary">
                            <tr>
                                <th style="width:70px;">Rev</th>
                                <th style="width:130px;">Status</th>
                                <th>Remark</th>
                                <th style="width:170px;">Submitted</th>
                                <th style="width:170px;">Reviewed</th>
                                <th style="width:150px;">Reviewed By</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($zpcMeApprovals as $a)
                                @php
                                    $s = $a['status'] ?? '';
                                    $cls = $s === 'APPROVED' ? 'bg-success'
                                         : ($s === 'REJECTED' ? 'bg-danger'
                                         : ($s === 'SUBMITTED' ? 'bg-warning text-dark' : 'bg-secondary'));
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $a['revision_no'] ?? '-' }}</td>
                                    <td><span class="badge {{ $cls }}">{{ $s ?: '-' }}</span></td>
                                    <td>{{ $a['remark'] ?? '-' }}</td>
                                    <td>{{ $a['submitted_at'] ?? '-' }}</td>
                                    <td>{{ $a['reviewed_at'] ?? '-' }}</td>
                                    <td>{{ $a['reviewed_by'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


    <div wire:ignore class="modal fade" id="zpcPlanDecisionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ZPC-ME Decision (Implementation Plan)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-light mb-3">
                    Please select decision and write a comment before submitting.
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Decision <span class="text-danger">*</span></label>
                        <select class="form-select @error('zpcDecision') is-invalid @enderror" wire:model="zpcDecision">
                            <option value="">-- Select --</option>
                            <option value="APPROVED">Approved</option>
                            <option value="REJECTED">Rejected</option>

                        </select>
                        @error('zpcDecision') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Comment <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('zpcComment') is-invalid @enderror"
                                  rows="4"
                                  wire:model="zpcComment"
                                  placeholder="Write decision comment..."></textarea>
                        @error('zpcComment') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>

                <button class="btn btn-success"
                        type="button"
                        wire:click="submitZpcPlanDecision"
                        wire:loading.attr="disabled"
                        wire:target="submitZpcPlanDecision">
                    <span wire:loading.remove wire:target="submitZpcPlanDecision">Submit Decision</span>
                    <span wire:loading wire:target="submitZpcPlanDecision">
                        <span class="spinner-border spinner-border-sm me-1"></span> Submitting...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>



    {{-- ======================= MODAL: ZPC Planning Decision (Approve/Reject) ======================= --}}
    <div wire:ignore class="modal fade" id="modalZpcPlanningDecision" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">ZPC – Planning Decision</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="border rounded p-3" style="background:#fbfdff;">
                        <div class="fw-bold mb-2">Officer Remark</div>
                        <textarea class="form-control" rows="3" wire:model="officer_remark"
                                  placeholder="Write comment before approve/reject (optional)"></textarea>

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
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button class="btn btn-outline-danger"
                                    wire:click="rejectRequest"
                                    wire:loading.attr="disabled"
                                    wire:target="rejectRequest">
                                <span wire:loading.remove wire:target="rejectRequest">Reject</span>
                                <span wire:loading wire:target="rejectRequest">
                                    <span class="spinner-border spinner-border-sm me-1"></span> Processing...
                                </span>
                            </button>

                            <button class="btn btn-success"
                                    wire:click="approveRequest"
                                    wire:loading.attr="disabled"
                                    wire:target="approveRequest">
                                <span wire:loading.remove wire:target="approveRequest">Approve</span>
                                <span wire:loading wire:target="approveRequest">
                                    <span class="spinner-border spinner-border-sm me-1"></span> Processing...
                                </span>
                            </button>
                        </div>

                        <div class="small text-muted mt-2">
                            Approve when documents + requested values match planned balances and saved lines.
                        </div>

                        <hr>

                        <div class="row g-2">
                            <label class="form-label">Remark <span class="required">*</span> <span class="text-muted">(From M&E office)</span></label>

                            <div class="col-md-4">
                                <div class="small text-muted">Latest Status</div>
                                <div class="fw-bold">{{ $planningDecisionLatest['status'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-muted">Decision Date</div>
                                <div class="fw-bold">{{ $planningDecisionLatest['date'] ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-muted">Last Remark</div>
                                <div class="fw-bold">{{ $planningDecisionLatest['remark'] ?? '-' }}</div>
                            </div>


                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    {{-- JS: open/close modals from Livewire --}}
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-modal', (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                const modal = new bootstrap.Modal(el);
                modal.show();
            });



            Livewire.on('close-modal', (id) => {
                const el = document.getElementById(id);
                if (!el) return;
                const instance = bootstrap.Modal.getInstance(el);
                if (instance) instance.hide();
            });

            Livewire.on('swal:success', (e) => {
                if (window.Swal) Swal.fire({icon:'success', title: e.title ?? 'Success', timer: 1600, showConfirmButton:false});
            });
            Livewire.on('swal:warning', (e) => {
                if (window.Swal) Swal.fire({icon:'warning', title: e.title ?? 'Warning'});
            });
        });
    </script>

    <script>
document.addEventListener('livewire:init', () => {
    const el = document.getElementById('zpcPlanDecisionModal');
    if (!el) return;

    const modal = new bootstrap.Modal(el);

    Livewire.on('show-zpc-plan-decision-modal', () => modal.show());
    Livewire.on('hide-zpc-plan-decision-modal', () => modal.hide());
});
</script>

</div>
