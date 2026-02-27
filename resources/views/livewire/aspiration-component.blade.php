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

    <!-- priority area filter -->
    <div class="mb-3" style="display: flex; align-items: center; gap:20px; width: 100%">
        <input type="search" wire:model.live="search_keyword" class="form-control" placeholder="Search ..."
            style="flex-grow: 0; flex-shrink: 0; flex-basis: 25%;">
        <select id="prioritySelector" class="form-select" wire:model.live="search_priority"
            wire:click.prevent="fetchFilter" style="flex-grow: 0; flex-shrink: 0; flex-basis: 58%;">
            <option value="">Select priority area</option>
            @foreach ($priorities as $priority)
                <option value="{{ $priority->id }}">{{ $priority->name }}</option>
            @endforeach
        </select>
        @if ($search_priority)
            <div class="float-end" style="flex-grow: 0; flex-shrink: 0; flex-basis: 13%;">
                @can('add aspiration')
                    <a wire:click.prevent="create" href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                        data-bs-target="#modal-aspiration" wire:click='create'>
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
                    <th scope="col">Aspiration_Name </th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody x-ref="tbody">
                @forelse ($aspirations as $aspiration)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $aspiration->name }}</td>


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

                                    @can('edit aspiration')
                                        <li>
                                            <a class="dropdown-item" href="#" wire:click="edit({{ $aspiration->id }})"
                                                data-bs-toggle="modal" data-bs-target="#modal-aspiration">
                                                <i class="fa fa-edit me-2 text-success"></i> Edit
                                            </a>
                                        </li>
                                    @endcan

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    @can('delete aspiration')
                                        <li>
                                            <button class="dropdown-item text-danger"
                                                wire:click="deleteConfirm({{ $aspiration->id }})" data-bs-toggle="modal"
                                                data-bs-target="#deleteModalaspiration">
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
                        <td colspan="10" class="text-danger text-center"> No content found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $aspirations->links() }}
    </div>

    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-aspiration" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <h2 class="h6 modal-title text-white">
                        @if ($update)
                            Update
                        @else
                            Add
                            @endif @if ($category == 'long term')
                                Aspiration
                            @elseif($category == 'short term')
                                Activities
                            @else
                                Strategic intervention
                            @endif
                    </h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-4">
                            <label for="name">Aspiration Name <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror" id="name"
                                placeholder="Enter Aspiration Name">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        {{--                        @if ($category == 'middle term' or $category == 'short term') --}}
                        {{--                            <div class="mb-4"> --}}
                        {{--                                <label for="pillar_link">Link</label> --}}
                        {{--                                <select wire:model="link_id" class="form-control @error('link_id') is-invalid @enderror" id="pillar_link"> --}}
                        {{--                                    <option value="">-- Choose --</option> --}}
                        {{--                                    @foreach ($links as $link) --}}
                        {{--                                        <option value="{{ $link->id }}">{{ $link->name }}</option> --}}
                        {{--                                    @endforeach --}}
                        {{--                                </select> --}}
                        {{--                                @error('link_id') --}}
                        {{--                                <div class="invalid-feedback"> --}}
                        {{--                                    {{ $message }} --}}
                        {{--                                </div> --}}
                        {{--                                @enderror --}}
                        {{--                            </div> --}}
                        {{--                        @endif --}}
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
    <div wire:ignore.self class="modal fade" id="deleteModalaspiration" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Delete Confirm </h5>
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
                        data-bs-dismiss="modal">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {
                @this.on('closeModal', (event) => {
                    $('#modal-aspiration').modal('hide')
                });
            });
        </script>
    @endpush
</div>
