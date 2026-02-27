<!-- ✅ SINGLE ROOT WRAPPER -->
<div>
    <div class="container-fluid mt-3">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>Manage Slide Images</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Top Upload Form -->
    <div class="container-fluid mb-4">
        <div class="card">
            <div class="card-body">
                <form wire:submit.prevent="uploadfn" enctype="multipart/form-data">
                    <div class="row align-items-end">
                        <div class="col-md-5 mb-3" x-data="{ isUploading: false, progress: 0 }"
                            x-on:livewire-upload-start="isUploading = true; progress = 0"
                            x-on:livewire-upload-finish="isUploading = false"
                            x-on:livewire-upload-error="isUploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
                            <label for="slide_image" class="form-label">Image File <span class="text-danger">*</span></label>
                            <input type="file" wire:model="slide_image" class="form-control">

                            <div class="mt-2" x-show="isUploading">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar"
                                        x-bind:style="`width: ${progress}%`"
                                        x-text="`${progress}%`">
                                    </div>
                                </div>
                            </div>
                            @error('slide_image') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select wire:model="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="">--Choose--</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error("status")
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-md-2 mb-3">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa fa-upload"></i> Upload
                            </button>
                        </div>
                    </div>
                    @if ($slide_image)
                        <div class="mt-2">
                            <p>Preview:</p>
                            <img src="{{ $slide_image->temporaryUrl() }}" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    @endif

                </form>
            </div>
        </div>
    </div>

    <!-- ✅ Table Section -->
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <!-- Search -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <input type="search" wire:model="search_keyword" class="form-control form-control-sm" placeholder="Search by uploader name...">
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>SN</th>
                                <th>Uploaded By</th>
                                <th>Uploaded Date</th>
                                <th>File</th>
                                <th>Status</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($slides as $key => $slide)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $slide->uploaded_by }}</td>
                                    <td>{{ $slide->created_at->format('d-m-Y H:i') }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $slide->image_path) }}" target="_blank">View</a>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $slide->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($slide->status) }}
                                        </span>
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

                                           
                                                {{-- <li>
                                                    <a class="dropdown-item" href="#"
                                                        wire:click="edit({{ $slide->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal-slide">
                                                        <i class="fa fa-edit me-2 text-success"></i> Edit
                                                    </a>
                                                </li> --}}
                                     

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                         
                                                <li>
                                                    <button class="dropdown-item text-danger"
                                                        wire:click="destroy({{ $slide->id }})"
                                                        data-bs-toggle="modal" data-bs-target="">
                                                        <i class="fa fa-trash me-2"></i> Delete
                                                    </button>
                                                </li>
                                         

                                        </ul>
                                    </div>
                                </td>
                                    
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No slides found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- ✅ END SINGLE ROOT WRAPPER -->
