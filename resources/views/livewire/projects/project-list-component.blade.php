<div x-data="data()" class="m-2">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>Project list</h3>
                </div>
                <div class="col-sm-6 p-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="/">
                                <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Project</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    @php
        use Carbon\Carbon;

        $today = Carbon::today();

        // Selected FY from Livewire
        $fyStart = Carbon::create((int)$fy_start_year, 7, 1);
        $fyEnd   = $fyStart->copy()->addYear()->subDay(); // 30 Jun next year

        $fyTotalDays  = $fyStart->diffInDays($fyEnd) + 1;
        $fyDaysPassed = $fyStart->gt($today) ? 0 : min($fyTotalDays, $fyStart->diffInDays($today) + 1);
        $fyDaysLeft   = max(0, $today->diffInDays($fyEnd)); // remaining after today

        $fyPct = $fyTotalDays > 0 ? round(($fyDaysPassed / $fyTotalDays) * 100) : 0;

        $fyBar = 'bg-success';
        if ($fyDaysLeft <= 90) $fyBar = 'bg-warning';
        if ($fyDaysLeft <= 30) $fyBar = 'bg-danger';
    @endphp

    <div class="container-fluid default-dashboard">
        <div class="card">
            <div class="card-body">

                {{-- TOP CONTROLS (outside table) --}}
                <div class="row g-2 align-items-end mb-3">

                    <div class="col-md-5">
                        <label class="form-label mb-1 fw-semibold">Financial Year</label>
                        <select class="form-select form-select-sm" wire:model.live="fy_start_year">
                            @foreach($this->fyOptions as $y)
                                <option value="{{ $y }}">
                                    FY: 01 Jul {{ $y }} - 30 Jun {{ $y + 1 }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-7">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="fw-semibold">
                                FY: {{ $fyStart->format('d M Y') }} - {{ $fyEnd->format('d M Y') }}
                            </div>
                            <div class="badge bg-primary">
                                {{ $fyDaysLeft }} days left
                            </div>
                        </div>

                        <div class="progress" style="height:10px;">
                            <div class="progress-bar {{ $fyBar }}"
                                 role="progressbar"
                                 style="width: {{ $fyPct }}%;"
                                 aria-valuenow="{{ $fyPct }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100"></div>
                        </div>

                        <div class="d-flex justify-content-between small text-muted mt-1">
                            <span>{{ $fyPct }}% FY passed</span>
                            <span>{{ $fyTotalDays }} days total</span>
                        </div>
                        <div class="small text-muted mt-1">
                            Showing projects active within selected FY ({{ $fyStart->format('d M Y') }} - {{ $fyEnd->format('d M Y') }})
                        </div>

                    </div>

                    <div class="col-12">
                        <div class="input-group mt-2">
                            <input type="search" wire:model.live="search_keyword"
                                   class="form-control form-control-sm"
                                   placeholder="Search projects...">
                        </div>
                    </div>
                </div>

                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr class="text-capitalize">
                                <th style="width:55px;">SN</th>
                                <th>Project Name</th>
                                <th>Project Code</th>
                                <th style="width:120px;">Start Date</th>
                                <th style="width:120px;">End Date</th>
                                <th style="width:140px;">Sector</th>
                                <th style="width:120px;">Status</th>

                                {{-- NEW: Project progress based on start/end --}}
                                <th style="width:280px;">Project Timeline</th>

                                <th style="width:220px;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse ($projects as $project)
                            @php
                                // ===== Status default Ongoing =====
                                $status_map = [
                                    0 => ['label' => 'Draft', 'badge' => 'secondary'],
                                    1 => ['label' => 'Submitted', 'badge' => 'info'],
                                    2 => ['label' => 'Approved', 'badge' => 'success'],
                                    3 => ['label' => 'Rejected', 'badge' => 'danger'],
                                ];

                                if (!isset($project->process_status) || !array_key_exists($project->process_status, $status_map)) {
                                    $status = ['label' => 'Ongoing', 'badge' => 'primary'];
                                } else {
                                    $status = $status_map[$project->process_status];
                                }

                                // ===== Project timeline progress =====
                                $ps = $project->startdate ? Carbon::parse($project->startdate)->startOfDay() : null;
                                $pe = $project->enddate   ? Carbon::parse($project->enddate)->startOfDay()   : null;

                                $projPct = null;
                                $projLabelLeft = 'N/A';
                                $projLabelRight = '';
                                $projBarClass = 'bg-secondary';

                                if ($ps && $pe && $pe->gte($ps)) {
                                    $total = $ps->diffInDays($pe) + 1;

                                    if ($today->lt($ps)) {
                                        $passed = 0;
                                        $left = $today->diffInDays($pe);
                                        $projPct = 0;
                                        $projLabelLeft = 'Not started';
                                        $projLabelRight = $left . ' days to end';
                                        $projBarClass = 'bg-info';
                                    } elseif ($today->gt($pe)) {
                                        $passed = $total;
                                        $projPct = 100;
                                        $projLabelLeft = 'Completed';
                                        $projLabelRight = '0 days left';
                                        $projBarClass = 'bg-success';
                                    } else {
                                        $passed = $ps->diffInDays($today) + 1;
                                        $left = $today->diffInDays($pe);
                                        $projPct = round(($passed / $total) * 100);
                                        $projLabelLeft = $left . ' days left';
                                        $projLabelRight = $total . ' days total';

                                        $projBarClass = 'bg-success';
                                        if ($left <= 90) $projBarClass = 'bg-warning';
                                        if ($left <= 30) $projBarClass = 'bg-danger';
                                    }
                                }
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $project->projectname ?? 'N/A' }}</td>
                                <td>{{ $project->project_code ?? 'N/A' }}</td>
                                <td>{{ $project->startdate ? $project->startdate->format('d-m-Y') : 'N/A' }}</td>
                                <td>{{ $project->enddate ? $project->enddate->format('d-m-Y') : 'N/A' }}</td>
                                <td>{{ $project->sector->name ?? 'N/A' }}</td>

                                <td>
                                    <span class="badge bg-{{ $status['badge'] }}">{{ $status['label'] }}</span>
                                </td>

                                {{-- Project Timeline Column --}}
                                <td>
                                    @if(is_null($projPct))
                                        <span class="text-muted small">Start/End date not set</span>
                                    @else
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-muted">{{ $projLabelLeft }}</span>
                                            <span class="fw-semibold text-muted">{{ $projLabelRight }}</span>
                                        </div>

                                        <div class="progress" style="height:10px;">
                                            <div class="progress-bar {{ $projBarClass }}"
                                                 role="progressbar"
                                                 style="width: {{ $projPct }}%;"
                                                 aria-valuenow="{{ $projPct }}"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100"></div>
                                        </div>

                                        <div class="d-flex justify-content-between small text-muted mt-1">
                                            <span>{{ $projPct }}% done</span>
                                            <span>{{ 100 - $projPct }}% remaining</span>
                                        </div>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="btn-group position-static">
                                        <button type="button"
                                                class="btn btn-sm btn-primary dropdown-toggle"
                                                data-bs-toggle="dropdown"
                                                data-bs-display="static"
                                                data-bs-boundary="window">
                                            <i class="fa fa-cogs me-1"></i> Actions
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end shadow z-dropdown">
                                            <li class="dropdown-header text-uppercase small text-muted">View Options</li>

                                            <li>
                                                <a class="dropdown-item" href="{{ route('proposal-form-view', $project->id) }}">
                                                    <i class="fa fa-eye me-2 text-info"></i> View
                                                </a>
                                            </li>

                                            <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <a class="dropdown-item" href="{{ route('transfer-project', $project->id) }}">
                                                    <i class="fa fa-tasks me-2 text-primary"></i> Transfer
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item" href="{{ route('request-extension', $project->id) }}">
                                                    <i class="fa fa-plus-circle me-2 text-primary"></i> Request Extension
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item" href="{{ route('manage-extension', $project->id) }}">
                                                    <i class="fa fa-tasks me-2 text-primary"></i> Manage Extension
                                                </a>
                                            </li>

                                            @can('initiate concept note')
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('request-implementations', ['id' => $project->id]) }}">
                                                        <i class="fa fa-tasks me-2 text-primary"></i> Request Financing
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-danger">No projects found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    {{ $projects->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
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
    .dropdown-header{
        color:#6c757d !important;
        font-weight:700;
        letter-spacing:.04em;
    }
    .dropdown-divider{ border-top-color: rgba(0,0,0,.08) !important; }
    .z-dropdown{ z-index:9999 !important; }
    .table-responsive{ overflow: visible !important; }
    .progress{ background:#eef2ff; }
</style>
@endpush
