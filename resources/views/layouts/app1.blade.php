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
   
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">
    <!-- sweet alert -->
    <link rel="stylesheet" href="{{ asset('sweetalert2/dist/sweetalert2.min.css') }}">
    <!-- In head section, add Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <!-- <style>[x-cloak]{display:none !important;}</style> -->

    <!-- App css-->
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
    </style>
    @stack('styles')
    @livewireStyles
</head>
{{--  <body onload="startTime()" class="light"> --}}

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
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Page Header Start-->
        @include('includes.topbar')
        <!-- Global full-page Livewire loader (HIDDEN by default) -->
        <div id="global-livewire-loader" wire:loading.flex
            style="
            position: fixed;
            inset: 0;
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(4px);
            z-index: 10560;
            display: none;
            align-items: center;
            justify-content: center;
        ">
            <div class="text-center">
                <div class="spinner-border text-primary mb-3" style="width:3rem;height:3rem;"></div>
                <h6 id="global-loader-title" class="fw-bold text-primary mb-0">
                    Updating password...
                </h6>
                <small id="global-loader-sub" class="text-muted">
                    Please wait, do not refresh
                </small>
            </div>
        </div>
        <!-- Page Body Start-->

        <div class="page-body-wrapper">
            <!-- Page Sidebar Start-->
            @include('includes.sidebar')
            <!-- Page Sidebar Ends-->
            <div class="page-body">
                <!-- Livewire Global Progress Bar -->
                <div id="lwTopProgress" class="progress"
                    style="position:fixed;top:0;left:0;width:100%;height:4px;z-index:9999;display:none;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:100%"></div>
                </div>
                @yield('content')
                {{ $slot ?? '' }}
                <!-- Container-fluid Ends-->
            </div>
            <!-- footer start-->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 p-0 footer-copyright">
                            <p class="mb-0">
                            <p>Copyright {{ date('Y') }} © Zanzibar Planning Commission ZPC</p>
                            </p>
                        </div>
                        <div class="col-md-6 p-0">
                            <p class="heart mb-0">v 1.0.0</p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>


    <script>
        // Dynamic loader message control. Pages/components can dispatch:
        // window.dispatchEvent(new CustomEvent('setLoaderMessage',{detail:{title:'Updating password...', sub:'Please wait'}}));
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

            // Reset to defaults after Livewire finishes processing
            document.addEventListener('livewire:message.processed', function() {
                if (titleEl) titleEl.textContent = defaultTitle;
                if (subEl) subEl.textContent = defaultSub;
            });
        })();
    </script>

    <!-- latest jquery-->
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <!-- Bootstrap js-->
    <script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <!-- scrollbar js-->
    <script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
    <!-- Sidebar jquery-->
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <!-- Plugins JS start-->
    <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
    <script src="{{ asset('assets/js/sidebar-pin.js') }}"></script>
    
    <script src="{{ asset('assets/js/height-equal.js') }}"></script>
    <script src="{{ asset('assets/js/typeahead/handlebars.js') }}"></script>
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
    <!-- Plugins JS Ends-->

    <!-- Theme js-->
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
    <!-- Plugin used-->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentUrl = window.location.href; // Pata URL ya sasa kamili
            let menuLinks = document.querySelectorAll(".sidebar-list a"); // Chagua links zote
            let subMenuLinks = document.querySelectorAll(".sidebar-submenu li"); // Chagua list zote

            menuLinks.forEach(link => {
                if (link.href === currentUrl || link.href === currentUrl.replace(/\/$/, "")) {
                    link.classList.add("active-a"); // Ongeza class active kwenye link
                    let parentLi = link.closest(".sidebar-list"); // Pata parent li
                    if (parentLi) {
                        parentLi.classList.add(
                        "active-menu"); // Ongeza class active-menu kwenye sidebar-list
                    }
                }
            });
        });

        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select an option",
                allowClear: true,
                width: '100%' // Adjusts width to fit its container
            });
        });
    </script>
    <!-- Alert -->
    <script src="{{ asset('sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        //Sweet alert for livewire
        var toastMixin = Swal.mixin({
            toast: true,
            animation: false,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        window.addEventListener('swal:success', event => {
            toastMixin.fire({
                animation: true,
                icon: 'success',
                title: '<b style="font-size:12pt!important; margin-left: 10px;">' + event.detail.title +
                    '</b>'
            });
        })

        window.addEventListener('swal:info', event => {
            toastMixin.fire({
                animation: true,
                icon: 'success',
                title: '<b style="font-size:12pt!important; margin-left: 10px;">' + event.detail.title +
                    '</b>'
            });
        })

        window.addEventListener('swal:error', event => {
            toastMixin.fire({
                animation: true,
                icon: 'error',
                title: '<b style="font-size:12pt!important; margin-left: 10px;">' + event.detail.title +
                    '</b>'
            });
        })

        @if (Session::has('success'))
            toastMixin.fire({
                animation: true,
                icon: 'success',
                title: '<b style="font-size:12pt!important; margin-left: 10px;">{{ Session::get('success') }}</b>'
            });
            @php
                Session::forget('success');
            @endphp
        @endif

        @if (Session::has('warning'))
            toastMixin.fire({
                animation: true,
                icon: 'error',
                title: '<b style="font-size:12pt!important; margin-left: 10px;">{{ Session::get('warning') }}</b>'
            });
            @php
                Session::forget('warning');
            @endphp
        @endif
    </script>
    <script>
        document.addEventListener('livewire:init', () => {
            const bar = document.getElementById('lwTopProgress');
            if (!bar) return;

            const show = () => {
                bar.style.display = 'block';
            };
            const hide = () => {
                bar.style.display = 'none';
            };

            // Livewire v3: show bar on any request, hide when finishes
            Livewire.hook('request', ({
                respond,
                succeed,
                fail
            }) => {
                show();

                succeed(() => hide());
                fail(() => hide());
                respond(() => {
                    // respond fires before succeed sometimes; keep bar until succeed/fail
                });
            });
        });
    </script>

    @stack('scripts')
    @livewireScripts

    @include('layouts.logout_session_modal')
    <!-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

</body>

</html>
