<div x-data="data()" class="m-2">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6 ps-0 mx-2">
                    <h3>Change password</h3>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row g-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-0">
                            <div class="bg-light p-4 rounded-top">
                                <div class="d-flex align-items-center gap-4">
                                    <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : asset('logo/profile.png') }}" alt="Avatar" class="rounded-circle" style="width:84px;height:84px;object-fit:cover;border:4px solid #fff;box-shadow:0 6px 20px rgba(0,0,0,0.08)">
                                    <div>
                                       <h4 class="mb-1 fw-700">{{ auth()->user()?->name ?? 'User' }}</h4>
                                        <p class="mb-0 text-muted">Role: {{ $roleName }}</p>
                                    </div>
                                    <div class="ms-auto d-flex gap-2">
                                        <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#passwordResetModal">Change Password</button>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Email Address</label>
                                            <input type="email" class="form-control form-control-lg" value="{{ $user->email ?? 'N/A' }}" readonly disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-600">Phone Number</label>
                                            <input type="tel" class="form-control form-control-lg" value="{{ $user->phone_number ?? 'N/A' }}" readonly disabled>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-muted small mb-2">Account Status</p>
                                            <div>
                                                <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }} fw-600">{{ ucfirst($user->status ?? 'inactive') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="card border-0 bg-white shadow-none">
                                            <div class="card-body p-0 text-center">
                                                <img src="{{ asset('logo/profile.png') }}" alt="avatar" class="rounded-circle mb-3" style="width:110px;height:110px;object-fit:cover;border:3px solid #f1f5f9">
                                                <p class="mb-1 fw-600">Profile Image</p>
                                                <p class="text-muted small">Upload a square photo for best results.</p>
                                                <div class="d-grid">
                                                    <label class="btn btn-outline-primary btn-sm rounded-pill">
                                                        <i class="fa fa-camera me-2"></i>Upload
                                                        <input type="file" class="d-none">
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Reset Modal -->
    <div wire:ignore.self class="modal fade" id="passwordResetModal" data-backdrop="false" tabindex="-1" role="dialog"
        aria-labelledby="resetModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header bg-gradient text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
                    <h5 class="modal-title fw-bold" id="resetModalLabel">
                        <i class="fa fa-lock me-2"></i> Change Password
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <input type="email" class="form-control" value="{{ $user->email ?? 'N/A' }}" readonly disabled>
                        <small class="text-muted d-block mt-1">Your registered email (cannot be changed)</small>
                    </div>

                    <hr class="my-4">

                    {{-- Current Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Current Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" wire:model.defer="current_password" 
                                class="form-control @error('current_password') is-invalid @enderror" 
                                id="currentPassword" placeholder="Enter your current password" autocomplete="current-password">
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
                                class="form-control @error('new_password') is-invalid @enderror" 
                                id="newPassword" placeholder="Enter new password (minimum 8 characters)" autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        @error('new_password')
                            <div class="invalid-feedback d-block mt-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            Must be at least 8 characters and include upper & lower case letters, numbers and symbols. Cannot match recent passwords or your email.
                        </small>

                           <!-- STRENGTH WRAPPER -->
                        <div class="mt-3" id="passwordStrengthWrapper" style="display:none;">

                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-bold text-muted">Password strength</small>
                                <span id="passwordStrengthLabel"
                                      class="badge rounded-pill"></span>
                            </div>

                            <div class="progress rounded-pill" style="height:8px;">
                                <div id="passwordStrengthBar"
                                     class="progress-bar"
                                     style="width:0%"></div>
                            </div>

                            <ul class="list-unstyled mt-3 small text-muted">
                                <li id="rule-length"><i class="fa fa-times text-danger me-2"></i>At least 8 characters</li>
                                <li id="rule-case"><i class="fa fa-times text-danger me-2"></i>Upper & lower case</li>
                                <li id="rule-number"><i class="fa fa-times text-danger me-2"></i>One number</li>
                                <li id="rule-symbol"><i class="fa fa-times text-danger me-2"></i>One symbol</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" wire:model.defer="new_password_confirmation" 
                                class="form-control @error('new_password_confirmation') is-invalid @enderror" 
                                id="confirmPassword" placeholder="Confirm your new password" autocomplete="new-password">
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

                    {{-- Info Alert --}}
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> After changing your password, you will be logged out automatically. 
                        You can log in again with your new password.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                </div>
                <div class="modal-footer border-top pt-3">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                   <button type="button"
                        id="updatePasswordBtn"
                        onclick="window.dispatchEvent(new CustomEvent('setLoaderMessage',{detail:{title:'Updating password...', sub:'Please wait, do not refresh'}}))"
                        wire:click.prevent="changePassword"
                        wire:loading.attr="disabled"
                        class="btn btn-success">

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
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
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
document.addEventListener('livewire:initialized', () => {

    Livewire.on('logout-after-delay', () => {
        setTimeout(() => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('logout') }}";

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            form.innerHTML = `<input type="hidden" name="_token" value="${token}">`;
            document.body.appendChild(form);
            form.submit();
        }, 1500); // ⏱ delay kidogo user aone success
    });

});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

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
        el.innerHTML = passed
            ? '<i class="fa fa-check text-success me-2"></i>' + el.textContent
            : '<i class="fa fa-times text-danger me-2"></i>' + el.textContent;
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

        const levels = [
            { label: 'Weak', percent: 40, color: 'danger', allow: false },
            { label: 'Fair', percent: 60, color: 'warning', allow: false },
            { label: 'Strong', percent: 80, color: 'info', allow: true },
            { label: 'Very Strong', percent: 100, color: 'success', allow: true },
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