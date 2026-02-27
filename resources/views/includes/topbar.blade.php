<div class="page-header">
    <div class="header-wrapper row m-0">

        {{-- ================= Logo & Sidebar Toggle ================= --}}
        <div class="header-logo-wrapper col-auto p-0">
            <div class="logo-wrapper">
                <a href="{{ route('home') }}" title="Go to Dashboard">
                    <img class="img-fluid for-light" src="{{ asset('logo/logo-1.png') }}" alt="ZiPS Logo">
                    <img class="img-fluid for-dark" src="{{ asset('logo/logo.png') }}" alt="ZiPS Logo">
                </a>
            </div>
            <div class="toggle-sidebar" title="Toggle Sidebar">
                <svg class="sidebar-toggle">
                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-animation') }}"></use>
                </svg>
            </div>
        </div>

        {{-- ================= System Title ================= --}}
        <div class="left-header col-xxl-5 col-xl-6 col-md-4 col-auto box-col-6 p-0 bg-white">
            <div class="left-menu-header px-3">
                <h5 class="mb-0 fw-bold text-primary">
                    Zanzibar Education Sector Planning, Monitoring and Evaluation System (PM&E)
                </h5>
            </div>
        </div>

        {{-- ================= Right Navigation ================= --}}
        <div class="nav-right col-xxl-7 col-xl-6 col-auto ms-auto p-0">
            <ul class="nav-menus align-items-center">

                {{-- ===== Search ===== --}}
                <li class="serchinput">
                    <div class="serchbox" title="Search">
                        <svg><use href="{{ asset('assets/svg/icon-sprite.svg#fill-search') }}"></use></svg>
                    </div>
                    <div class="form-group search-form">
                        <input type="text" class="form-control" placeholder="Search..." aria-label="Search">
                    </div>
                </li>

                {{-- ===== Notifications ===== --}}
                @php
                    $user = auth()->user();
                    $notifications = $user?->unreadNotifications ?? collect();
                @endphp

                <li class="onhover-dropdown">
                    <div class="notification-box" title="Notifications">
                        <svg><use href="{{ asset('assets/svg/icon-sprite.svg#fill-Bell') }}"></use></svg>

                        @if($notifications->count())
                            <span class="badge rounded-pill badge-primary">
                                {{ $notifications->count() }}
                            </span>
                        @endif
                    </div>

                    <div class="onhover-show-div notification-dropdown p-3" style="min-width:320px; max-height:400px; overflow-y:auto;">
                        <h6 class="dropdown-title mb-3">Notifications</h6>

                        @forelse($notifications as $notification)
                            @php
                                $sender = $notification->data['sender'] ?? 'User';
                                $initials = collect(explode(' ', $sender))
                                    ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                    ->take(2)
                                    ->implode('');
                            @endphp

                            <a href="{{ $notification->data['url'] ?? '#' }}"
                               class="d-flex align-items-start gap-2 mb-3 text-decoration-none text-dark">

                                <div class="avatar bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center"
                                     style="width:40px; height:40px;">
                                    {{ $initials }}
                                </div>

                                <div class="flex-grow-1">
                                    <strong class="d-block">
                                        {{ $notification->data['body'] ?? 'Notification' }}
                                    </strong>
                                    <small class="text-muted">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </div>

                                <span class="activity-dot-primary mt-2"></span>
                            </a>
                        @empty
                            <p class="text-muted text-center mb-0">
                                No new notifications
                            </p>
                        @endforelse
                    </div>
                </li>

                {{-- ===== Dark / Light Mode ===== --}}
                <li>
                    <div class="mode active" title="Toggle Theme">
                        <svg><use href="{{ asset('assets/svg/icon-sprite.svg#fill-dark') }}"></use></svg>
                    </div>
                </li>

                {{-- ===== User Profile ===== --}}
                <li class="profile-nav onhover-dropdown p-0">
                    <div class="d-flex align-items-center profile-media">
                        <img class="b-r-10 img-40"
                             src="{{ $user->profile_image
                                    ? asset('storage/'.$user->profile_image)
                                    : asset('logo/user.png') }}"
                             alt="User Profile">

                        <div class="flex-grow-1 ms-2">
                            <span class="fw-semibold">
                                {{ trim($user->name ?? '') }}
                            </span>
                            <p class="mb-0 text-muted">
                                {{ $user->getRoleNames()->first() ?? 'User' }}
                            </p>
                        </div>
                    </div>

                    <ul class="profile-dropdown onhover-show-div">
                        <li>
                            <a href="{{ route('user-profile') }}">
                                <i class="fa fa-user mx-2"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('handover') }}">
                                <i class="fa fa-exchange mx-2"></i> Handover
                            </a>
                        </li>
                        <li>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#logoutSessionModal">
                                <i class="fa fa-sign-out mx-2 text-danger"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</div>

<!-- Include Logout Modal -->
@include('modals.confirm_logout_modal')
