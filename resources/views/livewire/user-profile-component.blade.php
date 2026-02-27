<div x-data="data()" class="py-4" x-init="window.livewire.on('profileImageUpdated', () => { window.location.reload(); })">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h2 fw-800 mb-1">My Profile</h1>
                <p class="text-muted">Manage your account settings and preferences</p>
            </div>
        </div>

        <!-- Profile Header Card -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden profile-hero">
                    <div class="card-body p-0">
                        <!-- Hero Background -->
                        <div style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); height: 120px; border-radius: 8px 8px 0 0;">
                        </div>

                        <!-- Profile Content -->
                        <div class="position-relative px-4 pb-4">
                            <div class="d-flex gap-4 align-items-flex-start" style="margin-top: -60px;">
                                <!-- Profile Image -->
                                <div class="position-relative">
                                    <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : asset('logo/profile.png') }}"
                                        class="rounded-circle border-4 border-white shadow-sm"
                                        style="width:120px;height:120px;object-fit:cover;">

                                    <button type="button"
                                        class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 border-0 shadow"
                                        style="width:40px;height:40px" data-bs-toggle="modal"
                                        data-bs-target="#profileImageModal">
                                        <i class="fa fa-camera"></i>
                                    </button>
                                </div>

                                <!-- Profile Image Upload Modal -->
                                <div wire:ignore.self class="modal fade" id="profileImageModal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0 shadow">

                                            <div class="modal-header border-0">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="fa fa-image me-2 text-primary"></i> Change Profile Picture
                                                </h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body text-center">

                                                {{-- Preview --}}
                                                <div class="mb-3 text-center">

                                                    @if ($profile_image instanceof \Livewire\TemporaryUploadedFile)
                                                        {{-- New image preview --}}
                                                        <img src="{{ $profile_image->temporaryUrl() }}"
                                                            class="rounded-circle shadow"
                                                            style="width:120px;height:120px;object-fit:cover;">
                                                    @else
                                                        {{-- Existing image --}}
                                                        <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : asset('logo/profile.png') }}"
                                                            class="rounded-circle shadow"
                                                            style="width:120px;height:120px;object-fit:cover;">
                                                    @endif

                                                </div>


                                                {{-- Input --}}
                                                <input type="file" class="form-control" wire:model="profile_image"
                                                    accept="image/*">

                                                @error('profile_image')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror

                                            </div>

                                            <div class="modal-footer border-0">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Cancel
                                                </button>

                                                <button type="button" class="btn btn-primary"
                                                    wire:click="updateProfilePicture" wire:loading.attr="disabled">
                                                    <span wire:loading.remove>Save</span>
                                                    <span wire:loading>Saving...</span>
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Profile Info -->
                                <div class="flex-grow-1 pt-3">
                                    <h3 class="h4 fw-700 mb-1 text-white">{{ Auth::user()->name }}</h3>
                                    <p class="text-muted mb-3 d-flex gap-2 align-items-center">
                                        <span class="badge bg-light text-dark">{{ $roleName ?? 'User' }}</span>
                                        <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                            {{ ucfirst($user->status ?? 'inactive') }}
                                        </span>
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fa fa-envelope me-2"></i>{{ Auth::user()->email }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Profile Form Section -->
        <div class="row">
            <!-- PROFILE FORM SECTION -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header border-0 px-4 py-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                        <h5 class="card-title mb-0 fw-700 text-white">
                            <i class="fa fa-edit me-2"></i>Profile Information
                        </h5>
                    </div>

                    <div class="card-body p-4" wire:ignore.self>
                        <form>

                            <div class="row">

                                <!-- Full Name -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-600">
                                        <i class="fa fa-user me-2 text-primary"></i>Full Name
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                                        wire:model.defer="name">
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email (READ ONLY) -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-600">
                                        <i class="fa fa-envelope me-2 text-primary"></i>Email
                                    </label>
                                    <input type="email" class="form-control form-control-lg"
                                        value="{{ $email }}" readonly disabled>
                                    <small class="text-danger">
                                        <i class="fa fa-lock me-1"></i>Email cannot be changed
                                    </small>
                                </div>

                                <!-- Phone Number (EDITABLE) -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-600">
                                        <i class="fa fa-phone me-2 text-primary"></i>Phone Number
                                    </label>
                                    <input type="tel"
                                        class="form-control form-control-lg @error('phone_number') is-invalid @enderror"
                                        wire:model.defer="phone_number" placeholder="+255 7XX XXX XXX">
                                    @error('phone_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payroll (NEW FIELD) -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-600">
                                        <i class="fa fa-id-card me-2 text-primary"></i>Payroll Number
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg @error('payroll') is-invalid @enderror"
                                        wire:model.defer="payroll" placeholder="Enter payroll number">
                                    @error('payroll')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <!-- ACTIONS -->
                            <div class="d-flex gap-3 pt-4 border-top">
                                <button type="button" class="btn btn-primary btn-lg rounded-pill px-5"
                                    wire:click.prevent="updateProfile">
                                    <i class="fa fa-check me-2"></i>Save Changes
                                </button>

                                <button type="button" class="btn btn-danger btn-lg rounded-pill px-5"
                                    wire:click="resetField">
                                    <i class="fa fa-undo me-2"></i>Cancel
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>


            <!-- Right Sidebar -->
            <div class="col-lg-4">
                <!-- Account Security Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header  border-0 px-4 py-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                        <h6 class="card-title mb-0 fw-700 text-white">
                            <i class="fa fa-shield me-2 text-danger"></i>Security
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-3">
                            Keep your account secure by regularly updating your password.
                        </p>


                        <a href="#" class="btn btn-outline-danger btn-sm w-100 rounded-pill"
                            data-bs-toggle="modal" data-bs-target="#passwordResetModal">
                            <i class="fa fa-lock me-2"></i>Change Password
                        </a>
                    </div>
                </div>

                <!-- Account Info Card -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-light border-0 px-4 py-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                        <h6 class="card-title mb-0 fw-700 text-white">
                            <i class="fa fa-info-circle me-2 text-info"></i>Account Info
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Account Type</small>
                            <p class="mb-0 fw-600">{{ ucfirst($user->type ?? 'user') }}</p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Role</small>
                            <p class="mb-0 fw-600">{{ $roleName ?? 'N/A' }}</p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Account Status</small>
                            <p class="mb-0">
                                <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($user->status ?? 'inactive') }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <small class="text-muted d-block mb-1">Member Since</small>
                            <p class="mb-0 fw-600">
                                {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Reset Modal -->
    <div wire:ignore.self class="modal fade" id="passwordResetModal" data-backdrop="false" tabindex="-1"
        role="dialog" aria-labelledby="resetModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header text-white"
                    style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-radius: 8px 8px 0 0;">
                    <h5 class="modal-title fw-bold text-white" id="resetModalLabel">
                        <i class="fa fa-lock me-2"></i> Change Password
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body pt-4">

                    @if (session()->has('password_change_success'))
                        <div class="alert alert-success">
                            {{ session('password_change_success') }}
                        </div>
                    @endif

                    {{-- Email Display (Read-only) --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" class="form-control" value="{{ $user->email ?? 'N/A' }}" readonly
                            disabled>
                        <small class="text-muted d-block mt-1">Your registered email (cannot be changed)</small>
                    </div>

                    <hr class="my-4">

                    {{-- Current Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Current Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" wire:model.defer="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                id="currentPassword" placeholder="Enter your current password"
                                autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block mt-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    {{-- New Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" wire:model.defer="new_password"
                                class="form-control @error('new_password') is-invalid @enderror" id="newPassword"
                                placeholder="Enter new password (minimum 8 characters)" autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        @error('new_password')
                            <div class="invalid-feedback d-block mt-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Confirm Password <span
                                    class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" wire:model.defer="new_password_confirmation"
                                    class="form-control @error('new_password_confirmation') is-invalid @enderror"
                                    id="confirmPassword" placeholder="Confirm your new password"
                                    autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            @error('new_password_confirmation')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <small class="text-muted d-block mt-1">
                            Must be at least 8 characters and include upper & lower case letters, numbers and symbols.
                            Cannot match recent passwords or your email.
                        </small>


                        <!-- STRENGTH WRAPPER -->
                        <div class="mt-3" id="passwordStrengthWrapper" style="display:none;">

                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-bold text-muted">Password strength</small>
                                <span id="passwordStrengthLabel" class="badge rounded-pill"></span>
                            </div>

                            <div class="progress rounded-pill" style="height:8px;">
                                <div id="passwordStrengthBar" class="progress-bar" style="width:0%"></div>
                            </div>

                            <ul class="list-unstyled mt-3 small text-muted">
                                <li id="rule-length"><i class="fa fa-times text-danger me-2"></i>At least 8 characters
                                </li>
                                <li id="rule-case"><i class="fa fa-times text-danger me-2"></i>Upper & lower case</li>
                                <li id="rule-number"><i class="fa fa-times text-danger me-2"></i>One number</li>
                                <li id="rule-symbol"><i class="fa fa-times text-danger me-2"></i>One symbol</li>
                            </ul>
                        </div>
                    </div>


                    {{-- Info Alert --}}
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> After changing your password, you will be logged out automatically.
                        You can log in again with your new password.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                            aria-label="Close"></button>
                    </div>

                </div>
                <div class="modal-footer border-top pt-3">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="updatePasswordBtn"
                        onclick="window.dispatchEvent(new CustomEvent('setLoaderMessage',{detail:{title:'Updating password...', sub:'Please wait, do not refresh'}}))"
                        wire:click.prevent="changePassword" wire:loading.attr="disabled" class="btn btn-primary">

                        <span wire:loading.remove wire:target="changePassword">
                            <i class="fa fa-check me-2"></i> Update Password
                        </span>

                        <span wire:loading wire:target="changePassword">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Updating...
                        </span>
                    </button>

                </div>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            // Toggle password visibility
            document.addEventListener('DOMContentLoaded', function() {
                // helper to toggle
                function toggle(id, btnId) {
                    document.getElementById(btnId)?.addEventListener('click', function() {
                        const input = document.getElementById(id);
                        const icon = this.querySelector('i');
                        if (!input) return;
                        if (input.type === 'password') {
                            input.type = 'text';
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        } else {
                            input.type = 'password';
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    });
                }
                toggle('currentPassword', 'toggleCurrentPassword');
                toggle('newPassword', 'toggleNewPassword');
                toggle('confirmPassword', 'toggleConfirmPassword');
            });

            // Listen for logout event from Livewire
            document.addEventListener('livewire:initialized', () => {
                @this.on('logout-after-delay', () => {
                    setTimeout(() => {
                        // Logout using POST request to logout route (csrf token required)
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '/logout';
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') ?? '';
                        form.innerHTML = '<input type="hidden" name="_token" value="' + token + '">';
                        document.body.appendChild(form);
                        form.submit();
                    }, 1500);
                });

                @this.on('closePasswordModal', () => {
                    const modal = document.getElementById('passwordResetModal');
                    const bootstrapModal = bootstrap.Modal.getInstance(modal);
                    if (bootstrapModal) {
                        bootstrapModal.hide();
                    } else {
                        // try to hide via jQuery/Bootstrap fallback
                        $('#passwordResetModal').modal('hide');
                    }
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const passwordInput = document.getElementById('newPassword');
                const bar = document.getElementById('passwordStrengthBar');
                const label = document.getElementById('passwordStrengthLabel');
                const wrapper = document.getElementById('passwordStrengthWrapper');
                const submitBtn = document.getElementById('updatePasswordBtn');

                const rules = {
                    length: document.getElementById('rule-length'),
                    case: document.getElementById('rule-case'),
                    number: document.getElementById('rule-number'),
                    symbol: document.getElementById('rule-symbol'),
                };

                function resetUI() {
                    wrapper.style.display = 'none';
                    bar.style.width = '0%';
                    bar.className = 'progress-bar';
                    label.textContent = '';
                    submitBtn.disabled = true;
                }

                function setRule(el, passed) {
                    el.innerHTML = passed ?
                        '<i class="fa fa-check text-success me-2"></i>' + el.textContent :
                        '<i class="fa fa-times text-danger me-2"></i>' + el.textContent;
                }

                function updateStrength(password) {

                    if (!password.length) {
                        resetUI();
                        return;
                    }

                    wrapper.style.display = 'block';

                    let score = 0;
                    const hasLength = password.length >= 8;
                    const hasCase = /[A-Z]/.test(password) && /[a-z]/.test(password);
                    const hasNumber = /\d/.test(password);
                    const hasSymbol = /[\W_]/.test(password);

                    setRule(rules.length, hasLength);
                    setRule(rules.case, hasCase);
                    setRule(rules.number, hasNumber);
                    setRule(rules.symbol, hasSymbol);

                    if (hasLength) score++;
                    if (hasCase) score++;
                    if (hasNumber) score++;
                    if (hasSymbol) score++;

                    const levels = [{
                            label: 'Weak',
                            percent: 40,
                            color: 'danger',
                            allow: false
                        },
                        {
                            label: 'Fair',
                            percent: 60,
                            color: 'warning',
                            allow: false
                        },
                        {
                            label: 'Strong',
                            percent: 80,
                            color: 'info',
                            allow: true
                        },
                        {
                            label: 'Very Strong',
                            percent: 100,
                            color: 'success',
                            allow: true
                        },
                    ];

                    const level = levels[Math.max(0, score - 1)];

                    bar.style.width = level.percent + '%';
                    bar.className = `progress-bar bg-${level.color}`;
                    label.textContent = level.label;
                    label.className = `badge bg-${level.color}`;

                    submitBtn.disabled = !level.allow;
                }

                passwordInput.addEventListener('input', e => updateStrength(e.target.value));
                resetUI();
            });
        </script>
    @endpush

</div>
