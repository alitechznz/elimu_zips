{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Crocs admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Crocs admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{ asset('logo/logo.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('logo/logo.png') }}" type="image/x-icon">
    <title>ZiPS</title>

    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link
        href="https://fonts.googleapis.com/css2?family=Lexend:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/font-awesome.css') }}">

    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/scrollbar.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
    <!-- Plugins css Ends-->

    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">

    <!-- sweet alert -->
    <link rel="stylesheet" href="{{ asset('sweetalert2/dist/sweetalert2.min.css') }}">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Tom Select -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet"> --}}
    <!-- Tom Select -->
    {{-- <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script> --}}

    <style>
        .table th {
            padding-left: 10px;
            padding-right: 10px;
        }

        .table td {
            padding-left: 10px;
            padding-right: 10px;
        }

        .required {
            color: red;
        }

        .active-menu {
            background-color: #E1E5F9 !important;
            border-radius: 5px;
        }

        .global-loader-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.85);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .global-loader-card {
            background: #ffffff;
            padding: 2rem 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            text-align: center;
            animation: fadeInScale 0.25s ease;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
    <style>
    :root{
        --brand: #1C86A5;
        --brand-dark: #166e86;   /* hover/darker */
        --brand-soft: rgba(28,134,165,.12);
        --white: #ffffff;
    }

    /* =======================
        TOP HEADER
    ======================= */
    .page-header,
    .page-header .header-wrapper{
        background: var(--white) !important; /* we keep white header background */
    }

    /* Force header title text to brand */
    .page-header .left-menu-header h5,
    .page-header .left-menu-header h5.text-primary{
        color: var(--brand) !important;
    }

    /* icons/badges in header */
    .page-header .badge-primary{
        background: var(--brand) !important;
    }
    .page-header .notification-box svg,
    .page-header .mode svg,
    .page-header .serchbox svg{
        color: var(--brand) !important;
        fill: var(--brand) !important;
    }

    /* =======================
        SIDEBAR BACKGROUND
    ======================= */
    .sidebar-wrapper,
    .sidebar-main,
    .sidebar-wrapper .logo-wrapper,
    .sidebar-wrapper .logo-icon-wrapper{
        background: var(--brand) !important;
    }

    /* Sidebar text + icons */
    .sidebar-wrapper .sidebar-link,
    .sidebar-wrapper .sidebar-title,
    .sidebar-wrapper .sidebar-submenu li a,
    .sidebar-wrapper .sidebar-main-title h6,
    .sidebar-wrapper .pin-title h6{
        color: #fff !important;
    }

    .sidebar-wrapper .sidebar-link svg,
    .sidebar-wrapper .sidebar-link i{
        stroke: #fff !important;
        color: #fff !important;
    }

    /* =======================
        ACTIVE + HOVER STATES
    ======================= */
    /* Active item background (instead of that #E1E5F9) */
    .active-menu,
    .sidebar-wrapper .sidebar-list.bg-active,
    .sidebar-wrapper a.bg-active{
        background: rgba(255,255,255,.18) !important;
        border-radius: 10px !important;
    }

    /* Hover */
    .sidebar-wrapper .sidebar-list > a:hover,
    .sidebar-wrapper .sidebar-submenu li a:hover{
        background: rgba(255,255,255,.14) !important;
        border-radius: 10px !important;
    }

    /* Optional: make submenu open item more visible */
    .sidebar-wrapper .sidebar-submenu li a.bg-active{
        background: rgba(255,255,255,.22) !important;
    }

    /* =======================
        BUTTONS (GLOBAL)
    ======================= */
    .btn-primary,
    .badge-primary,
    .bg-primary,
    .text-primary{
        /* NOTE: text-primary is handled above for header title.
           If you want keep default .text-primary elsewhere, remove this line */
    }

    .btn-primary{
        background: var(--brand) !important;
        border-color: var(--brand) !important;
    }

    .btn-primary:hover,
    .btn-primary:focus{
        background: var(--brand-dark) !important;
        border-color: var(--brand-dark) !important;
    }

    /* If you have custom action buttons inside sidebar */
    .toggle-sidebar svg.sidebar-toggle{
        stroke: var(--brand) !important;
    }

    /* =======================
   SIDEBAR SECTION TITLES (REMOVE BLACK)
======================= */
.sidebar-wrapper .sidebar-main-title,
.sidebar-wrapper .sidebar-main-title > div,
.sidebar-wrapper .sidebar-main-title h6,
.sidebar-wrapper .pin-title,
.sidebar-wrapper .pin-title h6{
    background: transparent !important;     /* ondoka black */
    color: #fff !important;                 /* white strong */
    font-weight: 800 !important;            /* strong */
    letter-spacing: .4px;
}

/* baadhi ya templates huwa zinaweka "chip" background kwenye h6 */
.sidebar-wrapper .sidebar-main-title h6,
.sidebar-wrapper .pin-title h6{
    padding: 10px 14px !important;
    margin: 10px 10px 6px !important;
    border-radius: 10px !important;
    background: rgba(255,255,255,.12) !important;  /* inaonekana nice juu ya teal */
}

/* ensure ALL sidebar text links are white strong */
.sidebar-wrapper .sidebar-links a,
.sidebar-wrapper .sidebar-link span,
.sidebar-wrapper .sidebar-submenu li a{
    color: #fff !important;
    font-weight: 600 !important;
    opacity: .98;
}

/* icons also white */
.sidebar-wrapper svg,
.sidebar-wrapper i,
.sidebar-wrapper .stroke-icon,
.sidebar-wrapper .fill-icon{
    color: #fff !important;
    stroke: #fff !important;
    fill: #fff !important;
}

/* active / hover (optional nicer) */
.sidebar-wrapper .sidebar-list.active-menu,
.sidebar-wrapper .sidebar-list.bg-active,
.sidebar-wrapper a.bg-active{
    background: rgba(255,255,255,.18) !important;
    border-radius: 12px !important;
}
.sidebar-wrapper .sidebar-list > a:hover,
.sidebar-wrapper .sidebar-submenu li a:hover{
    background: rgba(255,255,255,.14) !important;
    border-radius: 12px !important;
}
</style>

    @stack('styles')
    @livewireStyles
</head>

<body>
    <!-- loader starts-->
    <div class="loader-wrapper">
        <div class="loader">
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
            <div class="box"></div>
        </div>
    </div>
    <!-- loader ends-->

    <div class="tap-top"><i data-feather="chevrons-up"></i></div>

    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        @include('includes.topbar')

        <!-- Global full-page Livewire loader -->
        <div id="global-livewire-loader" wire:loading.flex
            style="position: fixed; inset: 0; background: rgba(255,255,255,0.75); backdrop-filter: blur(4px);
                z-index: 10560; display: none; align-items: center; justify-content: center;">
            <div class="text-center">
                <div class="spinner-border text-primary mb-3" style="width:3rem;height:3rem;"></div>
                <h6 id="global-loader-title" class="fw-bold text-primary mb-0">Processing...</h6>
                <small id="global-loader-sub" class="text-muted">Please wait, do not refresh</small>
            </div>
        </div>

        <div class="page-body-wrapper">
            @include('includes.sidebar')

            <div class="page-body">
                <!-- Livewire Global Progress Bar -->
                <div id="lwTopProgress" class="progress"
                    style="position:fixed;top:0;left:0;width:100%;height:4px;z-index:9999;display:none;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:100%"></div>
                </div>

                @yield('content')
                {{ $slot ?? '' }}
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 p-0 footer-copyright">
                            <p class="mb-0">Copyright {{ date('Y') }} © Ministry of Education and Vocational Training Zanzibar (MoEZ)</p>
                        </div>
                        <div class="col-md-6 p-0">
                            <p class="heart mb-0">v 1.0.0</p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- ====== BASE SCRIPTS (NO dashboard charts here) ====== -->

    <script>
        // Dynamic loader message control
        (function() {
            const titleEl = document.getElementById('global-loader-title');
            const subEl = document.getElementById('global-loader-sub');
            const defaultTitle = titleEl?.textContent || 'Processing...';
            const defaultSub = subEl?.textContent || 'Please wait, do not refresh';

            window.addEventListener('setLoaderMessage', function(e) {
                const d = e.detail || {};
                if (titleEl) titleEl.textContent = d.title || d.message || defaultTitle;
                if (subEl) subEl.textContent = d.sub || defaultSub;
            });

            // (your old hook) - keep
            document.addEventListener('livewire:message.processed', function() {
                if (titleEl) titleEl.textContent = defaultTitle;
                if (subEl) subEl.textContent = defaultSub;
            });
        })();
    </script>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
    <script src="{{ asset('assets/js/sidebar-pin.js') }}"></script>

    <script src="{{ asset('assets/js/height-equal.js') }}"></script>
    <script src="{{ asset('assets/js/typeahead/handlebars.js') }}"></script>

    <script src="{{ asset('assets/js/script.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>

    <script src="{{ asset('sweetalert2/dist/sweetalert2.min.js') }}"></script>

    <script>
        // Active sidebar link
        document.addEventListener("DOMContentLoaded", function() {
            const currentUrl = window.location.href.replace(/\/$/, "");
            const menuLinks = document.querySelectorAll(".sidebar-list a");

            menuLinks.forEach(link => {
                const href = (link.href || '').replace(/\/$/, "");
                if (href === currentUrl) {
                    link.classList.add("active-a");
                    const parentLi = link.closest(".sidebar-list");
                    if (parentLi) parentLi.classList.add("active-menu");
                }
            });
        });
    </script>

    <script>
        // Sweet alert for livewire
        const toastMixin = Swal.mixin({
            toast: true,
            animation: false,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        window.addEventListener('swal:success', event => {
            toastMixin.fire({
                animation: true,
                icon: 'success',
                title: '<b style="font-size:10pt!important; margin-left: 10px;">' + event.detail.title +
                    '</b>'
            });
        });

        window.addEventListener('swal:info', event => {
            toastMixin.fire({
                animation: true,
                icon: 'info',
                title: '<b style="font-size:10pt!important; margin-left: 10px;">' + event.detail.title +
                    '</b>'
            });
        });

        window.addEventListener('swal:error', event => {
            toastMixin.fire({
                animation: true,
                icon: 'error',
                title: '<b style="font-size:10pt!important; margin-left: 10px;">' + event.detail.title +
                    '</b>'
            });
        });

        @if (Session::has('success'))
            toastMixin.fire({
                animation: true,
                icon: 'success',
                title: '<b style="font-size:10pt!important; margin-left: 10px;">{{ Session::get('success') }}</b>'
            });
            @php Session::forget('success'); @endphp
        @endif

        @if (Session::has('warning'))
            toastMixin.fire({
                animation: true,
                icon: 'warning',
                title: '<b style="font-size:10pt!important; margin-left: 10px;">{{ Session::get('warning') }}</b>'
            });
            @php Session::forget('warning'); @endphp
        @endif
    </script>

    {{-- ✅ IMPORTANT: Livewire scripts must be BEFORE stack scripts --}}
    @livewireScripts

    <script>
        // Livewire progress bar (v3)
        document.addEventListener('livewire:init', () => {
            const bar = document.getElementById('lwTopProgress');
            if (!bar) return;

            const show = () => {
                bar.style.display = 'block';
            };
            const hide = () => {
                bar.style.display = 'none';
            };

            Livewire.hook('request', ({
                succeed,
                fail
            }) => {
                show();
                succeed(() => hide());
                fail(() => hide());
            });
        });
    </script>

    <script>
        /**
         * ✅ Global Select2 init + ✅ Livewire v3 SAFE re-init + ✅ Binder helper
         * - init all .select2
         * - re-init after Livewire morph (v3)
         * - provide ZiPS.bindSelect2(componentId, selector, prop, afterChange)
         */
        document.addEventListener('livewire:init', () => {

            // ===== safe init =====
            const ensureSelect2 = (el, opts = {}) => {
                if (!el || !el.length) return null;

                // if already select2, destroy then rebuild (Livewire morph fix)
                if (el.hasClass('select2-hidden-accessible')) {
                    el.off('.zips');
                    el.select2('destroy');
                }

                el.select2(Object.assign({
                    placeholder: "Select an option",
                    allowClear: true,
                    width: '100%',
                }, opts));

                return el;
            };

            const initSelect2 = () => {
                $('.select2').each(function() {
                    ensureSelect2($(this));
                });
            };

            // Expose helper globally
            window.ZiPS = window.ZiPS || {};

            window.ZiPS.bindSelect2 = (componentId, selector, prop, afterChange = null) => {
                const el = ensureSelect2($(selector));
                if (!el) return;

                const c = window.Livewire?.find(componentId);
                if (!c) return;

                // restore value from Livewire -> UI
                const current = c.get(prop);
                if (current !== null && current !== '' && typeof current !== 'undefined') {
                    el.val(String(current)).trigger('change.select2');
                }

                // set Livewire on change
                el.off('change.zips').on('change.zips', function() {
                    const v = $(this).val();
                    c.set(prop, v);
                    if (typeof afterChange === 'function') afterChange(v, c);
                });
            };

            // 1) init on first load
            initSelect2();

            // 2) Livewire v3 morph hooks (IMPORTANT)
            Livewire.hook('morph.updated', () => initSelect2());
            Livewire.hook('commit', ({
                succeed
            }) => succeed(() => initSelect2()));
        });
    </script>

    {{-- ✅ Now page-level scripts go here, after Livewire is ready --}}
    @stack('scripts')


    {{-- GLOBAL LIVEWIRE LOADING OVERLAY --}}
    <div wire:loading.delay class="global-loader-overlay">
        <div class="global-loader-card">
            <div class="spinner-border text-primary" role="status"></div>
            <div class="mt-3 fw-semibold text-primary">
                Processing, please wait...
            </div>
        </div>
    </div>

    @include('layouts.logout_session_modal')
</body>

</html>
