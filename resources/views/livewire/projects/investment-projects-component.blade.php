<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h5 class="mb-0">Investment Projects</h5>
                <small class="text-muted">Private Sector Investment</small>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <small class="text-muted">Show</small>
                    <select class="form-select form-select-sm" style="width:90px" wire:model.live="perPage">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>

                <input type="text" class="form-control" style="width:320px"
                       placeholder="Search project name / code..."
                       wire:model.live="search">
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-2">
                    <thead>
                        <tr>
                            <th style="width:80px">SN</th>
                            <th>Project Name</th>
                            <th style="width:180px">Project Code</th>
                            <th style="width:150px">Stage</th>
                            <th style="width:140px">Modality</th>
                            <th style="width:180px">Total Cost</th>
                            <th style="width:150px">Created</th>
                            <th style="width:120px" class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rows as $r)
                            @php
                                $fa = $r->financeArrangement;
                                $stage = $r->type ?? '-'; // expects "Proposal Note" etc
                                $isConceptNote = strtolower(trim($stage)) !== 'proposal note';
                                // if it is NOT proposal note, treat as concept note (adjust if you have exact values)

                                $viewUrl = $isConceptNote
                                    ? url('/v1/concept-note-view/' . $r->id)
                                    : url('/v1/proposal-view/' . $r->id); // change this if your proposal route differs
                            @endphp

                            <tr>
                                {{-- SN (not DB ID) --}}
                                <td class="text-muted">
                                    {{ ($rows->firstItem() ?? 1) + $loop->index }}
                                </td>

                                <td>{{ $r->projectname ?? '-' }}</td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $r->project_code ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge {{ $isConceptNote ? 'bg-secondary' : 'bg-primary' }}">
                                        {{ $stage }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $fa->financing_modality ?? 'Investment' }}
                                    </span>
                                </td>

                                <td>
                                    {{ number_format((float)($fa->total_project_cost ?? 0), 2) }}
                                    <small class="text-muted">{{ $fa->currency_type ?? '' }}</small>
                                </td>

                                <td>{{ optional($r->created_at)->format('d M Y') }}</td>

                                <td class="text-end">
                                    <a href="{{ $viewUrl }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No Investment projects found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer pagination info + links --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
                <div class="text-muted small">
                    @if($rows->total() > 0)
                        Showing {{ $rows->firstItem() }} to {{ $rows->lastItem() }} of {{ $rows->total() }} records
                    @else
                        Showing 0 records
                    @endif
                </div>

                <div>
                    {{ $rows->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
