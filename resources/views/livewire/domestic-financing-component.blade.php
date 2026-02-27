<div class="m-2">
@push('styles')
<style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>
@endpush

    @php
        $orgName = 'Zanzibar Planning Commission'; // change label
        $reportTitle = 'Domestic Financing Disbursed - Project List';
        $logoPath = asset('assets/images/smzlogo.jpg'); // change logo path

    @endphp


    <div class="container-fluid">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-sm-6 p-0">
                    <h3>Manage Domestic Financing Disbursed</h3>
                </div>

                <div class="col-sm-6 p-0 text-end">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="printDomesticList()">
                        <i class="fa fa-print me-1"></i> Print List
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid default-dashboard">
        <div class="card">
            <div class="card-body">

                {{-- PRINT HEADER (only shows when printing) --}}
                <div id="printHeaderDomesticList" class="d-none print-only mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $logoPath }}" alt="Logo" style="height:60px;">
                        <div>
                            <div class="fw-bold" style="font-size:18px;">{{ $orgName }}</div>
                            <div class="text-muted">{{ $reportTitle }}</div>
                            <div class="text-muted small">Printed on: {{ now()->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                    <hr>
                </div>

                <div class="row mb-3 align-items-center no-print">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="search" wire:model.live="search_keyword"
                                   class="form-control form-control-sm"
                                   placeholder="Search by project name/code...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive custom-scrollbar">
                    <table id="domesticListTable" class="table table-bordered table-sm table-hover table-striped align-middle">
                        <thead class="table-light">
                        <tr class="text-capitalize">
                            <th style="width:55px;">SN</th>
                            <th>Project</th>
                            <th style="width:140px;">Project Code</th>
                            <th style="width:160px;">Last Disbursed Date</th>
                            <th style="width:170px;">Last Disbursed Amount (TZS)</th>
                            <th style="width:170px;">Total Disbursed (TZS)</th>
                            <th style="width:170px;">Balance (TZS)</th>

                            {{-- hide this column when printing --}}
                            <th class="no-print" style="width:140px;">Actions</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse ($projects as $project)
                            @php
                                $totalDisbursed = (float)($project->total_disbursed ?? 0);

                                $last = $project->domesticDisbursements->first();
                                $lastAmount = $last ? (float)$last->amount : 0;
                                $lastDate = $project->last_disbursed_date ? \Carbon\Carbon::parse($project->last_disbursed_date)->format('d-m-Y') : 'N/A';

                                $planned = (float) data_get($project, $plannedBudgetField, 0);
                                $balance = $planned - $totalDisbursed;
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $project->projectname ?? 'N/A' }}</td>
                                <td>{{ $project->project_code ?? 'N/A' }}</td>
                                <td>{{ $lastDate }}</td>
                                <td>{{ number_format($lastAmount, 2) }}</td>
                                <td>{{ number_format($totalDisbursed, 2) }}</td>
                                <td>
                                    <span class="badge {{ $balance < 0 ? 'bg-danger' : 'bg-success' }}">
                                        {{ number_format($balance, 2) }}
                                    </span>
                                </td>

                                <td class="text-end no-print">
                                    <div class="btn-group position-static">
                                        <button type="button"
                                                class="btn btn-sm btn-primary dropdown-toggle"
                                                data-bs-toggle="dropdown"
                                                data-bs-display="static"
                                                data-bs-boundary="window">
                                            <i class="fa fa-cogs me-1"></i> Actions
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end shadow">
                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('domestic-financing-report', $project->id) }}">
                                                    <i class="fa fa-eye me-2 text-info"></i> View Report
                                                </a>
                                            </li>

                                            @can('add disbursing')
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('disbursings', ['concept_note_id' => $project->id]) }}">
                                                        <i class="fa fa-plus-circle me-2 text-primary"></i> + Disbursement
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-danger text-center">No projects found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="no-print">
                        {{ $projects->links() }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* print helpers */
            .print-only { display:none; }
            @media print {
                .no-print, .no-print * { display: none !important; }
                .print-only { display:block !important; }
                body { background:#fff !important; }
                .card, .card-body { box-shadow:none !important; border:none !important; }
                .table { font-size: 12px; }
            }

            /* dropdown visibility overrides */
            .dropdown-menu{
                background:#fff !important;
                color:#212529 !important;
                border:1px solid rgba(0,0,0,.08) !important;
                min-width: 220px;
            }
            .dropdown-item{ color:#212529 !important; }
            .dropdown-item:hover,.dropdown-item:focus{
                background:#f4f6ff !important;
                color:#111827 !important;
            }
            .table-responsive{ overflow: visible !important; }
        </style>
    @endpush

    @push('scripts')
        <script>
            function printDomesticList(){
                // show print header
                document.getElementById('printHeaderDomesticList').classList.remove('d-none');
                window.print();
                // hide again after print
                setTimeout(() => {
                    document.getElementById('printHeaderDomesticList').classList.add('d-none');
                }, 300);
            }
        </script>
    @endpush
</div>
