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
    <!-- Plan filter -->
    <div class="mb-3" style="display: flex; align-items: center; gap:20px">
        <input type="search" wire:model.live="search_keyword" class="form-control" placeholder="Search goal ...">
        <select id="planSelector" class="form-select" wire:model.live="search_plan" wire:click.prevent="fetchFilter">
            <option value="">Select plan</option>
            @foreach ($plans as $plan)
                <option value="{{ $plan->id }}">{{ $plan->name }}</option>
            @endforeach
        </select>
        @if ($search_plan)
            <div class="float-end">
                @can('add goal')
                    <a style="width:150px" wire:click.prevent="create" href="#" class="btn btn-sm btn-primary"
                        data-bs-toggle="modal" data-bs-target="#modal-goal">
                        <i class="fa fa-plus"></i> Add New
                    </a>
                @endcan

            </div>
        @endif
    </div>

    <div class="table-responsive custom-scrollbar">
        <table class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
            <thead class="table-light">
                <tr class="text-capitalize">
                    <th scope="col">SN </th>
                    <th scope="col">Goal_Name </th>
                    <th scope="col">Description </th>
                    <th width="200">Actions</th>
                </tr>
            </thead>
            <tbody x-ref="tbody">
                @forelse ($goals as $goal)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $goal->name }}</td>
                        <td>{{ $goal->description }}</td>


                        {{-- ACTIONS --}}
                        <td class="text-center">
                            <div class="dropdown position-static">
                                <button class="btn btn-sm btn-primary dropdown-toggle d-flex align-items-center gap-1"
                                    type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport"
                                    data-bs-reference="parent" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v"></i>
                                    <span>Actions</span>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                    <li class="dropdown-header text-uppercase small text-muted">
                                        View Options
                                    </li>

                                    @can('edit goal')
                                        <li>
                                            <a class="dropdown-item" href="#" wire:click="edit({{ $goal->id }})"
                                                data-bs-toggle="modal" data-bs-target="#modal-goal">
                                                <i class="fa fa-edit me-2 text-success"></i> Edit
                                            </a>
                                        </li>
                                    @endcan

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    @can('delete goal')
                                        <li>
                                            <button class="dropdown-item text-danger"
                                                wire:click="deleteConfirm({{ $goal->id }})" data-bs-toggle="modal"
                                                data-bs-target="#deleteModalgoal">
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
                        <td colspan="4" class="text-danger text-center"> No Goal Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $goals->links() }}
    </div>
    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-goal" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <h2 class="h6 modal-title text-white">
                        @if ($update)
                            Update
                        @else
                            Add
                        @endif Goal
                    </h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-4">
                            <label for="name">Goal Name <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror" id="name"
                                placeholder="Enter Goal Name">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4" xmlns="http://www.w3.org/1999/html">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" id="description"
                                placeholder="Enter Goal Description">
                            </textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger text-gray-600 ms-auto" data-bs-dismiss="modal"
                                wire:click='create'>Close</button>
                            <button type="button" wire:click.prevent="store"
                                class="{{ $update ? 'btn btn-success' : 'btn btn-primary' }}">
                                {{ $update ? 'Update' : 'Add' }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Modal Content -->

    <!-- Delete Modal -->
    <div wire:ignore.self class="modal fade" id="deleteModalgoal" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Confirm </h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete <strong>{{ $delete_confirm ? $delete_confirm->name : '' }}</strong> ?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="destroy()" class="btn btn-danger close-modal"
                        data-bs-dismiss="modal">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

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
                        .sort(
                            this.sortCallback(
                                Array.from($event.target.parentNode.children).indexOf(
                                    $event.target
                                )
                            )
                        )
                        .forEach((tr) => {
                            this.$refs.tbody.appendChild(tr);
                        });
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
                            return row1 !== "" &&
                                row2 !== "" &&
                                !isNaN(row1) &&
                                !isNaN(row2) ?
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
                @this.on('closeModal', (event) => {
                    $('#modal-goal').modal('hide')
                });
            });
        </script>
    @endpush
</div>
