<div x-data="data()" class="m-2">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 p-0">
                    <h3>Manage Programs</h3>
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
                                class="form-control form-control-sm w-auto" placeholder="Search programs...">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="float-end">

                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modal-program" wire:click="create">
                                <i class="fa fa-plus"></i> Add Program
                            </a>

                        </div>
                    </div>
                </div>

                <div class="table-responsive custom-scrollbar">
                    <table class="table table-bordered table-sm table-hover table-striped">
                        <thead class="table-light">
                            <tr class="text-capitalize">
                                <th>SN</th>
                                <th>Program Name</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Sector</th>
                                <th>Institutions</th>
                                <th width="220">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($programs as $program)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $program->program_name }}</td>
                                    <td>{{ $program->expected_start_date->format('d-m-Y') }}</td>
                                    <td>{{ $program->expected_end_date->format('d-m-Y') }}</td>
                                    <td>
                                        <span
                                            class="badge {{ $program->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($program->status) }}
                                        </span>
                                    </td>
                                    <td
                                        title="{{ $program->sectorInstitutionPrograms->pluck('sector.name')->unique()->filter()->join(', ') ?: 'N/A' }}">
                                        {{ \Illuminate\Support\Str::limit(
                                            $program->sectorInstitutionPrograms->pluck('sector.name')->unique()->filter()->join(', ') ?: 'N/A',
                                            20,
                                        ) }}
                                    </td>
                                    {{-- <td
                                        title="{{ $program->sectorInstitutionPrograms->pluck('sector.sector.name')->unique()->filter()->join(', ') ?: 'N/A' }}">
                                        {{ \Illuminate\Support\Str::limit(
                                            $program->sectorInstitutionPrograms->pluck('sector.sector.name')->unique()->filter()->join(', ') ?: 'N/A',
                                            30,
                                        ) }}
                                    </td> --}}

                                    <td
                                        title="{{ $program->sectorInstitutionPrograms->pluck('institution.name')->unique()->filter()->join(', ') ?: 'N/A' }}">
                                        {{ \Illuminate\Support\Str::limit(
                                            $program->sectorInstitutionPrograms->pluck('institution.name')->unique()->filter()->join(', ') ?: 'N/A',
                                            20,
                                        ) }}
                                    </td>


                                    <td style="display: flex; gap:5px;">

                                        <a href="#" wire:click="edit({{ $program->id }})"
                                            class="btn btn-sm btn-success" data-bs-toggle="modal"
                                            data-bs-target="#modal-program">Edit</a>


                                        <a href="#" class="btn btn-sm btn-danger"
                                            wire:click="deleteConfirm({{ $program->id }})" data-bs-toggle="modal"
                                            data-bs-target="#deleteModalprogram">Delete</a>

                                        <a href="#" class="btn btn-sm btn-primary"
                                            wire:click="loadProjectsForAssignment({{ $program->id }})"
                                            data-bs-toggle="modal" data-bs-target="#modal-assign-program"> <i
                                                class="fa fa-plus"></i> Project</a>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-danger">No Program Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $programs->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-program" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h6 modal-title">{{ $update ? 'Update' : 'Add' }} Program</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-4 col-12 position-relative">
                            <label for="program_name">
                                Program Name <span class="text-danger">*</span>
                            </label>

                            <input type="text" wire:model.live="program_name"
                                class="form-control @error('program_name') is-invalid @enderror" id="program_name"
                                placeholder="Enter Program Name" autocomplete="off">

                            {{-- Suggestions Dropdown --}}
                            @if (!empty($programSuggestions))
                                <ul class="list-group position-absolute w-100 shadow"
                                    style="z-index: 1000; max-height: 200px; overflow-y: auto;">
                                    @foreach ($programSuggestions as $suggestion)
                                        <li class="list-group-item list-group-item-action" style="cursor:pointer"
                                            wire:click="selectProgram('{{ $suggestion->program_name }}')">
                                            {{ $suggestion->program_name }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Already Registered Warning --}}
                            @if ($programExists)
                                <small class="text-warning fw-semibold">
                                    ⚠ This program is already registered
                                </small>
                            @endif

                            @error('program_name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>


                        <div class="mb-4 col-md-6 col-sm-12">
                            <label for="expected_start_date">Start Date <span class="text-danger">*</span></label>
                            <input type="date" wire:model="expected_start_date"
                                class="form-control @error('expected_start_date') is-invalid @enderror"
                                id="expected_start_date">
                            @error('expected_start_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-md-6 col-sm-12">
                            <label for="expected_end_date">End Date <span class="text-danger">*</span></label>
                            <input type="date" wire:model="expected_end_date"
                                class="form-control @error('expected_end_date') is-invalid @enderror"
                                id="expected_end_date">
                            @error('expected_end_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 col-md-6 col-sm-12">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select wire:model="status" class="form-control @error('status') is-invalid @enderror"
                                id="status">
                                <option value="">--Choose--</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Multi-select dropdown for sectors -->
                        <div class="mb-4 col-12">
                            <label for="sectors" class="mb-2 fw-500">
                                Select Sectors <span class="text-danger">*</span>
                            </label>

                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control" id="sector_search"
                                    placeholder="Search sectors..." @keyup="filterSectors()">
                                <button class="btn btn-outline-secondary" type="button" @click="toggleSectors()"
                                    style="border-left:none;">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </div>

                            {{-- Select All / Clear All --}}
                            <div class="d-flex justify-content-end gap-3 mb-1 px-1">
                                <small class="text-primary" style="cursor:pointer;"
                                    onclick="toggleAllCheckboxes('.sector-checkbox', true)">
                                    Select All
                                </small>
                                <small class="text-danger" style="cursor:pointer;"
                                    onclick="toggleAllCheckboxes('.sector-checkbox', false)">
                                    Clear All
                                </small>
                            </div>

                            <div id="sectors_dropdown" class="border rounded"
                                style="display:none;
               position:relative;
               max-height:280px;
               overflow-y:auto;
               background-color:#fff;
               box-shadow:0 1px 3px rgba(0,0,0,0.1);">

                                @forelse($sectors as $sector)
                                    @php
                                        $sector_id = is_array($sector) ? $sector['id'] ?? null : $sector->id ?? null;
                                        $sector_name = is_array($sector)
                                            ? $sector['name'] ?? 'N/A'
                                            : $sector->name ?? 'N/A';
                                    @endphp

                                    @if ($sector_id)
                                        <div class="d-flex justify-content-between align-items-center px-3 py-2"
                                            style="border-bottom:1px solid #f0f0f0;
                           cursor:pointer;
                           transition:background-color 0.2s;"
                                            onmouseover="this.style.backgroundColor='#f8f9fa'"
                                            onmouseout="this.style.backgroundColor='transparent'">

                                            {{-- LABEL LEFT --}}
                                            <label for="sector_{{ $sector_id }}" class="mb-0 flex-grow-1"
                                                style="font-size:0.95rem; cursor:pointer;">
                                                {{ $sector_name }}
                                            </label>

                                            {{-- CHECKBOX RIGHT --}}
                                            <input class="form-check-input ms-3 sector-checkbox" type="checkbox"
                                                id="sector_{{ $sector_id }}" value="{{ $sector_id }}"
                                                wire:model="selected_sectors">
                                        </div>
                                    @endif
                                @empty
                                    <div class="px-3 py-3 text-muted text-center">
                                        <small>No sectors available</small>
                                    </div>
                                @endforelse
                            </div>

                            @error('selected_sectors')
                                <div class="invalid-feedback d-block text-danger mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted d-block mt-2">
                                <i class="fa fa-check-circle text-success"></i>
                                Selected:
                                <strong class="text-primary" id="selected_sectors_count">
                                    {{ count($selected_sectors) }}
                                </strong>
                            </small>
                        </div>
                        {{-- End of sectors multi-select --}}

                        <!-- Multi-select dropdown for Institutions -->
                        <div class="mb-4 col-12">
                            <label for="institutions" class="mb-2 fw-500">
                                Select Institutions <span class="text-danger">*</span>
                            </label>

                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control" id="institution_search"
                                    placeholder="Search institutions..." @keyup="filterInstitutions()">
                                <button class="btn btn-outline-secondary" type="button"
                                    @click="toggleInstitutions()" style="border-left:none;">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                            </div>

                            {{-- Select All / Clear All --}}
                            <div class="d-flex justify-content-end gap-3 mb-1 px-1">
                                <small class="text-primary" style="cursor:pointer;"
                                    onclick="toggleAllCheckboxes('.institution-checkbox', true)">
                                    Select All
                                </small>
                                <small class="text-danger" style="cursor:pointer;"
                                    onclick="toggleAllCheckboxes('.institution-checkbox', false)">
                                    Clear All
                                </small>
                            </div>

                            <div id="institutions_dropdown" class="border rounded"
                                style="display:none;
               position:relative;
               max-height:280px;
               overflow-y:auto;
               background-color:#fff;
               box-shadow:0 1px 3px rgba(0,0,0,0.1);">

                                @forelse($institutions as $institution)
                                    @php
                                        $institution_id = is_array($institution)
                                            ? $institution['id'] ?? null
                                            : $institution->id ?? null;
                                        $institution_name = is_array($institution)
                                            ? $institution['name'] ?? 'N/A'
                                            : $institution->name ?? 'N/A';
                                    @endphp

                                    @if ($institution_id)
                                        <div class="d-flex justify-content-between align-items-center px-3 py-2"
                                            style="border-bottom:1px solid #f0f0f0;
                           cursor:pointer;
                           transition:background-color 0.2s;"
                                            onmouseover="this.style.backgroundColor='#f8f9fa'"
                                            onmouseout="this.style.backgroundColor='transparent'">

                                            {{-- LABEL LEFT --}}
                                            <label for="institution_{{ $institution_id }}" class="mb-0 flex-grow-1"
                                                style="font-size:0.95rem; cursor:pointer;">
                                                {{ $institution_name }}
                                            </label>

                                            {{-- CHECKBOX RIGHT --}}
                                            <input class="form-check-input ms-3 institution-checkbox" type="checkbox"
                                                id="institution_{{ $institution_id }}" value="{{ $institution_id }}"
                                                wire:model="selected_institutions">
                                        </div>
                                    @endif
                                @empty
                                    <div class="px-3 py-3 text-muted text-center">
                                        <small>No institutions available</small>
                                    </div>
                                @endforelse
                            </div>

                            @error('selected_institutions')
                                <div class="invalid-feedback d-block text-danger mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted d-block mt-2">
                                <i class="fa fa-check-circle text-success"></i>
                                Selected:
                                <strong class="text-primary" id="selected_institutions_count">
                                    {{ count($selected_institutions) }}
                                </strong>
                            </small>
                        </div>
                        {{-- End of Institutions multi-select --}}


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link text-gray-600 ms-auto" data-bs-dismiss="modal"
                            wire:click='create'>Close</button>
                        <button type="button" wire:click.prevent="store"
                            class="{{ $update ? 'btn btn-success' : 'btn btn-primary' }}"
                            @if ($programExists && !$update) disabled @endif>
                            {{ $update ? 'Update' : 'Add' }}
                        </button>

                        {{-- Optional helper text --}}
                        @if ($programExists && !$update)
                            <small class="text-danger d-block mt-1">
                                🚫 You cannot submit. This program already exists.
                            </small>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of Modal Content -->

    <!-- Assign Program Modal -->
    <div class="modal fade" id="modal-assign-program" wire:ignore.self tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content border-0 shadow-xl rounded-4" style="border-radius: 0.75rem;">
             
                {{-- Header --}}
                <div class="modal-header px-5 py-4 border-bottom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 0.75rem 0.75rem 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold mb-1 text-white" style="font-size: 1.3rem;">
                            <i class="fa fa-link me-2"></i>Assign Projects to Program
                        </h5>
                        <p class="text-white-50 mb-0 small">Select projects to link with the selected program</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white text-white" data-bs-dismiss="modal" style="filter: brightness(1.2);"></button>
                </div>

                {{-- Body --}}
                <div class="modal-body px-0 py-0">
                    @if ($current_program_id)
                        <div class="row g-0" style="height: 550px;">

                            <!-- LEFT SECTION: Available Projects by institution -->
                            <div class="col-md-6 border-end">
                                <div class="h-100 d-flex flex-column" style="background-color: #f8f9fa;">

                                    <div class="px-5 py-4 border-bottom sticky-top" style="background: white; z-index: 10;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="fw-bold mb-1" style="color: #667eea; font-size: 1.05rem;">
                                                    <i class="fa fa-boxes me-2" style="color: #667eea;"></i>Available Projects
                                                </h6>
                                                <small class="text-muted">Click + to add to selection</small>
                                            </div>
                                            <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-size: 0.85rem; padding: 0.5rem 0.75rem;">
                                                {{ count($available_projects) }} Items
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Search Projects -->
                                    <div class="px-5 py-3 border-bottom" style="background: white;">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text border-0" style="background-color: #f8f9fa;">
                                                <i class="fa fa-search" style="color: #667eea;"></i>
                                            </span>
                                            <input type="text" wire:model.live="search_project"
                                                class="form-control border-0" placeholder="Search projects..."
                                                style="background-color: #f8f9fa;">
                                        </div>
                                    </div>

                                    {{-- Projects by Institution --}}
                                    <div class="flex-grow-1 overflow-auto px-5 py-4">
                                        @forelse ($projects_by_institution as $institution_id => $institution_data)
                                       
                                            <div class="mb-4">
                                                <div class="fw-bold text-uppercase mb-3 d-flex align-items-center" style="color: #667eea; font-size: 0.85rem; letter-spacing: 0.5px;">
                                                    <i class="fa fa-building me-2" style="color: #667eea;"></i>
                                                    <span>{{ $institution_data['name'] }}</span>
                                                </div>

                                                @foreach ($institution_data['projects'] as $project)
                                                    @if (empty($search_project) || str_contains(strtolower($project['projectname']), strtolower($search_project)))
                                                        <div class="card border-0 mb-3 transition-all" style="cursor: pointer; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05); transition: all 0.2s ease;
                                                        {{ in_array($project['id'], $assigned_project_ids) ? 'border-left: 4px solid #28a745; background-color: #f0f8f4;' : 'border-left: 4px solid #e9ecef;' }}"
                                                            onmouseover="this.style.boxShadow='0 4px 8px rgba(102,126,234,0.15)'; this.style.transform='translateY(-1px)';"
                                                            onmouseout="this.style.boxShadow='0 2px 4px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)';">
                                                            
                                                            <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                                                <div class="flex-grow-1">
                                                                    <div class="fw-semibold text-dark" style="font-size: 0.95rem;">
                                                                        {{ $project['projectname'] }}
                                                                    </div>
                                                                    <div class="text-muted mt-1" style="font-size: 0.85rem;">
                                                                        {{ $project['shortname'] ?? 'No short name' }}
                                                                    </div>
                                                                </div>

                                                                @if (in_array($project['id'], $assigned_project_ids))
                                                                    <!-- Already assigned - show checkmark and disable -->
                                                                    <span class="badge bg-success ms-3" style="padding: 0.5rem 0.75rem; font-size: 0.8rem;">
                                                                        <i class="fa fa-check me-1"></i>Assigned
                                                                    </span>
                                                                @else
                                                                    <!-- Available - show add button -->
                                                                    <button type="button"
                                                                        wire:click="selectProject({{ $project['id'] }})"
                                                                        class="btn btn-sm ms-3 transition-all"
                                                                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.4rem;"
                                                                        onmouseover="this.style.transform='scale(1.05)';"
                                                                        onmouseout="this.style.transform='scale(1)';">
                                                                        <i class="fa fa-plus"></i>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @empty
                                            <div class="text-center py-5" style="color: #999;">
                                                <i class="fa fa-inbox mb-3 d-block" style="font-size: 2.5rem; opacity: 0.5;"></i>
                                                <p class="fw-semibold mb-0">No projects available</p>
                                                <small>This program has no eligible projects</small>
                                            </div>
                                        @endforelse
                                    </div>

                                </div>
                            </div>

                            <!-- RIGHT SECTION: Selected/Assigned Projects -->
                            <div class="col-md-6">
                                <div class="h-100 d-flex flex-column" style="background: linear-gradient(135deg, rgba(102,126,234,0.05) 0%, rgba(118,75,162,0.05) 100%);">

                                    <div class="px-5 py-4 border-bottom sticky-top" style="background: white; z-index: 10;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="fw-bold mb-1" style="color: #28a745; font-size: 1.05rem;">
                                                    <i class="fa fa-check-circle me-2" style="color: #28a745;"></i>Selected Projects
                                                </h6>
                                                <small class="text-muted">Projects to be assigned</small>
                                            </div>
                                            <span class="badge bg-success" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">
                                                {{ count($selected_project_ids) }} Selected
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Display selected projects --}}
                                    <div class="flex-grow-1 overflow-auto px-5 py-4">
                                        @if (!empty($selected_project_ids))
                                            <div class="selected-projects-list">
                                                @foreach ($selected_project_ids as $project_id)
                                                    @php
                                                        $project = collect($available_projects)->firstWhere(
                                                            'id',
                                                            $project_id,
                                                        );
                                                    @endphp

                                                    @if ($project)
                                                        <div class="card border-0 mb-3 transition-all" style="background: white; box-shadow: 0 2px 6px rgba(40,167,69,0.1); border-left: 4px solid #28a745; transition: all 0.2s ease;"
                                                            onmouseover="this.style.boxShadow='0 4px 10px rgba(40,167,69,0.2)'; this.style.transform='translateX(2px)';"
                                                            onmouseout="this.style.boxShadow='0 2px 6px rgba(40,167,69,0.1)'; this.style.transform='translateX(0)';">
                                                            
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                                    <div class="flex-grow-1">
                                                                        <div class="fw-semibold text-dark" style="font-size: 0.95rem;">
                                                                            <i class="fa fa-check text-success me-2"></i>{{ $project['projectname'] }}
                                                                        </div>
                                                                    </div>
                                                                    <button type="button"
                                                                        wire:click="removeProject({{ $project['id'] }})"
                                                                        class="btn btn-sm btn-link text-danger p-0 transition-all"
                                                                        style="text-decoration: none; font-size: 0.9rem;"
                                                                        onmouseover="this.style.opacity='0.7';"
                                                                        onmouseout="this.style.opacity='1';">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="text-muted mb-2" style="font-size: 0.85rem;">
                                                                    {{ $project['shortname'] ?? 'No short name' }}
                                                                </div>
                                                                <div class="badge" style="background-color: rgba(102,126,234,0.1); color: #667eea; font-size: 0.75rem; padding: 0.35rem 0.65rem;">
                                                                    <i class="fa fa-building me-1"></i>
                                                                    {{ collect($projects_by_institution)->get($project['organization_name'])['name'] ?? 'N/A' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-center py-5" style="color: #999;">
                                                <i class="fa fa-inbox mb-3 d-block" style="font-size: 2.5rem; opacity: 0.3;"></i>
                                                <p class="fw-semibold mb-0">No projects selected</p>
                                                <small>Click + button to add projects<br>from the left panel</small>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>

                        </div>
                    @else
                        <div class="alert alert-warning m-5 p-4 rounded-3 border-0">
                            <i class="fa fa-exclamation-circle me-2" style="font-size: 1.2rem;"></i>
                            <strong>No Program Selected</strong>
                            <p class="mb-0 mt-2">Please select a program before assigning projects</p>
                        </div>
                    @endif
                </div>

                {{-- Footer --}}
                <div class="modal-footer px-5 py-4 border-top" style="background-color: #f8f9fa;">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border: 1px solid #dee2e6;">
                        <i class="fa fa-times me-2"></i>Cancel
                    </button>

                    @if ($current_program_id)
                        <button type="button" 
                            wire:click="saveProjectAssignments()" 
                            class="btn px-4 transition-all"
                            style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border: none; font-weight: 500;"
                            {{ empty($selected_project_ids) ? 'disabled' : '' }}
                            onmouseover="if(!this.disabled) this.style.transform='translateY(-2px)'; if(!this.disabled) this.style.boxShadow='0 4px 12px rgba(40,167,69,0.3)';"
                            onmouseout="if(!this.disabled) this.style.transform='translateY(0)'; if(!this.disabled) this.style.boxShadow='none';">
                            <i class="fa fa-save me-2"></i>Save Assignments
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
    <!-- End Assign Program Modal -->


    <!-- Delete Modal -->
    <div wire:ignore.self class="modal fade" id="deleteModalprogram" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Confirm</h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete
                        <strong>{{ $delete_confirm ? $delete_confirm->program_name : '' }}</strong>?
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
</div>

<script>
    function data() {
        return {
            toggleSectors() {
                const dropdown = document.getElementById('sectors_dropdown');
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
                document.getElementById('sector_search').focus();
            },
            toggleInstitutions() {
                const dropdown = document.getElementById('institutions_dropdown');
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
                document.getElementById('institution_search').focus();
            },
            filterSectors() {
                const searchText = document.getElementById('sector_search').value.toLowerCase();
                const checkboxes = document.querySelectorAll('.sector-checkbox');

                checkboxes.forEach(checkbox => {
                    const label = checkbox.nextElementSibling.textContent.toLowerCase();
                    const parent = checkbox.closest('.form-check');
                    parent.style.display = label.includes(searchText) ? 'block' : 'none';
                });
            },
            filterInstitutions() {
                const searchText = document.getElementById('institution_search').value.toLowerCase();
                const checkboxes = document.querySelectorAll('.institution-checkbox');

                checkboxes.forEach(checkbox => {
                    const label = checkbox.nextElementSibling.textContent.toLowerCase();
                    const parent = checkbox.closest('.form-check');
                    parent.style.display = label.includes(searchText) ? 'block' : 'none';
                });
            }
        };
    }

    // Update counter when checkboxes change
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('change', function(event) {
            if (event.target.classList.contains('sector-checkbox')) {
                const selected = document.querySelectorAll('.sector-checkbox:checked').length;
                document.getElementById('selected_sectors_count').textContent = selected;
            }
            if (event.target.classList.contains('institution-checkbox')) {
                const selected = document.querySelectorAll('.institution-checkbox:checked').length;
                document.getElementById('selected_institutions_count').textContent = selected;
            }
        });
    });
</script>


<script>
    function toggleAllCheckboxes(selector, checked) {
        document.querySelectorAll(selector).forEach(cb => {
            cb.checked = checked;
            cb.dispatchEvent(new Event('change'));
        });
    }
</script>


@push('scripts')
    <script>
        window.livewire.on('closeModal', () => {
            const modal = document.getElementById('modal-program');
            if (modal) {
                const bsModal = new bootstrap.Modal(modal);
                bsModal.hide();
            }
        });

          window.livewire.on('closeAssignmentModal', () => {
            const modal = document.getElementById('modal-assign-program');
            if (modal) {
                const bsModal = new bootstrap.Modal(modal);
                bsModal.hide();
            }
        });

        // window.livewire.on('closeAssignmentModal', () => {
        //     const modal = document.getElementById('modal-assign-program');
        //     if (modal) {
        //         const bsModal = bootstrap.Modal.getInstance(modal);
        //         if (bsModal) {
        //             bsModal.hide();
        //         }
        //     }
        // });
    </script>
    
@endpush
