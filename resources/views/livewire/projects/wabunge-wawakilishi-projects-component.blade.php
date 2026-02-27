<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Wabunge & Wawakilishi Projects</h5>
                <small class="text-muted">Managed manually (not from Concept Notes)</small>
            </div>

            <div class="d-flex gap-2">
                <input type="text" class="form-control" style="width:260px"
                       placeholder="Search title, constituency or ID..."
                       wire:model.live="search">
                <button class="btn btn-primary" wire:click="openCreate">
                    + Add Project
                </button>
            </div>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width:90px">ID</th>
                            <th style="width:130px">Type</th>
                            <th>Project Title</th>
                            <th style="width:200px">Constituency</th>
                            <th style="width:150px">Amount</th>
                            <th style="width:140px">Status</th>
                            <th style="width:180px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td>#{{ $r->id }}</td>
                                <td>
                                    <span class="badge {{ $r->member_type==='MBUNGE' ? 'bg-secondary' : 'bg-dark' }}">
                                        {{ $r->member_type }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $r->project_title }}</div>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($r->description, 80) }}</small>
                                </td>
                                <td>{{ $r->constituency ?? '-' }}</td>
                                <td>
                                    {{ number_format((float)($r->amount ?? 0), 2) }}
                                    <small class="text-muted">{{ $r->currency }}</small>
                                </td>
                                <td>
                                    @php
                                        $badge = match($r->status) {
                                            'Draft' => 'bg-light text-dark',
                                            'Submitted' => 'bg-info',
                                            'Approved' => 'bg-primary',
                                            'Ongoing' => 'bg-warning text-dark',
                                            'Completed' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ $r->status }}</span>
                                </td>
                                <td class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary" wire:click="openEdit({{ $r->id }})">
                                        Edit
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" wire:click="confirmDelete({{ $r->id }})">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No records found.</td>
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

    {{-- Create/Edit Modal --}}
    <div wire:ignore.self class="modal fade" id="mpModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modalTitle }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Member Type</label>
                            <select class="form-select @error('member_type') is-invalid @enderror" wire:model.defer="member_type">
                                <option value="MBUNGE">MBUNGE</option>
                                <option value="WAKILISHI">WAKILISHI</option>
                            </select>
                            @error('member_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Project Title</label>
                            <input type="text" class="form-control @error('project_title') is-invalid @enderror"
                                   wire:model.defer="project_title">
                            @error('project_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Constituency</label>
                            <input type="text" class="form-control @error('constituency') is-invalid @enderror"
                                   wire:model.defer="constituency">
                            @error('constituency') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                   wire:model.defer="amount">
                            @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Currency</label>
                            <input type="text" class="form-control @error('currency') is-invalid @enderror"
                                   wire:model.defer="currency">
                            @error('currency') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" wire:model.defer="status">
                                <option value="Draft">Draft</option>
                                <option value="Submitted">Submitted</option>
                                <option value="Approved">Approved</option>
                                <option value="Ongoing">Ongoing</option>
                                <option value="Completed">Completed</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" rows="3"
                                      wire:model.defer="description"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" wire:click="save">Save</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div wire:ignore.self class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this project?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" wire:click="delete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal JS hooks --}}
    <script>
        document.addEventListener('livewire:navigated', () => initMpModals());
        document.addEventListener('DOMContentLoaded', () => initMpModals());

        function initMpModals(){
            window.addEventListener('open-mp-modal', () => {
                const m = new bootstrap.Modal(document.getElementById('mpModal'));
                m.show();
            });
            window.addEventListener('close-mp-modal', () => {
                const el = document.getElementById('mpModal');
                const m = bootstrap.Modal.getInstance(el);
                if(m) m.hide();
            });

            window.addEventListener('open-delete-modal', () => {
                const m = new bootstrap.Modal(document.getElementById('deleteModal'));
                m.show();
            });
            window.addEventListener('close-delete-modal', () => {
                const el = document.getElementById('deleteModal');
                const m = bootstrap.Modal.getInstance(el);
                if(m) m.hide();
            });
        }
    </script>
</div>
