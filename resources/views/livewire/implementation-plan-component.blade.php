<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3" style="margin-top:100px !important;">
        <div>
            <h3 class="mb-0">Implementation Plan</h3>
            <small class="text-muted">
                Concept Note # {{ $conceptNoteId }} — {{ $conceptNote->projectname ?? '' }}
            </small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-light">Back</a>

            {{-- ✅ FINISH --}}
            @if($canSubmit)
                <button class="btn btn-warning"
                        wire:click="finishPlan"
                        wire:loading.attr="disabled"
                        wire:target="finishPlan"
                        @if(in_array($planStatus, ['submitted','approved'], true)) disabled @endif
                >
                    <span wire:loading.remove wire:target="finishPlan">
                        {{ $planStatus==='finished' ? 'Finished' : 'Finish' }}
                    </span>
                    <span wire:loading wire:target="finishPlan">
                        <span class="spinner-border spinner-border-sm me-1"></span> Finishing...
                    </span>
                </button>
            @endif

            @if($canSubmit)
                <button class="btn btn-primary"
                        wire:click="submitPlan"
                        wire:loading.attr="disabled"
                        wire:target="submitPlan"
                        @if($planStatus==='submitted' || $planStatus==='approved') disabled @endif
                >
                    <span wire:loading.remove wire:target="submitPlan">
                        {{ $planStatus==='submitted' ? 'Submitted' : 'Submit to ZPC' }}
                    </span>
                    <span wire:loading wire:target="submitPlan">
                        <span class="spinner-border spinner-border-sm me-1"></span> Submitting...
                    </span>
                </button>
            @endif

            {{-- ✅ APPROVE ZPC-ME (Popup decision + comment) --}}

        </div>
    </div>

    <div class="row g-3">
        {{-- LEFT: Activities --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <strong>Proposal Activities</strong>
                    <div class="small text-muted">
                        Select an activity to load indicators + financial summary
                    </div>
                </div>

                <div class="card-body position-relative" style="max-height: 70vh; overflow:auto;">
                    {{-- Loading overlay --}}
                    <div class="position-absolute top-0 start-0 w-100 h-100"
                         style="background: rgba(255,255,255,.75); z-index: 10; display:none;"
                         wire:loading
                         wire:target="selectActivity">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center">
                                <div class="spinner-border" role="status"></div>
                                <div class="mt-2 fw-semibold">Loading activity...</div>
                            </div>
                        </div>
                    </div>

                    @forelse($activities as $outcome)
                        <div class="mb-3">
                            <div class="fw-bold mb-2">Outcome: {{ $outcome['outcome_name'] }}</div>

                            @foreach($outcome['outputs'] as $output)
                                <div class="ms-3 mb-2">
                                    <div class="fw-semibold">Output: {{ $output['output_name'] }}</div>

                                    <div class="ms-3">
                                        @foreach($output['activities'] as $act)
                                            <div class="d-flex gap-2 mb-2">
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary w-100 text-start
                                                        {{ (int)$selectedActivityId === (int)$act['activity_id'] ? 'active' : '' }}
                                                        {{ !empty($act['is_locked']) ? 'disabled' : '' }}"
                                                    @if(!empty($act['is_locked'])) disabled @endif
                                                    wire:click="selectActivity({{ $act['activity_id'] }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="selectActivity"
                                                >
                                                    <div class="d-flex justify-content-between">
                                                        <div>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <i class="fa fa-tasks me-1"></i>
                                                                <span>{{ $act['activity_name'] }}</span>

                                                                @if(!empty($act['control_action']))
                                                                    <span class="badge bg-warning text-dark">
                                                                        {{ $act['control_action'] }}
                                                                    </span>
                                                                @endif

                                                                @if(!empty($act['lock_type']) && $act['lock_type']==='AUTO_100')
                                                                    <span class="badge bg-success">Saved 100%</span>
                                                                @endif
                                                            </div>

                                                            {{-- ✅ Proposed dates + remaining days --}}
                                                            @if(!empty($act['proposal_start_date']) || !empty($act['proposal_end_date']))
                                                                <div class="small text-muted mt-1">
                                                                    <i class="fa fa-calendar me-1"></i>
                                                                    {{ $act['proposal_start_date'] ? \Carbon\Carbon::parse($act['proposal_start_date'])->format('Y-m-d') : '-' }}
                                                                    —
                                                                    {{ $act['proposal_end_date'] ? \Carbon\Carbon::parse($act['proposal_end_date'])->format('Y-m-d') : '-' }}

                                                                    @if(isset($act['remaining_days']) && $act['remaining_days'] !== null)
                                                                        @if($act['remaining_days'] < 0)
                                                                            <span class="badge bg-danger ms-2">
                                                                                Overdue {{ abs((int)$act['remaining_days']) }} days
                                                                            </span>
                                                                        @else
                                                                            <span class="badge bg-info text-dark ms-2">
                                                                                {{ (int)$act['remaining_days'] }} days remaining
                                                                            </span>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                            @endif

                                                            @if(!empty($act['control_reason']))
                                                                <div class="small text-muted mt-1">
                                                                    Reason: {{ $act['control_reason'] }}
                                                                </div>
                                                            @endif

                                                            @if(!empty($act['control_action']) && !empty($act['control_target']))
                                                                <div class="small text-muted">
                                                                    Target Activity ID: {{ $act['control_target'] }}
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <small class="text-muted text-end">
                                                            <span class="fw-semibold" style="color:blue;">
                                                                {{ number_format((float)$act['planning_amount'],2) }} {{ $act['currency'] }}
                                                            </span>
                                                            <br>
                                                            <span class="fw-semibold" style="color:blue;">
                                                                {{ number_format((float)($act['saved_percent'] ?? 0), 0) }}%
                                                                @if(!empty($act['is_locked']))
                                                                    <span class="text-success ms-1">
                                                                        <i class="fa fa-check-circle"></i>
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        </small>
                                                    </div>

                                                    @if(!empty($act['is_locked']) && empty($act['control_action']))
                                                        <div class="small text-success mt-1">
                                                            Fully planned (100%). Cannot select again.
                                                        </div>
                                                    @elseif(!empty($act['control_action']))
                                                        <div class="small text-warning mt-1">
                                                            Controlled: {{ $act['control_action'] }} (cannot plan here)
                                                        </div>
                                                    @endif
                                                </button>

                                                <div class="dropdown">
                                                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        <i class="fa fa-cog"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <button class="dropdown-item"
                                                                    type="button"
                                                                    wire:click="openLockModal({{ $act['activity_id'] }})">
                                                                <i class="fa fa-lock me-2"></i>Lock
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item"
                                                                    type="button"
                                                                    wire:click="openReallocateModal({{ $act['activity_id'] }})">
                                                                <i class="fa fa-random me-2"></i>Reallocate
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item"
                                                                    type="button"
                                                                    wire:click="openMergeModal({{ $act['activity_id'] }})">
                                                                <i class="fa fa-compress me-2"></i>Merge
                                                            </button>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item text-danger"
                                                                    type="button"
                                                                    wire:click="deactivateControl({{ $act['activity_id'] }})">
                                                                <i class="fa fa-unlock me-2"></i>Unlock / Remove control
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="text-muted">No proposal activities found for this concept note.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- RIGHT: Indicators + Finance + Form --}}
        <div class="col-lg-6">
            <div class="card mb-3">
                <div class="card-header">
                    <strong>Indicators & Implementation Planning</strong>
                    <div class="small text-muted">
                        1) Select Activity → 2) Select Indicator → 3) Enter Target + Amount → Add
                    </div>
                </div>

                <div class="card-body">
                    {{-- Finance summary --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <div class="p-2 border rounded bg-light">
                                <div class="small text-muted">Planned (Proposal)</div>
                                <div class="fw-bold" style="color:blue;">
                                    {{ number_format((float)$plannedAmount,2) }} {{ $plannedCurrency }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-2 border rounded bg-light">
                                <div class="small text-muted">Disbursed</div>
                                <div class="fw-bold" style="color:blue;">
                                    {{ number_format((float)$actualAmount,2) }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-2 border rounded bg-light">
                                <div class="small text-muted">Balance</div>
                                <div class="fw-bold" style="color:blue;">
                                    {{ number_format((float)$balanceAmount,2) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Form controls --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Currency <span class="text-danger">*</span></label>
                            <input class="form-control bg-light @error('implementationCurrency') is-invalid @enderror"
                                   type="text"
                                   wire:model="implementationCurrency"
                                   style="color:blue;"
                                   readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Financial Year <span class="text-danger">*</span></label>
                            <select class="form-select @error('financialYear') is-invalid @enderror" wire:model="financialYear">
                                @foreach($financialYears as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Frequency <span class="text-danger">*</span></label>
                            <select class="form-select @error('frequency') is-invalid @enderror" wire:model="frequency">
                                <option value="Quarterly">Quarterly</option>
                                <option value="Semi-Annual">Semi-Annual</option>
                                <option value="Annual">Annual</option>
                            </select>
                        </div>
                    </div>

                    {{-- ✅ Quarterly / Semi Annual period dropdown --}}
                    @if($frequency === 'Quarterly' || $frequency === 'Semi-Annual')
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ $frequency === 'Quarterly' ? 'Quarter' : 'Half-Year' }}
                                    <span class="text-danger">*</span>
                                </label>

                                <select class="form-select @error('period') is-invalid @enderror" wire:model="period">
                                    <option value="">-- Select --</option>
                                    @foreach($periodOptions as $opt)
                                        <option value="{{ $opt['code'] }}">
                                            {{ $opt['label'] }}
                                        </option>
                                    @endforeach
                                </select>

                                @if(!empty($selectedPeriodRange))
                                    <div class="form-text text-muted">
                                        Period: <strong>{{ $selectedPeriodRange['start'] }}</strong> to <strong>{{ $selectedPeriodRange['end'] }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Selected Indicator panel --}}
                    <div class="border rounded p-2 bg-light mb-3">
                        <div class="fw-semibold mb-1">Selected Indicator</div>

                        @if($selectedIndicatorMeta)
                            <div class="small text-muted">
                                <div><strong>{{ $selectedIndicatorMeta['indicator_name'] }}</strong></div>
                                <div>
                                    Baseline:
                                    <span class="fw-semibold">{{ $selectedIndicatorMeta['baseline_value'] ?? '-' }}</span>
                                    {{ $selectedIndicatorMeta['baseline_unit'] ?? '' }}
                                    |
                                    Target:
                                    <span class="fw-semibold">{{ $selectedIndicatorMeta['target_value'] ?? '-' }}</span>
                                    {{ $selectedIndicatorMeta['target_unit'] ?? '' }}
                                    |
                                    Year:
                                    <span class="fw-semibold">{{ $selectedIndicatorMeta['target_year'] ?? '-' }}</span>
                                </div>
                            </div>
                        @else
                            <div class="text-muted small">
                                Select an indicator from the list below to enable target + amount entry.
                            </div>
                        @endif
                    </div>

                    {{-- Amount + Target --}}
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Implementation Plan Amount <span class="text-danger">*</span></label>
                            <input class="form-control @error('implementationAmount') is-invalid @enderror"
                                   type="text"
                                   inputmode="decimal"
                                   wire:model.live="implementationAmountFormatted"
                                   placeholder="e.g 56,250,000.00"
                                   @if(!$selectedIndicatorId || !$selectedActivityId) disabled @endif
                            >
                            <div class="form-text text-muted">Must be ≤ Balance.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                {{ $frequency === 'Annual' ? 'Annual Implementation Target' : 'Implementation Target' }}
                                <span class="text-danger">*</span>
                            </label>
                            <input class="form-control @error('implementationTarget') is-invalid @enderror"
                                   type="number" step="0.01"
                                   wire:model.live="implementationTarget"
                                   placeholder="Target value"
                                   @if(!$selectedIndicatorId || !$selectedActivityId) disabled @endif
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Remarks</label>
                        <input class="form-control" type="text" wire:model="remarks" placeholder="Optional remarks"
                               @if(!$selectedIndicatorId || !$selectedActivityId) disabled @endif
                        >
                    </div>

                    {{-- Indicator list --}}
                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle">
                            <thead>
                            <tr>
                                <th>Indicator</th>
                                <th>Baseline</th>
                                <th>Target</th>
                                <th>Target Year</th>
                                <th class="text-end">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($indicatorTargets as $row)
                                <tr class="{{ (int)$selectedIndicatorId === (int)$row['indicator_id'] && (int)($selectedIndicatorTargetId ?? 0) === (int)($row['indicator_target_id'] ?? 0) ? 'table-primary' : '' }}">
                                    <td style="min-width:220px;">{{ $row['indicator_name'] }}</td>
                                    <td>{{ $row['baseline_value'] ?? '-' }} {{ $row['baseline_unit'] ?? '' }}</td>
                                    <td>{{ $row['target_value'] ?? '-' }} {{ $row['target_unit'] ?? '' }}</td>
                                    <td>{{ $row['target_year'] ?? '-' }}</td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary"
                                                type="button"
                                                wire:click="selectIndicator({{ $row['indicator_id'] }}, {{ $row['indicator_target_id'] ? $row['indicator_target_id'] : 'null' }})"
                                                @if(!$selectedActivityId) disabled @endif
                                        >
                                            Select
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted">No indicator targets found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Add --}}
                    <div class="d-flex justify-content-end mt-2">
                        <button class="btn btn-primary"
                                type="button"
                                wire:click="addPlanLine"
                                wire:loading.attr="disabled"
                                wire:target="addPlanLine"
                                @if(!$selectedActivityId || !$selectedIndicatorId) disabled @endif
                        >
                            <span wire:loading.remove wire:target="addPlanLine">Add</span>
                            <span wire:loading wire:target="addPlanLine">
                                <span class="spinner-border spinner-border-sm me-1"></span> Saving...
                            </span>
                        </button>
                    </div>

                    @if(!$selectedActivityId)
                        <div class="alert alert-light mt-3 mb-0">
                            <i class="fa fa-info-circle me-1"></i> Select an activity first.
                        </div>
                    @elseif(!$selectedIndicatorId)
                        <div class="alert alert-light mt-3 mb-0">
                            <i class="fa fa-info-circle me-1"></i> Select an indicator to enable target + amount.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- SAVED TABLE --}}
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <strong>Saved Annual Implementation Plan Lines</strong>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead>
                            <tr>
                                <th style="width:60px;">SN</th>
                                <th>Year</th>
                                <th>Frequency</th>
                                <th>Period</th>
                                <th>Activity</th>
                                <th>Indicator</th>
                                <th>Proposal Baseline</th>
                                <th>Proposal Target</th>
                                <th>Proposal Planned</th>
                                <th>Impl Target</th>
                                <th>Impl Amount</th>
                                <th>% of Balance</th>
                                <th>Remarks</th>
                                <th>Created</th>
                                <th style="width:120px;">Version</th>
                                <th style="width:110px;" class="text-end">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($savedLines as $index => $l)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $l['planned_year'] }}</td>
                                    <td>{{ $l['frequency'] }}</td>
                                    <td>{{ $l['period'] ?? '-' }}</td>
                                    <td>{{ $l['activity_name'] }}</td>
                                    <td>{{ $l['indicator_name'] }}</td>
                                    <td>{{ $l['proposal_baseline'] ?? '-' }}</td>
                                    <td>{{ $l['proposal_target'] ?? '-' }}</td>
                                    <td style="color:blue;" class="fw-semibold">
                                        {{ number_format((float)($l['proposal_planned_amount'] ?? 0),2) }}
                                        {{ $l['proposal_planned_currency'] ?? '' }}
                                    </td>
                                    <td>{{ $l['implementation_target'] }}</td>
                                    <td style="color:blue;" class="fw-semibold">
                                        {{ number_format((float)$l['implementation_amount'],2) }}
                                        {{ $l['implementation_currency'] }}
                                    </td>
                                    <td class="fw-semibold" style="color:blue;">
                                        {{ $l['impl_pct'] ?? 0 }}%
                                    </td>
                                    <td>{{ $l['remarks'] ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($l['created_at'])->format('Y-m-d H:i') }}</td>
                                    <td class="text-center">{{ $l['version_no'] ?? '-' }}</td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-danger"
                                                type="button"
                                                wire:click="confirmDelete({{ $l['id'] }})"
                                                wire:loading.attr="disabled"
                                                wire:target="confirmDelete">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="text-muted">No saved lines yet.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DELETE MODAL --}}
    <div wire:ignore class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this line? (If versioning enabled, it will be deactivated.)
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button"
                            class="btn btn-danger"
                            wire:click="deleteConfirmed"
                            wire:loading.attr="disabled"
                            wire:target="deleteConfirmed">
                        <span wire:loading.remove wire:target="deleteConfirmed">Delete</span>
                        <span wire:loading wire:target="deleteConfirmed">
                            <span class="spinner-border spinner-border-sm me-1"></span> Deleting...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- LOCK MODAL --}}
    <div wire:ignore class="modal fade" id="lockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Activity Control: <span class="text-primary">LOCK</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light">
                        <strong>LOCK</strong> blocks new planning on this activity.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Apply for Year</label>
                            <select class="form-select" wire:model="controlPlannedYear">
                                <option value="">All Years</option>
                                @foreach($financialYears as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Reason</label>
                            <textarea class="form-control" rows="3"
                                      wire:model="controlReason"
                                      placeholder="e.g. design change / not feasible / procurement delay"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary"
                            wire:click="applyLock"
                            wire:loading.attr="disabled"
                            wire:target="applyLock">
                        <span wire:loading.remove wire:target="applyLock">Apply Lock</span>
                        <span wire:loading wire:target="applyLock">
                            <span class="spinner-border spinner-border-sm me-1"></span> Saving...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- REALLOCATE MODAL --}}
    @php
        $mods = [
            'SMZ Central' => 'Zanzibar Government (SMZ Central)',
            'SMZ LGAs' => 'Zanzibar Government (SMZ LGAs)',
            'SMZ & Donor Loan' => 'Zanzibar Government & Donor (DP)-Loan',
            'SMZ & Donor Grant' => 'Zanzibar Government & Donor (DP)- Grant',
            'Donor Grant' => "Donors’ Funds (Grant)",
            'Donor Loan' => "Donors’ Funds (Loan)",
            'Investment' => 'Private Sector Investment',
            'PPP' => 'Public-Private Partnership (PPP)',
            'NGO' => 'Private Foundations (NGO)',
        ];
    @endphp

    <div wire:ignore class="modal fade" id="reallocateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Activity Control: <span class="text-primary">REALLOCATE</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-light">
                        <strong>REALLOCATE</strong>: plan on target activity.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Apply for Year</label>
                            <select class="form-select" wire:model="controlPlannedYear">
                                <option value="">All Years</option>
                                @foreach($financialYears as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Target Activity <span class="text-danger">*</span></label>
                            <select class="form-select" wire:model="controlTargetActivityId">
                                <option value="">-- Select target --</option>
                                @foreach($activities as $outcome)
                                    @foreach($outcome['outputs'] as $output)
                                        @foreach($output['activities'] as $a)
                                            <option value="{{ $a['activity_id'] }}">{{ $a['activity_name'] }}</option>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Financial Modality</label>
                            <div class="border rounded p-2">
                                <div class="row g-2">
                                    @foreach($mods as $k => $label)
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="reallocate_modality"
                                                       value="{{ $k }}"
                                                       wire:model="controlFinancingModality"
                                                       id="realloc_mod_{{ md5($k) }}">
                                                <label class="form-check-label" for="realloc_mod_{{ md5($k) }}">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="form-text text-muted mt-1">Choose only one modality.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sponsor / Donor (optional)</label>
                            <select class="form-select" wire:model="controlSponsorId">
                                <option value="">-- Select sponsor --</option>
                                @foreach($sponsors as $sp)
                                    <option value="{{ $sp['id'] }}">{{ $sp['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Reason</label>
                            <textarea class="form-control" rows="3"
                                      wire:model="controlReason"
                                      placeholder="e.g. funding shifted / donor request / scope change"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary"
                            wire:click="applyReallocate"
                            wire:loading.attr="disabled"
                            wire:target="applyReallocate">
                        <span wire:loading.remove wire:target="applyReallocate">Apply Reallocation</span>
                        <span wire:loading wire:target="applyReallocate">
                            <span class="spinner-border spinner-border-sm me-1"></span> Saving...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MERGE MODAL --}}
    <div wire:ignore class="modal fade" id="mergeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Activity Control: <span class="text-primary">MERGE</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-light">
                        <strong>MERGE</strong>: move lines to target (history kept) and lock source.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Apply for Year</label>
                            <select class="form-select" wire:model="controlPlannedYear">
                                <option value="">All Years</option>
                                @foreach($financialYears as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Target Activity <span class="text-danger">*</span></label>
                            <select class="form-select" wire:model="controlTargetActivityId">
                                <option value="">-- Select target --</option>
                                @foreach($activities as $outcome)
                                    @foreach($outcome['outputs'] as $output)
                                        @foreach($output['activities'] as $a)
                                            <option value="{{ $a['activity_id'] }}">{{ $a['activity_name'] }}</option>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Financial Modality</label>
                            <div class="border rounded p-2">
                                <div class="row g-2">
                                    @foreach($mods as $k => $label)
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="radio"
                                                       name="merge_modality"
                                                       value="{{ $k }}"
                                                       wire:model="controlFinancingModality"
                                                       id="merge_mod_{{ md5($k) }}">
                                                <label class="form-check-label" for="merge_mod_{{ md5($k) }}">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="form-text text-muted mt-1">Choose only one modality.</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sponsor / Donor (optional)</label>
                            <select class="form-select" wire:model="controlSponsorId">
                                <option value="">-- Select sponsor --</option>
                                @foreach($sponsors as $sp)
                                    <option value="{{ $sp['id'] }}">{{ $sp['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Reason</label>
                            <textarea class="form-control" rows="3"
                                      wire:model="controlReason"
                                      placeholder="e.g. overlapping activities / consolidate funding / simplify reporting"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary"
                            wire:click="applyMerge"
                            wire:loading.attr="disabled"
                            wire:target="applyMerge">
                        <span wire:loading.remove wire:target="applyMerge">Apply Merge</span>
                        <span wire:loading wire:target="applyMerge">
                            <span class="spinner-border spinner-border-sm me-1"></span> Saving...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ ZPC-ME DECISION MODAL --}}

    {{-- ✅ BOOTSTRAP MODAL EVENTS --}}
    <script>
        document.addEventListener('livewire:init', () => {

            const bindModal = (id, showEvent, hideEvent) => {
                const el = document.getElementById(id);
                if (!el) return;
                const modal = new bootstrap.Modal(el);
                Livewire.on(showEvent, () => modal.show());
                Livewire.on(hideEvent, () => modal.hide());
            };

            bindModal('deleteModal', 'show-delete-modal', 'hide-delete-modal');
            bindModal('lockModal', 'show-lock-modal', 'hide-lock-modal');
            bindModal('reallocateModal', 'show-reallocate-modal', 'hide-reallocate-modal');
            bindModal('mergeModal', 'show-merge-modal', 'hide-merge-modal');

        });
    </script>
</div>
