@extends('layouts.guest')

@section('content')
<style>
    .auth-logo {
        width: 90px;
        background: #fff;
        padding: 8px;
        border-radius: 50%;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .password-rules li {
        margin-bottom: 6px;
    }

    .password-rules .valid {
        color: #16a34a;
        font-weight: 600;
    }

    .password-rules .invalid {
        color: #dc2626;
    }

    /* 🔐 Password toggle button */
    .password-toggle-btn {
        background: #e5e7eb;
        border-left: 0;
        color: #1e3a8a;
        min-width: 48px;
    }

    .password-toggle-btn:hover {
        background: #dbeafe;
        color: #1e40af;
    }

    .input-group .form-control:focus + .password-toggle-btn {
        border-color: #3b82f6;
    }
</style>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-10 col-xl-9">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                {{-- HEADER --}}
                <div class="text-center py-4"
                     style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
                    <img src="{{ asset('logo/zpc.png') }}" class="auth-logo mb-2">
                    <h4 class="text-white fw-bold mb-0">Reset Your Password</h4>
                    <small class="text-white-50">Zanzibar Integrated Planning System</small>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <div class="row g-4">

                        {{-- PASSWORD RULES --}}
                        <div class="col-md-5">
                            <div class="p-4 h-100 rounded-3"
                                 style="background:#f8fafc;border-left:5px solid #1e3a8a;">
                                <h6 class="fw-bold mb-3 text-danger">
                                    <i class="fa fa-shield-alt me-2"></i>Password Requirements
                                </h6>

                                <ul class="password-rules list-unstyled small">
                                    <li id="rule-length" class="invalid">• At least 8 characters</li>
                                    <li id="rule-case" class="invalid">• Uppercase & lowercase letters</li>
                                    <li id="rule-number" class="invalid">• At least one number</li>
                                    <li id="rule-symbol" class="invalid">• At least one symbol</li>
                                </ul>

                                <div id="passwordStrengthWrapper" class="mt-4" style="display:none;">
                                    <div class="progress" style="height: 8px;">
                                        <div id="passwordStrengthBar" class="progress-bar"></div>
                                    </div>
                                    <span id="passwordStrengthLabel" class="badge mt-2"></span>
                                </div>
                            </div>
                        </div>

                        {{-- FORM --}}
                        <div class="col-md-7">
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">

                                {{-- EMAIL --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email"
                                           class="form-control form-control-lg bg-light text-dark"
                                           name="email"
                                           value="{{ $email ?? old('email') }}"
                                           readonly>
                                </div>

                                {{-- NEW PASSWORD --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">New Password</label>
                                    <div class="input-group">
                                        <input id="newPassword"
                                               type="password"
                                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                                               name="password"
                                               placeholder="Enter new password"
                                               required>

                                        <button type="button"
                                                class="btn password-toggle-btn"
                                                id="toggleNewPassword"
                                                aria-label="Toggle password visibility">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- CONFIRM PASSWORD --}}
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Confirm Password</label>
                                    <div class="input-group">
                                        <input id="confirmPassword"
                                               type="password"
                                               class="form-control form-control-lg"
                                               name="password_confirmation"
                                               placeholder="Confirm password"
                                               required>

                                        <button type="button"
                                                class="btn password-toggle-btn"
                                                id="toggleConfirmPassword"
                                                aria-label="Toggle password visibility">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                {{-- SUBMIT --}}
                                <div class="d-grid">
                                    <button id="updatePasswordBtn"
                                            type="submit"
                                            class="btn btn-lg text-white fw-semibold"
                                            style="background:linear-gradient(135deg,#1e3a8a,#3b82f6);"
                                            disabled>
                                        <i class="fa fa-key me-2"></i> Reset Password
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

                <div class="text-center py-3 border-top small text-muted">
                    © {{ date('Y') }} Zanzibar Planning Commission
                </div>

            </div>
        </div>
    </div>
</div>

{{-- PASSWORD JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    const password = document.getElementById('newPassword');
    const btn = document.getElementById('updatePasswordBtn');
    const bar = document.getElementById('passwordStrengthBar');
    const label = document.getElementById('passwordStrengthLabel');
    const wrapper = document.getElementById('passwordStrengthWrapper');

    const rules = {
        length: document.getElementById('rule-length'),
        case: document.getElementById('rule-case'),
        number: document.getElementById('rule-number'),
        symbol: document.getElementById('rule-symbol'),
    };

    function toggleRule(el, ok) {
        el.className = ok ? 'valid' : 'invalid';
    }

    password.addEventListener('input', e => {
        const v = e.target.value;

        if (!v) {
            wrapper.style.display = 'none';
            btn.disabled = true;
            return;
        }

        wrapper.style.display = 'block';

        const checks = {
            length: v.length >= 8,
            case: /[A-Z]/.test(v) && /[a-z]/.test(v),
            number: /\d/.test(v),
            symbol: /[\W_]/.test(v),
        };

        Object.keys(checks).forEach(k => toggleRule(rules[k], checks[k]));

        const score = Object.values(checks).filter(Boolean).length;

        const map = [
            { text:'Weak', color:'danger', percent:25, allow:false },
            { text:'Fair', color:'warning', percent:50, allow:false },
            { text:'Strong', color:'info', percent:75, allow:true },
            { text:'Very Strong', color:'success', percent:100, allow:true },
        ];

        const lvl = map[Math.max(0, score - 1)];
        bar.style.width = lvl.percent + '%';
        bar.className = 'progress-bar bg-' + lvl.color;
        label.textContent = lvl.text;
        label.className = 'badge bg-' + lvl.color;

        btn.disabled = !lvl.allow;
    });

    function toggle(inputId, btnId) {
        const input = document.getElementById(inputId);
        const btn = document.getElementById(btnId);
        const icon = btn.querySelector('i');

        btn.addEventListener('click', () => {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    }

    toggle('newPassword', 'toggleNewPassword');
    toggle('confirmPassword', 'toggleConfirmPassword');
});
</script>
@endsection
