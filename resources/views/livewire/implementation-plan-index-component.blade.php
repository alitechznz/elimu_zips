<div class="container-fluid" style="margin-top:100px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Implementation Plans</h3>
            <small class="text-muted">
                Concept Note #{{ $conceptNoteId }} — {{ $conceptNote->projectname ?? '' }}
            </small>
        </div>

        <a href="{{ url()->previous() }}" class="btn btn-light">Back</a>
    </div>

    @if($canCreate)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Financial Year</label>
                        <select class="form-select" wire:model="newPlanYear">
                            @foreach($financialYears as $y)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary" wire:click="createNewDraft">
                            + Add New Draft Plan
                        </button>
                        <div class="small text-muted mt-1">
                            You can submit multiple plans for different years (or revisions).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <strong>All Plans</strong>
            <div class="small text-muted">Draft can edit. Submitted/Approved are view-only.</div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Financial Year</th>
                            <th>Revision</th>
                            <th>Status</th>
                            <th>Lines</th>
                            <th>Created</th>
                            <th>Submitted</th>
                            <th>Approved</th>
                            <th class="text-end" style="width:160px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($plans as $i => $p)
                        @php
                            $badge = match($p['status']) {
                                'submitted' => 'bg-primary',
                                'approved'  => 'bg-success',
                                default     => 'bg-warning text-dark',
                            };
                        @endphp
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td class="fw-semibold">{{ $p['financial_year'] }}</td>
                            <td>R{{ $p['revision_no'] }}</td>
                            <td><span class="badge {{ $badge }}">{{ strtoupper($p['status']) }}</span></td>
                            <td>{{ $p['lines_count'] }}</td>
                            <td>{{ $p['created_at'] ? \Carbon\Carbon::parse($p['created_at'])->format('Y-m-d') : '-' }}</td>
                            <td>{{ $p['submitted_at'] ? \Carbon\Carbon::parse($p['submitted_at'])->format('Y-m-d') : '-' }}</td>
                            <td>{{ $p['approved_at'] ? \Carbon\Carbon::parse($p['approved_at'])->format('Y-m-d') : '-' }}</td>

                            <td class="text-end">
                                @if($p['status'] === 'draft')
                                    <a class="btn btn-sm btn-outline-primary"
                                       href="{{ route('impl.plan.edit', $p['id']) }}">
                                        Edit
                                    </a>
                                @else
                                    <a class="btn btn-sm btn-outline-secondary"
                                       href="{{ route('impl.plan.view', $p['id']) }}">
                                        View
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-muted">No plans created yet.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
