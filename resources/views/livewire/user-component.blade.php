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
                    <h3>Manage Users </h3>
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
                            class="form-control form-control-sm w-auto" placeholder="Search user...">
                    </div>
                </div>
                <div class="col-6">
                    <div class="float-end" style="display: flex; gap: 10px;">
                        @can('add user authentication')
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modal-user" wire:click="create"><i class="fa fa-plus"></i> Add user </a>
                        @endcan
                        @can('add user authentication')
                            <button type="button" class="btn btn-sm btn-warning" wire:click="toggleAllUsersStatus"
                                title="Toggle all users status" data-bs-toggle="modal"
                                data-bs-target="#toggleAllUsersModal">
                                <i class="fa fa-toggle-on"></i> Activate/Deactivate All Users
                            </button>
                        @endcan
                    </div>

                </div>
            </div>

            <div class="table-responsive custom-scrollbar">
                <table class="table table-bordered table-sm table-hover table-striped">
                    <thead class="table-light">
                        <tr class="text-capitalize">
                            <th>SN</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th class="text-center" width="170">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->getRoleNames()[0] ?? 'None' }}</td>
                                <td>{{ $user->created_at->format('d F, Y') }}</td>

                                {{-- STATUS COLUMN --}}
                                <td>
                                    {{-- Account Locked --}}
                                    @if ($user->login_attempts >= 3)
                                        <span class="badge bg-danger">
                                            <i class="fa fa-lock me-1"></i> Account Locked
                                        </span>
                                    @else
                                        {{-- Active / Inactive toggle --}}
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox"
                                                id="status_{{ $user->id }}"
                                                {{ $user->status === 'active' ? 'checked' : '' }}
                                                wire:click="toggleUserStatus({{ $user->id }})"
                                                data-bs-toggle="modal" data-bs-target="#toggleSingleUserModal"
                                                style="cursor:pointer;">
                                            <label class="form-check-label" for="status_{{ $user->id }}"
                                                style="margin-left: 0.5rem;">
                                                @if ($user->status === 'active')
                                                    <span class="badge bg-success">
                                                        <i class="fa fa-check-circle"></i> Active
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fa fa-lock"></i> Inactive
                                                    </span>
                                                @endif
                                            </label>
                                        </div>
                                    @endif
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

                                            @can('edit user authentication')
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        wire:click="userDetails({{ $user->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal-user-details">
                                                        <i class="fa fa-eye me-2 text-info"></i> View Details
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('edit user authentication')
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        wire:click="edit({{ $user->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal-user">
                                                        <i class="fa fa-edit me-2 text-success"></i> Edit User
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        wire:click="edit({{ $user->id }})" data-bs-toggle="modal"
                                                        data-bs-target="#modal-user-sector">
                                                        <i class="fa fa-sitemap me-2 text-secondary"></i> Assign Sector
                                                    </a>
                                                </li>
                                            @endcan

                                            <li>
                                                <a class="dropdown-item" href="#"
                                                    wire:click="resetPasswordConfirm({{ $user->id }})"
                                                    data-bs-toggle="modal" data-bs-target="#resetPasswordModel">
                                                    <i class="fa fa-key me-2 text-primary"></i> Reset Password
                                                </a>
                                            </li>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            @if (auth()->user()->hasRole('Super admin') && $user->login_attempts >= 3)
                                                <li>
                                                    <button type="button" class="dropdown-item text-warning"
                                                        wire:click="unlockUserConfirm({{ $user->id }})"
                                                        title="Account is Locked">
                                                        <i class="fa fa-unlock-alt me-2"></i> Unlock Account
                                                    </button>
                                                </li>
                                            @endif

                                            @can('delete user authentication')
                                                <li>
                                                    <button class="dropdown-item text-danger"
                                                        wire:click="deleteConfirm({{ $user->id }})"
                                                        data-bs-toggle="modal" data-bs-target="#deleteModaluser">
                                                        <i class="fa fa-trash me-2"></i> Delete User
                                                    </button>
                                                </li>
                                            @endcan

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-danger">
                                    No User Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $users->links() }}
            </div>



        </div>
    </div>


    <!-- Modal Content -->
    <div class="modal fade" wire:ignore.self id="modal-user" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h2 class="h6 modal-title fw-bold text-white">
                        @if ($update)
                            Update
                        @else
                            Add
                        @endif User
                    </h2>
                    <button type="button" wire:click="create" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-4">
                            <label for="name">FullName <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror" id="name"
                                placeholder="Enter Full Name">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4 col-md-6">
                            <label for="email">Email <span class="text-danger">*</span>
                                @if ($update && auth()->user()->hasRole('Super admin'))
                                    <input type="checkbox" id="change_email" wire:model.live="change_email"
                                        class="form-check-input"
                                        style="margin-left: 10px; width: 1.25em; height: 1.25em; cursor: pointer;">
                                    <label for="change_email"
                                        style="display: inline; margin-left: 5px; cursor: pointer;">Edit Email</label>
                                @endif
                            </label>
                            <input type="text" wire:model="email" @if ($update && !auth()->user()->hasRole('Super admin')) disabled @endif
                                @if ($update && auth()->user()->hasRole('Super admin') && !$change_email) disabled @endif
                                class="form-control @error('email') is-invalid @enderror" id="email"
                                placeholder="Enter Email Address">
                            @if ($update && !auth()->user()->hasRole('Super admin'))
                                <small class="text-muted d-block mt-1">
                                    <i class="fa fa-lock"></i> Only Super Admin can change email
                                </small>
                            @endif
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4 col-md-6">
                            <label for="phone_number">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" wire:model="phone_number"
                                class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
                                placeholder="Enter Phone Number">
                            @error('phone_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4 col-md-6">
                            <label for="payroll">Payroll</label>
                            <input type="text" wire:model="payroll"
                                class="form-control @error('payroll') is-invalid @enderror" id="payroll"
                                placeholder="Enter Payroll Number">
                            @error('payroll')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-4 col-md-6">
                            <label for="role">Role <span class="text-danger">*</span></label>
                            <select wire:model="role" class="form-control @error('role') is-invalid @enderror"
                                id="role" placeholder="Select Role">
                                <option value="">--Role--</option>
                                @forelse($roles as $rol)
                                    <option value="{{ $rol->name }}">{{ $rol->name }}</option>
                                @empty
                                @endforelse
                            </select>
                            @error('role')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="ministry">Ministry <span class="text-danger">*</span></label>
                            <select wire:model.live="ministry"
                                class="form-select @error('ministry') is-invalid @enderror" id="ministry">
                                <option value="">--Choose--</option>
                                @foreach ($ministries as $min)
                                    <option value="{{ $min->id }}">{{ $min->name }}</option>
                                @endforeach
                            </select>
                            @error('ministry')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4 col-sm-6 col-md-6 col-lg-6">
                            <label for="institution">Institution <span class="text-danger">*</span></label>
                            <select wire:model="institution"
                                class="form-select @error('institution') is-invalid @enderror" id="institution">
                                <option value="">--Choose--</option>
                                @foreach ($institutions as $inst)
                                    <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                @endforeach
                            </select>
                            @error('institution')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-link text-gray-600 ms-auto" data-bs-dismiss="modal"
                                wire:click='create'>Close</button>
                            <button type="button" wire:click.prevent="store" wire:loading.attr="disabled"
                                class="{{ $update ? 'btn btn-success' : 'btn btn-primary' }}">
                                <span wire:loading.remove wire:target="store">
                                    {{ $update ? 'Update' : 'Add' }}
                                </span>

                                <span wire:loading wire:target="store">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                    Processing...
                                </span>
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" wire:ignore.self id="modal-user-sector" tabindex="-1" role="dialog"
        aria-labelledby="modal-default" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h2 class="h6 modal-title fw-bold text-white">
                        @if ($update)
                            Update
                        @else
                            Add
                        @endif User Sector
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-4">
                            <label for="fln_name">Fullname: </label>
                            <input type="text" wire:model="fln_name"
                                class="form-control @error('fln_name') is-invalid @enderror" id="fln_name" readonly>
                            @error('fln_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="role">Sector</label>
                            <select wire:model="fln_sector"
                                class="form-control @error('fln_sector') is-invalid @enderror" id="fln_sector">
                                <option value="">--Sector--</option>
                                @forelse($sector as $rols)
                                    <option value="{{ $rols->id }}">{{ $rols->name }}</option>
                                @empty
                                @endforelse
                            </select>
                            @error('fln_sector')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="fln_status">Status</label>
                            <select wire:model="fln_status"
                                class="form-control @error('fln_status') is-invalid @enderror" id="fln_status">
                                <option value="">--Status--</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click.prevent="save_user_sector" class="btn btn-secondary">
                                @if ($update)
                                    Assign Sector
                                @else
                                    Assign Sector
                                @endif
                            </button>
                            <button type="button" class="btn btn-link text-gray-600 ms-auto"
                                data-bs-dismiss="modal">Close
                            </button>
                        </div>

                        <br />>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Sector</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- User Details Modal - Professional Governmental UI -->
    <div wire:ignore.self class="modal fade" id="modal-user-details" tabindex="-1" role="dialog"
        aria-labelledby="userDetailsLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
                <!-- Header with Gradient -->
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white" id="userDetailsLabel">
                            <i class="fa fa-user-circle me-2"></i> User Details
                        </h5>
                        <small class="text-light opacity-75" style="display: block; margin-top: 4px;">
                            {{-- Complete user information and access details --}}
                        </small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4">
                    @if ($user_details)
                        <!-- User Avatar & Name Card -->
                        <div class="card border-0 bg-light mb-4" style="border-radius: 8px;">
                            <div class="card-body text-center py-4">
                                <div class="mb-3">
                                    @if ($user_details->profile_image)
                                        <img src="{{ asset('storage/' . $user_details->profile_image) }}"
                                            alt="{{ $user_details->name }}" class="mx-auto mb-3"
                                            style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #3b82f6;">
                                    @else
                                        <div class="avatar-circle mx-auto mb-3"
                                            style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; font-weight: bold;">
                                            {{ strtoupper(substr($user_details->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <h5 class="card-title fw-bold mb-1" style="color: #1e3a8a;">{{ $user_details->name }}
                                </h5>
                                {{-- <p class="text-muted mb-0" style="font-size: 13px;">{{ $user_details->email }}</p> --}}
                            </div>
                        </div>

                        <!-- Details Grid -->
                        <div class="row g-3 mb-4">
                            <!-- Email Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-envelope me-2" style="color: #3b82f6;"></i> Email
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->email }}
                                    </p>
                                </div>
                            </div>

                            <!-- Phone Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-phone me-2" style="color: #3b82f6;"></i> Phone Number
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->phone_number ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Payroll Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-id-card me-2" style="color: #3b82f6;"></i> Payroll Number
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->payroll ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Status Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-toggle-on me-2" style="color: #3b82f6;"></i> Status
                                    </label>
                                    <p class="mb-0 mt-2">
                                        @if ($user_details->status === 'active')
                                            <span class="badge bg-success"
                                                style="padding: 6px 12px; font-size: 11px; font-weight: 600;">
                                                <i class="fa fa-check-circle me-1"></i> ACTIVE
                                            </span>
                                        @else
                                            <span class="badge bg-danger"
                                                style="padding: 6px 12px; font-size: 11px; font-weight: 600;">
                                                <i class="fa fa-times-circle me-1"></i> INACTIVE
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <!-- Role Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-shield me-2" style="color: #3b82f6;"></i> Role
                                    </label>
                                    <p class="mb-0 mt-2">
                                        @forelse($user_details->roles as $role)
                                            <span class="badge bg-info me-2"
                                                style="padding: 6px 10px; font-size: 11px; font-weight: 600;">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="text-muted">No role assigned</span>
                                        @endforelse
                                    </p>
                                </div>
                            </div>

                            <!-- Institution Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-building me-2" style="color: #3b82f6;"></i> Institution
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->institution->name ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Ministry Section -->
                            <div class="col-12">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-sitemap me-2" style="color: #3b82f6;"></i> Ministry
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->institution?->ministry->name ?? 'N/A' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Created Date Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-calendar me-2" style="color: #3b82f6;"></i> Joined Date
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->created_at->format('d F, Y') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Last Updated Section -->
                            <div class="col-md-6">
                                <div class="detail-section">
                                    <label class="fw-bold text-muted"
                                        style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="fa fa-sync me-2" style="color: #3b82f6;"></i> Last Updated
                                    </label>
                                    <p class="mb-0 mt-2" style="color: #1f2937; font-weight: 500;">
                                        {{ $user_details->updated_at->format('d F, Y H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Divider -->
                        <hr class="my-3" style="border-color: #e5e7eb;">

                        <!-- Account Status Card -->
                        <div class="alert alert-light border border-light-subtle"
                            style="background-color: #f8fafc; border-radius: 6px;">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-info-circle me-3" style="color: #3b82f6; font-size: 18px;"></i>
                                <div>
                                    <strong style="color: #1e3a8a;">Account Information</strong>
                                    <p class="mb-0 text-muted" style="font-size: 12px; margin-top: 4px;">
                                        User account was created on {{ $user_details->created_at->format('M d, Y') }}
                                        and last modified on {{ $user_details->updated_at->format('M d, Y') }}.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-spinner fa-spin" style="font-size: 32px; color: #3b82f6;"></i>
                            <p class="mt-3 text-muted">Loading user details...</p>
                        </div>
                    @endif
                </div>

                <!-- Footer -->
                <div class="modal-footer bg-light border-top" style="border-radius: 0 0 8px 8px;">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        <i class="fa fa-times me-2"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Resend Password Modal -->
    <div wire:ignore.self class="modal fade" id="resetPasswordModel" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="resendPasswordLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h5 class="modal-title fw-bold text-white" id="resendPasswordLabel">
                        <i class="fa fa-redo me-2"></i> Reset Password
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body pt-4">
                    @if ($resend_user)
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fa fa-info-circle me-2"></i>
                            <strong>Reset Password</strong>
                            <br>
                            <small>A new password will be generated and sent to this user's email.</small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">User Email</label>
                            <input type="email" class="form-control" value="{{ $resend_user->email ?? 'N/A' }}"
                                readonly disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">User Name</label>
                            <input type="text" class="form-control" value="{{ $resend_user->name ?? 'N/A' }}"
                                readonly disabled>
                        </div>

                        <div class="alert alert-warning" role="alert">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            <strong>Password Details:</strong>
                            <ul class="mb-0 mt-2 ps-3">
                                <li>New password: 8 characters</li>
                                {{-- <li>Valid for: 5 minutes</li> --}}
                                <li>Email will be sent immediately</li>
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-top pt-3">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" wire:click.prevent="resendTemporaryPassword()" class="btn btn-primary">
                        <i class="fa fa-paper-plane me-2"></i> Reset Password
                    </button>
                </div>
            </div>
        </div>
    </div>



    <!-- Extend Time Modal -->
    <div wire:ignore.self class="modal fade" id="extendTimeTokenModel" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="extendModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h5 class="modal-title fw-bold text-white" id="exampleModalLabel">Extend Token Time Confirm </h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to extend Time ?</strong>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Cancel
                    </button>
                    <button type="button" wire:click.prevent="extendTokenTime" class="btn btn-danger close-modal"
                        data-bs-dismiss="modal">Yes, Extend Time
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div wire:ignore.self class="modal fade" id="deleteModaluser" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h5 class="modal-title fw-bold text-white" id="exampleModalLabel">Delete Confirm </h5>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete <strong>{{ $delete_confirm ? $delete_confirm->name : '' }}</strong>
                        ?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-btn" data-bs-dismiss="modal">Cancel
                    </button>

                    <button type="button" wire:click.prevent="destroy()" class="btn btn-danger close-modal"
                        data-bs-dismiss="modal">
                        <span wire:loading.remove wire:target="delete">Yes, Delete</span>
                        <span wire:loading wire:target="destroy">Deleting...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>



    <!-- Toggle All Users Confirmation Modal -->
    <div wire:ignore.self class="modal fade" id="toggleAllUsersModal" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="toggleAllUsersLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold text-white" id="toggleAllUsersLabel">
                        <i class="fa fa-exclamation-triangle me-2"></i> Confirm Action
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body pt-4">
                    @if ($toggle_all_confirm)
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fa fa-info-circle me-2"></i>
                            <strong>Action Required</strong>
                            <br>
                            <small>This action will affect all non-Super Admin users in the system.</small>
                        </div>

                        <div class="mb-4">
                            <p class="mb-3">
                                <strong>Action:</strong>
                                @if ($toggle_all_confirm['action'] === 'deactivate')
                                    <span class="badge bg-danger">
                                        <i class="fa fa-lock me-1"></i> Deactivate All Users
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="fa fa-unlock me-1"></i> Activate All Users
                                    </span>
                                @endif
                            </p>

                            <p class="mb-3">
                                <strong>Number of Users:</strong>
                                <span class="badge bg-primary">{{ $toggle_all_confirm['count'] }}</span>
                            </p>

                            <p class="mb-0">
                                <strong>Current Status:</strong>
                                @if ($toggle_all_confirm['hasActiveUsers'])
                                    <span class="badge bg-success">
                                        <i class="fa fa-check-circle me-1"></i> Some users are active
                                    </span>
                                    <br>
                                    <small class="text-muted d-block mt-2">All active users will be
                                        <strong>deactivated</strong></small>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fa fa-lock me-1"></i> All users are inactive
                                    </span>
                                    <br>
                                    <small class="text-muted d-block mt-2">All inactive users will be
                                        <strong>activated</strong></small>
                                @endif
                            </p>
                        </div>

                        <hr>

                        <div class="alert alert-light border-1" role="alert">
                            <i class="fa fa-shield me-2" style="color: #f59e0b;"></i>
                            <strong>Note:</strong> Super Admin users will not be affected by this action.
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-top pt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times me-2"></i> Cancel
                    </button>
                    <button type="button" wire:click.prevent="confirmToggleAllUsers()" class="btn btn-warning"
                        data-bs-dismiss="modal">
                        <i class="fa fa-check me-2"></i> Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toggle Single User Confirmation Modal -->
    <div wire:ignore.self class="modal fade" id="toggleSingleUserModal" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="toggleSingleUserLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold text-white" id="toggleSingleUserLabel">
                        <i class="fa fa-user-check me-2"></i> Confirm User Status Change
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body pt-4">
                    @if ($toggle_single_confirm)
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fa fa-info-circle me-2"></i>
                            <strong>Status Change</strong>
                            <br>
                            <small>Are you sure you want to proceed with this action?</small>
                        </div>

                        <div class="mb-4">
                            <p class="mb-3">
                                <strong>User Name:</strong>
                                <span class="badge bg-info">
                                    <i class="fa fa-user me-1"></i> {{ $toggle_single_confirm['user_name'] ?? '' }}
                                </span>
                            </p>

                            <p class="mb-3">
                                <strong>Current Status:</strong>
                                @if ($toggle_single_confirm['current_status'] === 'active')
                                    <span class="badge bg-success">
                                        <i class="fa fa-check-circle me-1"></i> Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fa fa-lock me-1"></i> Inactive
                                    </span>
                                @endif
                            </p>

                            <p class="mb-0">
                                <strong>New Status:</strong>
                                @if ($toggle_single_confirm['new_status'] === 'active')
                                    <span class="badge bg-success">
                                        <i class="fa fa-unlock me-1"></i> Active
                                    </span>
                                    <br>
                                    <small class="text-muted d-block mt-2">User will be <strong>activated</strong> and
                                        able to access the system</small>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fa fa-lock me-1"></i> Inactive
                                    </span>
                                    <br>
                                    <small class="text-muted d-block mt-2">User will be <strong>deactivated</strong>
                                        and unable to access the system</small>
                                @endif
                            </p>
                        </div>

                        <hr>

                        <div class="alert alert-light border-1" role="alert">
                            <i class="fa fa-shield me-2" style="color: #3b82f6;"></i>
                            <strong>Note:</strong> This action can be reversed at any time.
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-top pt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times me-2"></i> Cancel
                    </button>
                    <button type="button" wire:click.prevent="confirmToggleSingleUser()" class="btn btn-primary"
                        data-bs-dismiss="modal">
                        <i class="fa fa-check me-2"></i> Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Unlock User Modal -->
    <div wire:ignore.self class="modal fade" id="unlockUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content rounded-3 shadow">

                <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h5 class="modal-title text-white fw-bold">
                        <i class="fa fa-unlock me-2"></i> Unlock User
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($unlockUser)
                        <div class="alert alert-warning">
                            <strong>Confirm Unlock</strong><br>
                            This will unlock the account and allow login immediately.
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Email</label>
                            <input class="form-control" value="{{ $unlockUser->email }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Name</label>
                            <input class="form-control" value="{{ $unlockUser->name }}" disabled>
                        </div>

                        <ul class="small text-muted">
                            <li>Login attempts reset</li>
                            <li>Account lock removed</li>
                            <li>User can login immediately</li>
                        </ul>
                    @endif
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                    <button class="btn btn-primary" wire:click="resetLoginAttempts" wire:loading.attr="disabled">
                        <i class="fa fa-unlock me-2"></i> Confirm Unlock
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
            document.addEventListener('livewire:init', () => {

                Livewire.on('close-reset-password-modal', () => {
                    const modalEl = document.getElementById('resetPasswordModel');

                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl) ??
                            new bootstrap.Modal(modalEl);

                        modal.hide();
                    }
                });

            });
        </script>

        <script>
            document.addEventListener('livewire:init', () => {

                Livewire.on('closeModal', () => {
                    const modalEl = document.getElementById('modal-user');

                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl) ??
                            new bootstrap.Modal(modalEl);

                        modal.hide();
                    }
                });

            });
        </script>

        <script>
            document.addEventListener('livewire:init', () => {

                Livewire.on('show-unlock-modal', () => {
                    new bootstrap.Modal(
                        document.getElementById('unlockUserModal')
                    ).show();
                });

                Livewire.on('hide-unlock-modal', () => {
                    const modal = bootstrap.Modal.getInstance(
                        document.getElementById('unlockUserModal')
                    );
                    modal?.hide();
                });

            });
        </script>
    @endpush
</div>
