<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">NGO Projects</h5>
                <small class="text-muted">Private Foundations (NGO)</small>
            </div>

            <input type="text" class="form-control" style="width:280px"
                   placeholder="Search project name / code / ID..."
                   wire:model.live="search">
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width:90px">ID</th>
                            <th>Project Name</th>
                            <th style="width:170px">Project Code</th>
                            <th style="width:170px">Modality</th>
                            <th style="width:180px">Total Cost</th>
                            <th style="width:160px">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            @php $fa = $r->financeArrangement; @endphp
                            <tr>
                                <td>#{{ $r->id }}</td>
                                <td>{{ $r->projectname ?? '-' }}</td>
                                <td>{{ $r->project_code ?? '-' }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $fa->financing_modality ?? 'NGO' }}</span></td>
                                <td>
                                    {{ number_format((float)($fa->total_project_cost ?? 0), 2) }}
                                    <small class="text-muted">{{ $fa->currency_type ?? '' }}</small>
                                </td>
                                <td>{{ optional($r->created_at)->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No NGO projects found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $rows->links() }}
            </div>
        </div>
    </div>
</div>
