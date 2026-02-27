<div class="m-2">
    <style>
        .locked-row { opacity: .55; }
        .stat-pill { border:1px solid rgba(0,0,0,.08); border-radius:10px; padding:.6rem .8rem; background:#fff; }
        .stat-label { font-size:.78rem; color:#6b7280; }
        .stat-value { font-weight:700; }
        .card-soft { border:1px solid rgba(0,0,0,.06); box-shadow:0 2px 10px rgba(0,0,0,.04); }
        .table thead th { white-space: nowrap; }
        .money { font-variant-numeric: tabular-nums; }
        @media print{
            .no-print{ display:none !important; }
            .card, .card-body { box-shadow:none !important; border: none !important; }
        }
    </style>

    <div class="container-fluid">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="mb-0">Disbursement by Activity</h3>
                    <div class="text-muted small">
                        <span class="fw-semibold">{{ $projectName }}</span>
                        <span class="mx-2">|</span>
                        Code: <span class="fw-semibold">{{ $projectCode }}</span>
                    </div>
                </div>
                <div class="col-auto no-print">
                    <a href="{{ route('domestic-financings') }}" class="btn btn-sm btn-primary">
                        <span class="fa fa-step-backward me-2"></span> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    <div class="container-fluid">
        @if (session()->has('message'))
            <div class="alert alert-success py-2 no-print">{{ session('message') }}</div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger py-2 no-print">{{ session('error') }}</div>
        @endif
    </div>

    <div class="container-fluid default-dashboard">
        <div class="row g-3">

            {{-- LEFT: Activities table --}}
            <div class="col-lg-7">
                <div class="card card-soft">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="fw-semibold">Activities (Implementation Plan Lines)</div>
                            <div class="no-print" style="max-width:260px;">
                                <input type="search"
                                       class="form-control form-control-sm"
                                       wire:model.live="search_activity"
                                       placeholder="Search activity...">
                            </div>
                        </div>

                        <div class="table-responsive custom-scrollbar">
                            <table class="table table-bordered table-sm table-hover table-striped align-middle">
                                <thead class="table-light">
                                <tr class="text-capitalize">
                                    <th style="width:55px;">SN</th>
                                    <th>Activity / Line</th>
                                    <th style="width:130px;">Requested</th>
                                    <th style="width:130px;">Disbursed</th>
                                    <th style="width:130px;">Balance</th>
                                    <th style="width:120px;" class="no-print">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($activities as $line)
                                    @php
                                        $requested = (float)($line->implementation_amount ?? 0);
                                        $disbursed = (float)($disbursedMap[$line->id] ?? 0);
                                        $balance = max(0, $requested - $disbursed);

                                        $locked = $requested <= 0;
                                    @endphp
                                    <tr class="{{ $locked ? 'locked-row' : '' }}">
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{-- If you have activity name via relation, replace this line --}}
                                                Line #{{ $line->id }}
                                            </div>
                                            <div class="text-muted small">
                                                Year: {{ $line->planned_year ?? 'N/A' }} |
                                                Period: {{ $line->period ?? 'N/A' }}
                                            </div>
                                        </td>

                                        <td class="text-end money">{{ number_format($requested, 2) }}</td>
                                        <td class="text-end money">{{ number_format($disbursed, 2) }}</td>

                                        <td class="text-end">
                                            <span class="badge {{ $balance > 0 ? 'bg-success' : 'bg-secondary' }}">
                                                {{ number_format($balance, 2) }}
                                            </span>
                                        </td>

                                        <td class="text-end no-print">
                                            @if($locked)
                                                <button class="btn btn-sm btn-outline-secondary" disabled title="Not requested">
                                                    <i class="fa fa-lock me-1"></i> Locked
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-primary"
                                                        wire:click="selectLine({{ $line->id }})">
                                                    <i class="fa fa-hand-pointer me-1"></i> Select
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">No activities found</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $activities->links() }}
                    </div>
                </div>
            </div>

            {{-- RIGHT: Disbursement form --}}
            <div class="col-lg-5">
                <div class="card card-soft">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="fw-semibold">Disbursement Form</div>
                            <button class="btn btn-sm btn-outline-secondary no-print" onclick="window.print()">
                                <i class="fa fa-print me-1"></i> Print
                            </button>
                        </div>

                        @if(!$selected_line_id)
                            <div class="alert alert-info py-2 mb-3">
                                Select an activity line from the left to disburse.
                            </div>
                        @else
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <div class="stat-pill">
                                        <div class="stat-label">Requested</div>
                                        <div class="stat-value money">{{ number_format($selected_requested, 2) }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-pill">
                                        <div class="stat-label">Disbursed</div>
                                        <div class="stat-value money">{{ number_format($selected_disbursed, 2) }}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-pill">
                                        <div class="stat-label">Balance</div>
                                        <div class="stat-value money">{{ number_format($selected_balance, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label mb-1">Actual Date <span class="text-danger">*</span></label>
                                <input type="date" wire:model="actual_date"
                                       class="form-control form-control-sm @error('actual_date') is-invalid @enderror">
                                @error('actual_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">Installment <span class="text-danger">*</span></label>
                                <select wire:model="installment_type"
                                        class="form-select form-select-sm @error('installment_type') is-invalid @enderror">
                                    <option value="">--select--</option>
                                    <option value="1st Installment">1st Installment</option>
                                    <option value="2nd Installment">2nd Installment</option>
                                    <option value="3rd Installment">3rd Installment</option>
                                    <option value="4th Installment">4th Installment</option>
                                    <option value="5th Installment">5th Installment</option>
                                </select>
                                @error('installment_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">Amount <span class="text-danger">*</span></label>
                                <input type="text" wire:model="amount"
                                       class="form-control form-control-sm @error('amount') is-invalid @enderror"
                                       placeholder="e.g 1,000,000">
                                @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">% of Total</label>
                                <input type="number" wire:model="percent_of_total"
                                       class="form-control form-control-sm @error('percent_of_total') is-invalid @enderror"
                                       placeholder="0 - 100">
                                @error('percent_of_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">Status <span class="text-danger">*</span></label>
                                <select wire:model="disbursement_status"
                                        class="form-select form-select-sm @error('disbursement_status') is-invalid @enderror">
                                    <option value="Pending">Pending</option>
                                    <option value="Released">Released</option>
                                    <option value="Delayed">Delayed</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>
                                @error('disbursement_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">Verification <span class="text-danger">*</span></label>
                                <select wire:model="verification_status"
                                        class="form-select form-select-sm @error('verification_status') is-invalid @enderror">
                                    <option value="Not Verified">Not Verified</option>
                                    <option value="Verified">Verified</option>
                                </select>
                                @error('verification_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">Certificate No</label>
                                <input type="text" wire:model="certificate_number"
                                       class="form-control form-control-sm @error('certificate_number') is-invalid @enderror">
                                @error('certificate_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label mb-1">E-Office Ref No</label>
                                <input type="text" wire:model="eoffice_reference_number"
                                       class="form-control form-control-sm @error('eoffice_reference_number') is-invalid @enderror">
                                @error('eoffice_reference_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label mb-1">Disbursement Condition</label>
                                <input type="text" wire:model="disbursement_condition"
                                       class="form-control form-control-sm @error('disbursement_condition') is-invalid @enderror">
                                @error('disbursement_condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label mb-1">Remarks</label>
                                <textarea wire:model="remarks" rows="2"
                                          class="form-control form-control-sm @error('remarks') is-invalid @enderror"></textarea>
                                @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12 d-flex justify-content-end mt-2 no-print">
                                <button class="btn btn-success"
                                        wire:click.prevent="storeDisbursement"
                                        {{ !$selected_line_id ? 'disabled' : '' }}>
                                    <i class="fa fa-save me-1"></i> Save Disbursement
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Bottom: Disbursement records list --}}
            <div class="col-12">
                <div class="card card-soft">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Disbursement Records (Project)</div>

                        <div class="table-responsive custom-scrollbar">
                            <table class="table table-bordered table-sm table-hover table-striped align-middle">
                                <thead class="table-light">
                                <tr class="text-capitalize">
                                    <th style="width:55px;">SN</th>
                                    <th style="width:110px;">Date</th>
                                    <th style="width:130px;">Installment</th>
                                    <th>Activity Line</th>
                                    <th style="width:140px;">Amount</th>
                                    <th style="width:120px;">Status</th>
                                    <th style="width:140px;">Verification</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($records as $r)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $r->actual_date ? \Carbon\Carbon::parse($r->actual_date)->format('d-m-Y') : 'N/A' }}</td>
                                        <td>{{ $r->installment_type ?? 'N/A' }}</td>
                                        <td>Line #{{ $r->implementation_plan_line_id ?? 'N/A' }}</td>
                                        <td class="text-end money">{{ number_format((float)$r->amount, 2) }}</td>
                                        <td>
                                            <span class="badge
                                                {{ $r->disbursement_status === 'Released' ? 'bg-success' :
                                                   ($r->disbursement_status === 'Pending' ? 'bg-warning' :
                                                   ($r->disbursement_status === 'Delayed' ? 'bg-danger' : 'bg-secondary')) }}">
                                                {{ $r->disbursement_status }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $r->verification_status === 'Verified' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $r->verification_status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-danger">No disbursement records found</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $records->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
