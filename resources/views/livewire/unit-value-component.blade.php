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
                    <h3>Manage Unit Value </h3>
                </div>
                {{-- <div class="col-sm-6 p-0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">
                            <svg class="stroke-icon">
                                <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item">Unit Value</li>
                </ol>
            </div> --}}
            </div>
        </div>
    </div>

    <div class="container-fluid default-dashboard">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">

                    <div class="col-6">
                        <div class="input-group">
                            <input type="search" wire:model.live="search_keyword"
                                class="form-control form-control-sm w-auto" placeholder="Search unit value...">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-end">
                            @can('add unit value')
                                <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modal-unit-value" wire:click='create'><i class="fa fa-plus"></i> Add
                                    New </a>
                            @endcan

                        </div>

                    </div>
                </div>
                <div class="table-responsive custom-scrollbar">
                    <table
                        class="table table-bordered table-sm table-hover table-striped table-responsive custom-scrollbar-sm">
                        <thead class="table-light">
                            <tr class="text-capitalize">
                                <th @click="sortByColumn" class="cursor-pointer select-none">SN <span
                                        class="float-end text-secondary">&#8645;</span>
                                </th>
                                <th @click="sortByColumn" class="cursor-pointer select-none">Unit_Name <span
                                        class="float-end text-secondary">&#8645;</span>
                                </th>
                                <th @click="sortByColumn" class="cursor-pointer select-none">Unit_Symbol <span
                                        class="float-end text-secondary">&#8645;</span>
                                </th>


                                <th width="220">Actions</th>
                            </tr>
                        </thead>
                        <tbody x-ref="tbody">
                            @forelse ($unitValues as $unit)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $unit->unit_name }}</td>
                                    <td>{{ $unit->unit_symbol }}</td>
                                 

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

                                                @can('edit unit value')
                                                    <li>
                                                        <a class="dropdown-item" href="#"
                                                            wire:click="edit({{ $unit->id }})" data-bs-toggle="modal"
                                                            data-bs-target="#modal-unit-value">
                                                            <i class="fa fa-edit me-2 text-success"></i> Edit
                                                        </a>
                                                    </li>
                                                @endcan

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                @can('delete unit value')
                                                    <li>
                                                        <button class="dropdown-item text-danger"
                                                            wire:click="deleteConfirm({{ $unit->id }})"
                                                            data-bs-toggle="modal" data-bs-target="#deleteModalUnitValue">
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
                                    <td colspan="6" class="text-danger text-center"> No Unit Value Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $unitValues->links() }}
                </div>

            </div>
        </div>

    </div>



    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-unit-value" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <h2 class="h6 modal-title text-white">
                        @if ($update)
                            Update
                        @else
                            Add
                        @endif Unit Value
                    </h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">


                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="name">Unit Name <span class="text-danger">*</span></label>
                            <input type="text" wire:model="unit_name"
                                class="form-control @error('unit_name') is-invalid @enderror" id="unit_name"
                                placeholder="Enter Unit Name">
                            @error('unit_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="name">Unit Symbol <span class="text-danger">*</span></label>
                            <input type="text" wire:model="unit_symbol"
                                class="form-control @error('unit_symbol') is-invalid @enderror" id="unit_symbol"
                                placeholder="Enter Unit Symbol">
                            @error('unit_symbol')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>


                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger text-gray-600 ms-auto" data-bs-dismiss="modal"
                                wire:click='create'>
                                Close
                            </button>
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
    <div wire:ignore.self class="modal fade" id="deleteModalUnitValue" data-backdrop="false" tabindex="-1"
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
                        data-bs-dismiss="modal">Yes, Delete
                    </button>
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
                @this.
                on('closeModal', (event) => {
                    $('#modal-unit-value').modal('hide')
                });
            });
        </script>
    @endpush
</div>
