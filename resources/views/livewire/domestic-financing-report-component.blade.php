<div class="m-2">
    @php
        $orgName = 'Zanzibar Planning Commission'; // change
        $logoPath = asset('assets/images/smzlogo.jpg'); // change
        $title = 'Domestic Financing Disbursement Report';
    @endphp

    <div class="container-fluid">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col">
                    <h3>{{ $title }}</h3>
                </div>
                <div class="col text-end no-print">
                    <a href="{{ route('domestic-financings') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back
                    </a>
                    <button class="btn btn-sm btn-primary" onclick="window.print()">
                        <i class="fa fa-print me-1"></i> Print Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- PRINT HEADER --}}
    <div class="container-fluid print-only mb-3">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $logoPath }}" alt="Logo" style="height:60px;">
            <div>
                <div class="fw-bold" style="font-size:18px;">{{ $orgName }}</div>
                <div class="text-muted">{{ $title }}</div>
                <div class="text-muted small">Printed on: {{ now()->format('d M Y, H:i') }}</div>
            </div>
        </div>
        <hr>
    </div>

    <div class="container-fluid default-dashboard">
        <div class="card">
            <div class="card-body">

                {{-- Project Summary --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="p-2 border rounded">
                            <div class="text-muted small">Project</div>
                            <div class="fw-semibold">{{ $project->projectname ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 border rounded">
                            <div class="text-muted small">Project Code</div>
                            <div class="fw-semibold">{{ $project->project_code ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-2 border rounded">
                            <div class="text-muted small">Total Released</div>
                            <div class="fw-semibold">{{ number_format($totalReleased, 2) }} TZS</div>
                        </div>
                    </div>
                </div>

                {{-- Disbursement Table --}}
                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-striped align-middle">
                        <thead class="table-light">
                        <tr class="text-capitalize">
                            <th style="width:55px;">SN</th>
                            <th style="width:130px;">Actual Date</th>
                            <th style="width:150px;">Installment</th>
                            <th style="width:160px;">Amount (TZS)</th>
                            <th style="width:120px;">% of Total</th>
                            <th style="width:140px;">Status</th>
                            <th>Certificate No</th>
                            <th>E-Office Ref</th>
                            <th style="width:140px;">Verification</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($disbursements as $i => $d)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $d->actual_date ? $d->actual_date->format('d-m-Y') : 'N/A' }}</td>
                                <td>{{ $d->installment_type ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format((float)$d->amount, 2) }}</td>
                                <td class="text-end">{{ $d->percent_of_total !== null ? number_format((float)$d->percent_of_total, 2) . '%' : 'N/A' }}</td>
                                <td>
                                    <span class="badge
                                        @if($d->disbursement_status === 'Released') bg-success
                                        @elseif($d->disbursement_status === 'Delayed') bg-warning
                                        @elseif($d->disbursement_status === 'Cancelled') bg-danger
                                        @else bg-secondary @endif">
                                        {{ $d->disbursement_status }}
                                    </span>
                                </td>
                                <td>{{ $d->certificate_number ?? '-' }}</td>
                                <td>{{ $d->eoffice_reference_number ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $d->verification_status === 'Verified' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $d->verification_status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-danger">No disbursement records found</td>
                            </tr>
                        @endforelse
                        </tbody>

                        @if($disbursements->count())
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total (All Records)</th>
                                    <th class="text-end">{{ number_format($totalAll, 2) }}</th>
                                    <th colspan="5"></th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .print-only { display:none; }
            @media print {
                .no-print, .no-print * { display:none !important; }
                .print-only { display:block !important; }
                body { background:#fff !important; }
                .card, .card-body { box-shadow:none !important; border:none !important; }
                .table { font-size: 12px; }
            }
        </style>
    @endpush
</div>
