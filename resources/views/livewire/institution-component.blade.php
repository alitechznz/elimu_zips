<div x-data="data()" class="m-2">
    <style>
        .compact .btn {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }

        .compact td {
            padding-bottom: 1.3pt;
            padding-top: 1.3pt;
        }
    </style>

    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>Manage Institution </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-6">
                    <div class="input-group">
                        <input type="search" wire:model.live="search_keyword"
                            class="form-control form-control-sm w-auto" placeholder="Search institution...">
                    </div>
                </div>

                <div class="col-6">
                    <div class="float-end">
                        @can('add institution')
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modal-institution" wire:click='create'>
                                <i class="fa fa-plus"></i> Add New
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="table-responsive custom-scrollbar">
                <table
                    class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
                    <thead class="table-light">
                        <tr class="text-capitalize">
                            <th scope="col" width="50">SN</th>
                            <th scope="col">Name</th>
                            <th scope="col">Code</th>
                            <th scope="col">Type</th>
                            <th scope="col">Phone Number</th>

                            <!-- OPTIONAL: show assigned sectors -->
                            <th scope="col">Sub Sectors</th>

                            <th scope="col" width="260">Actions</th>
                        </tr>
                    </thead>

                    <tbody x-ref="tbody">
                        @forelse ($institutions as $institution)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $institution->name }}</td>
                                <td>{{ $institution->code }}</td>
                                <td>{{ $institution->type }}</td>
                                <td>{{ $institution->phone_number }}</td>

                                <!-- OPTIONAL: show assigned sectors -->
                                <td>
                                    @forelse($institution->sectors as $sec)
                                        <span class="badge bg-secondary">{{ $sec->name }}</span>
                                    @empty
                                        <span class="text-muted">—</span>
                                    @endforelse
                                </td>



                                {{-- ACTIONS --}}
                                <td class="text-center">
                                    <div class="dropdown position-static">
                                        <button
                                            class="btn btn-sm btn-primary dropdown-toggle d-flex align-items-center gap-1"
                                            type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport"
                                            data-bs-reference="parent" aria-expanded="false">
                                            <i class="fa fa-ellipsis-v"></i>
                                            <span>Actions</span>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                            <li class="dropdown-header text-uppercase small text-muted">
                                                View Options
                                            </li>

                                            @can('edit institution')
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        wire:click="edit({{ $institution->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal-institution">
                                                        <i class="fa fa-edit me-2 text-success"></i> Edit
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        wire:click="openSectorModal({{ $institution->id }})">
                                                        <i class="fa fa-plus me-2 text-success"></i> Sub Sector
                                                    </a>


                                                </li>
                                            @endcan

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            @can('delete institution')
                                                <li>
                                                    <button class="dropdown-item text-danger"
                                                        wire:click="deleteConfirm({{ $institution->id }})"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModalinstitution">
                                                        <i class="fa fa-trash me-2"></i> Delete
                                                    </button>
                                                </li>
                                            @endcan

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-danger text-center">No Institution Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $institutions->links() }}
            </div>
        </div>
    </div>

    <!-- ==========================
         Institution Modal (your original)
         ========================== -->
    <div class="modal fade" wire:ignore.self id="modal-institution" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <h2 class="h6 modal-title text-white">
                        @if ($update)
                            Update
                        @else
                            Add
                        @endif Institution/Agencies/Division
                    </h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>


                <div class="modal-body"
                        x-data="{
                            institutionType: @entangle('type'),
                            hasVote: @entangle('has_vote')
                        }">
                    <div class="row">
                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="name">Institution Name <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror" id="name"
                                placeholder="Enter Institution Name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-6 col-md-3 col-lg-3">
                            <label for="code">Code </label>
                            <input type="text" wire:model="code"
                                class="form-control @error('code') is-invalid @enderror" id="code"
                                placeholder="Enter institution Code">
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-3 col-md-6 col-lg-3">
                            <label for="phone_number">Phone Number</label>
                            <input type="text" wire:model="phone_number"
                                class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
                                placeholder="Enter Phone Number">
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                       <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="type">Institution Type <span class="text-danger">*</span></label>
                            <select wire:model.live="type" class="form-select @error('type') is-invalid @enderror" id="type">
                                <option value="">--Choose--</option>
                                <option value="INSTITUTE">INSTITUTE</option>
                                <option value="AGENCY">AGENCY</option>
                                <option value="DIVISION">DIVISION</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label class="d-block">Vote Status</label>

                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="has_vote" wire:model.live="has_vote">
                                <label class="form-check-label fw-semibold" for="has_vote">
                                    Has Vote?
                                </label>
                            </div>

                            @error('has_vote')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="vote_number">
                                Vote Number
                                <span class="text-danger" x-show="hasVote">*</span>
                            </label>

                            <input type="text" id="vote_number" wire:model="vote_number"
                                class="form-control @error('vote_number') is-invalid @enderror"
                                placeholder="Enter Vote Number"
                                :disabled="!hasVote"
                                :readonly="!hasVote"
                                :class="{ 'bg-light': !hasVote }">

                            @error('vote_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted" x-show="!hasVote">
                                Tick <b>Has Vote?</b> to enable Vote Number.
                            </small>
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="web_url">Website Link</label>
                            <input type="text" wire:model="web_url"
                                class="form-control @error('web_url') is-invalid @enderror" id="web_url"
                                placeholder="eg www.zips.co.tz">
                            @error('web_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-12 col-md-6 col-lg-6">
                            <label for="address">Address <span class="text-danger">*</span></label>
                            <textarea wire:model="address" rows="1" class="form-control @error('address') is-invalid @enderror"
                                id="address" placeholder="Enter Institution Address"></textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                       <div class="mb-4 col-sm-12 col-md-12 col-lg-12" x-show="institutionType === 'DIVISION'">
                            <label for="ministry">
                                Department <span class="text-danger">*</span>
                            </label>

                            <select wire:model="ministry"
                                class="form-select @error('ministry') is-invalid @enderror"
                                id="ministry">
                                <option value="">--Choose--</option>
                                @foreach ($ministries as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>

                            @error('ministry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- helper message when not division --}}
                        <div class="mb-2 col-12" x-show="institutionType !== 'DIVISION'">
                            <small class="text-muted">
                                Department is required only when Institution Type is <b>DIVISION</b>.
                            </small>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger text-gray-600 ms-auto"
                                data-bs-dismiss="modal" wire:click='create'>
                                Close
                            </button>
                            <button type="button" wire:click="store"
                                class="{{ $update ? 'btn btn-success' : 'btn btn-primary' }}">
                                {{ $update ? 'Update' : 'Add' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================
         Assign Sectors Modal (NEW)
         ========================== -->
    <!-- Assign Sectors Modal -->
    <div class="modal fade" wire:ignore.self id="modal-assign-sectors" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title text-white">Assign Sub Sectors to Institution</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" x-data="{ q: '' }">
                    <input type="hidden" wire:model="sectorInstitutionId" />

                    <div class="d-flex gap-2 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary" wire:click="selectAllSectors">
                            Select All
                        </button>

                        <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="clearAllSectors">
                            Clear All
                        </button>

                        <div class="ms-auto" style="min-width: 260px;">
                            <input type="text" class="form-control form-control-sm" placeholder="Search sector..."
                                x-model="q">
                        </div>
                    </div>

                    <div class="border rounded p-2" style="max-height: 320px; overflow:auto;">
                        @forelse($allSectors as $s)
                            <div class="form-check"
                                x-show="q === '' || '{{ strtolower($s->name) }}'.includes(q.toLowerCase())">
                                <input class="form-check-input" type="checkbox" id="sec_{{ $s->id }}"
                                    value="{{ $s->id }}" wire:model="selectedSectors">
                                <label class="form-check-label" for="sec_{{ $s->id }}">
                                    {{ $s->name }}
                                </label>
                            </div>
                        @empty
                            <div class="text-muted">No sectors found.</div>
                        @endforelse
                    </div>

                    @error('selectedSectors')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror

                    @error('selectedSectors.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger text-gray-600" data-bs-dismiss="modal" type="button">
                        Close
                    </button>
                    <button class="btn btn-primary" type="button" wire:click="saveInstitutionSectors">
                        Save Sub Sectors
                    </button>
                </div>

            </div>
        </div>
    </div>


    <!-- Delete Modal (your original) -->
    <div wire:ignore.self class="modal fade" id="deleteModalinstitution" data-backdrop="false" tabindex="-1"
        role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirm</h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete <strong>{{ $delete_confirm ? $delete_confirm->name : '' }}</strong>
                        ?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="destroy()" class="btn btn-danger close-modal"
                        data-bs-dismiss="modal">
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- your sorting js (unchanged) -->
    <script>
        function data() {
            return {
                sortBy: "",
                sortAsc: false,
                sortByColumn($event) {
                    if (this.sortBy === $event.target.innerText) {
                        if (this.sortAsc) {
                            this.sortBy = "";
                            this.sortAsc = false;
                        } else {
                            this.sortAsc = !this.sortAsc;
                        }
                    } else {
                        this.sortBy = $event.target.innerText;
                    }

                    this.getTableRows()
                        .sort(this.sortCallback(Array.from($event.target.parentNode.children).indexOf($event.target)))
                        .forEach((tr) => this.$refs.tbody.appendChild(tr));
                },
                getTableRows() {
                    return Array.from(this.$refs.tbody.querySelectorAll("tr"));
                },
                getCellValue(row, index) {
                    return row.children[index].innerText;
                },
                sortCallback(index) {
                    return (a, b) =>
                        ((row1, row2) => {
                            return row1 !== "" && row2 !== "" && !isNaN(row1) && !isNaN(row2) ?
                                row1 - row2 :
                                row1.toString().localeCompare(row2);
                        })(
                            this.getCellValue(this.sortAsc ? a : b, index),
                            this.getCellValue(this.sortAsc ? b : a, index)
                        );
                }
            };
        }
    </script>

    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {

                // existing close institution modal
                @this.on('closeModal', () => {
                    $('#modal-institution').modal('hide');
                });

                // open/close sector modal
                @this.on('openSectorModal', () => {
                    $('#modal-assign-sectors').modal('show');
                });

                @this.on('closeSectorModal', () => {
                    $('#modal-assign-sectors').modal('hide');
                });

            });
        </script>
    @endpush
</div>
