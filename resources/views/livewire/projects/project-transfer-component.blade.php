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
                    <h3>Project Transfer Histories</h3>
                </div>
                <div class="col-sm-6 p-0">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">
                                <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg>
                            </a></li>
                        <li class="breadcrumb-item">Project</li>
                    </ol>
                </div>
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
                                class="form-control form-control-sm w-auto" placeholder="Search ...">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-end">
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modal-projecttransfer"><i class="fa fa-plus"></i> Transfer </a>
                        </div>

                    </div>
                </div>
                <table class="table table-bordered table-hover table-striped compact">
                    <thead class="table-light">
                        <tr class="text-uppercase">
                            <th @click="sortByColumn" class="cursor-pointer select-none">SN <span
                                    class="float-end text-secondary">&#8645;</span>
                            </th>
                            <th @click="sortByColumn" class="cursor-pointer select-none">Institution <span
                                    class="float-end text-secondary">&#8645;</span>
                            </th>
                            <th @click="sortByColumn" class="cursor-pointer select-none">Previous User <span
                                    class="float-end text-secondary">&#8645;</span>
                            </th>
                            <th @click="sortByColumn" class="cursor-pointer select-none">Notes <span
                                    class="float-end text-secondary">&#8645;</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody x-ref="tbody">
                        @forelse ($projecttransfers as $projecttransfer)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $projecttransfer->institution->name }}</td>
                                <td>{{ $projecttransfer->responsibleUser->name }}</td>
                                <td title="{{ $projecttransfer->notes }}">{{ Str::limit($projecttransfer->notes, 50, ' ...') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-danger"> No Project Transfer Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $projecttransfers->links() }}
            </div>
        </div>
    </div>


    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-projecttransfer" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h2 class="h6 modal-title text-white"> Transfer Project</h2>
                    <button type="button" wire:click="create" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-4">
                            <label for="ministry">Ministry</label>
                            <select wire:model.live="ministry"
                                class="form-control @error('ministry') is-invalid @enderror" id="ministry">
                                <option value="">--Choose--</option>
                                @foreach ($ministries as $ministry)
                                    <option value="{{ $ministry->id }}">{{ $ministry->name }}</option>
                                @endforeach
                            </select>
                            @error('ministry')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="institution">Institution</label>
                            <select wire:model.live="institution"
                                class="form-control @error('institution') is-invalid @enderror" id="institution">
                                <option value="">--Choose--</option>
                                 @foreach ($institutions as $institution)
                                    <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                                @endforeach
                            </select>
                            @error('institution')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="responsible_user">Transfer To</label>
                            <select wire:model="responsible_user"
                                class="form-control @error('responsible_user') is-invalid @enderror"
                                id="responsible_user">
                                <option value="">--Choose--</option>
                                @foreach ($institution_users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('responsible_user')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="attachment">Attachment</label>
                            <input type="file" wire:model="attachment"
                                class="form-control @error('attachment') is-invalid @enderror" id="attachment">
                            @error('attachment')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4" xmlns="http://www.w3.org/1999/html">
                            <label for="notes">Notes</label>
                            <textarea wire:model="notes" class="form-control @error('notes') is-invalid @enderror" id="notes">
                            </textarea>
                            @error('notes')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click.prevent="store" class="btn btn-secondary">
                                @if ($update)
                                    Update
                                @else
                                    Add
                                @endif
                            </button>
                            <button type="button" class="btn btn-link text-gray-600 ms-auto"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Modal Content -->

    <!-- Delete Modal -->
    <div wire:ignore.self class="modal fade" id="deleteModalprojecttransfer" data-backdrop="false" tabindex="-1"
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
                    $('#modal-projecttransfer').modal('hide')
                });
            });
        </script>
    @endpush
</div>
