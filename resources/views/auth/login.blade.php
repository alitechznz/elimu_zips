<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login — PM&E</title>

    <link rel="icon" href="{{ asset('logo/logo.png') }}">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-icons.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <style>
        body {
            background: #1C86A5;
            /* background: #1167b1; */
            font-family: "Inter", "Segoe UI", system-ui, sans-serif;
        }

        /* ===== LAYOUT ===== */
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 1000px;
            display: flex;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, .12);
            background: #fff;
        }

        /* ===== HERO / CAROUSEL ===== */
        .auth-hero {
            flex: 1.1;
            position: relative;
            background: #0f172a;
            color: #fff;
        }

        .auth-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(15, 23, 42, .15),
                    rgba(15, 23, 42, .45));
            z-index: 1;
        }

        .auth-hero .carousel,
        .auth-hero .carousel-inner,
        .auth-hero .carousel-item {
            height: 100%;
        }

        .hero-slide {
            height: 100%;
            background-size: cover;
            background-position: center;
            padding: 48px;
            display: flex;
            align-items: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 420px;
        }

        .kicker {
            display: inline-block;
            background: rgba(255, 255, 255, .25);
            color: #0f172a;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .hero-content h3 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 12px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, .35);
        }

        .hero-content p {
            color: rgba(255, 255, 255, .95);
            line-height: 1.6;
            text-shadow: 0 1px 4px rgba(0, 0, 0, .35);
        }

        /* ===== INDICATORS ===== */
        .carousel-indicators {
            z-index: 2;
        }

        .carousel-indicators [data-bs-target] {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .65);
        }

        .carousel-indicators .active {
            background: #fff;
        }

        /* ===== FORM ===== */
        .auth-form {
            flex: .9;
            padding: 42px 38px;
        }

        .auth-logo {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 18px;
        }

        .auth-logo img {
            height: 50px;
        }

        .auth-title {
            font-size: 18px;
            font-weight: 700;
            color: #012970;
        }

        .auth-sub {
            font-size: 14px;
            color: #64748b;
        }

        .input-icon {
            position: relative;
        }

        .input-icon .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
        }

        .input-icon .form-control {
            padding-left: 44px;
            height: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .btn-premium {
            height: 48px;
            background: linear-gradient(90deg, #1e40af, #2563eb);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-premium:disabled {
            background: #cbd5e1;
        }

        .auth-footer {
            margin-top: 26px;
            font-size: 13px;
            color: #64748b;
            text-align: center;
        }

        @media(max-width:991px) {
            .auth-card {
                flex-direction: column;
            }

            .auth-hero {
                height: 260px;
            }
        }
    </style>
</head>

<body>

    @php
        /* ===== PREPARE FALLBACK SLIDES ===== */
        $defaultSlides = collect([
            [
                'image' => asset('images/slider-2.jpg'),
                'kicker' => 'ZPC',
                'title' => 'Zanzibar Planning Commission',
                'desc' => 'Driving sustainable development through integrated planning.',
            ],
            [
                'image' => asset('images/slider-4.png'),
                'kicker' => 'ZiPS',
                'title' => 'Integrated Planning System',
                'desc' => 'Centralized platform for planning and coordination.',
            ],
        ]);

        $carouselSlides = $slides->count() ? $slides : $defaultSlides;
    @endphp

    <main class="auth-page">
        <div class="auth-card">

            <!-- ===== HERO / CAROUSEL ===== -->
            <div class="auth-hero">
                <div id="authCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel"
                    data-bs-interval="5000" data-bs-touch="true">

                    {{-- AUTO-HIDE INDICATORS IF ONLY ONE SLIDE --}}
                    @if ($carouselSlides->count() > 1)
                        <div class="carousel-indicators">
                            @foreach ($carouselSlides as $i => $slide)
                                <button type="button" data-bs-target="#authCarousel"
                                    data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="carousel-inner">

                        @foreach ($carouselSlides as $index => $slide)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="hero-slide"
                                    style="background-image:url('{{ $slides->count() ? asset('storage/' . $slide->image_path) : $slide['image'] }}')">

                                    {{-- <div class="hero-content">
      <span class="kicker">
        {{ $slides->count() ? ($slide->kicker ?? 'ZiPS') : $slide['kicker'] }}
      </span>
      <h3>
        {{ $slides->count() ? ($slide->title ?? '') : $slide['title'] }}
      </h3>
      <p>
        {{ $slides->count() ? ($slide->description ?? '') : $slide['desc'] }}
      </p>
    </div> --}}

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- ===== FORM ===== -->
            <div class="auth-form">
                <div class="auth-logo">
                    <img src="{{ asset('logo/logo-icon.png') }}">
                    <div>
                        <div class="auth-title">Zanzibar Education Sector Planning, Monitoring and Evaluation System (PM&E)</div>
                        <div class="auth-sub">Sign in to continue</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Login Failed</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="mb-3 input-icon">
                        <i class="bi bi-envelope icon" style="color: #003f7f; font-weight: bolder;"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control  @error('email') is-invalid @enderror" placeholder="Email address"
                            required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 input-icon">
                        <i class="bi bi-lock icon" style="color: #003f7f; font-weight: bolder;"></i>
                        <input type="password" name="password" id="password"
                            class="form-control  @error('password') is-invalid @enderror" placeholder="Password"
                            required>
                        <span class="password-toggle" id="togglePassword">
                            <i class="bi bi-eye" style="color: #003f7f; font-weight: bolder;"></i>
                        </span>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="remember-row">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <div>
                            {{-- @if (Route::has('password.request'))
                <a class="forgot-link" href="#">Forgot password?</a>
              @endif --}}
                        </div>
                    </div>

                    <button type="submit" class="btn-premium w-100" id="loginBtn" disabled>
                        <span class="btn-text">Sign In</span>
                        <span class="spinner-border spinner-border-sm d-none" id="loginSpinner"></span>
                    </button>
                </form>

                <div class="auth-footer">
                    Technical support:
                    <a href="mailto:zpc@planningznz.go.tz">pme@moez.go.tz</a><br>
                    © {{ date('Y') }} MoEZ — PM&E v1.0.0
                </div>
            </div>

        </div>
    </main>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const loginBtn = document.getElementById('loginBtn');
        const spinner = document.getElementById('loginSpinner');
        const btnText = document.querySelector('.btn-text');
        const loginForm = document.getElementById('loginForm');

        function validateForm() {
            // Check if account is LOCKED (not just general errors)
            let isAccountLocked = false;
            const alertText = document.querySelector('.alert-danger');

            if (alertText) {
                const text = alertText.textContent.toLowerCase();
                // Only lock form if it's a LOCK message, not general invalid credentials
                // Lock messages say: "temporarily locked" or "too many failed"
                isAccountLocked = text.includes('temporarily locked') || text.includes('too many failed');
            }

            if (isAccountLocked) {
                // ACCOUNT IS LOCKED - Disable everything
                email.disabled = true;
                password.disabled = true;
                loginBtn.disabled = true;
                loginBtn.style.opacity = '0.5';
                loginBtn.style.cursor = 'not-allowed';
                document.querySelector('.password-toggle').style.opacity = '0.5';
                document.querySelector('.password-toggle').style.cursor = 'not-allowed';
                return;
            }

            // NOT LOCKED - Allow normal input
            email.disabled = false;
            password.disabled = false;
            loginBtn.disabled = !(email.value.trim() && password.value.trim());
            loginBtn.style.opacity = loginBtn.disabled ? '0.7' : '1';
            loginBtn.style.cursor = loginBtn.disabled ? 'not-allowed' : 'pointer';
            document.querySelector('.password-toggle').style.opacity = '1';
            document.querySelector('.password-toggle').style.cursor = 'pointer';
        }

        email.addEventListener('input', validateForm);
        password.addEventListener('input', validateForm);

        document.getElementById('togglePassword').onclick = () => {
            if (!password.disabled) {
                password.type = password.type === 'password' ? 'text' : 'password';
            }
        };

        loginForm.onsubmit = () => {
            // Don't submit if account is locked
            const alertText = document.querySelector('.alert-danger');
            if (alertText && (alertText.textContent.toLowerCase().includes('temporarily locked') ||
                              alertText.textContent.toLowerCase().includes('too many failed'))) {
                return false;
            }

            loginBtn.disabled = true;
            spinner.classList.remove('d-none');
            btnText.textContent = 'Signing in...';
        };

        // Run validation on page load
        validateForm();
    </script>

</body>

</html>
