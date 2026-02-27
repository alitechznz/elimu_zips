<div class="sidebar-wrapper" data-layout="fill-svg">
    <div>
        <div class="logo-wrapper">
            <a href="javascript:void(0)">
                <img class="img-fluid" src="{{ asset('logo/logo.png') }}" alt="">
            </a>
            <div class="toggle-sidebar">
                <svg class="sidebar-toggle">
                    <use href="{{ asset('assets/svg/icon-sprite.svg#toggle-icon') }}"></use>
                </svg>
            </div>
        </div>
        <div class="logo-icon-wrapper">
            <a href="/">
                <img class="img-fluid" src="{{ asset('logo/logo.png') }}" alt="">
            </a>
        </div>
        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow">
                <i data-feather="arrow-left"></i>
            </div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn">
                        <a href="/">
                            <img class="img-fluid" src="{{ asset('logo/logo.png') }}" alt="">
                        </a>
                        <div class="mobile-back text-end">
                            <span>Back</span>
                            <i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
                        </div>
                    </li>
                    <li class="pin-title sidebar-main-title">
                        <div><h6>Pinned</h6></div>
                    </li>
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-home') }}"></use>
                            </svg>
                            <span>Dashboard </span>
                        </a>

                        <ul class="sidebar-submenu">
                            <li><a href="{{ route('home') }}">Planning Dashboard</a></li>
                            <li><a href="{{ route('monitoring-dashboard') }}">Monitoring & Evaluation</a></li>

                        </ul>
                    </li>

                    @canany(['view region', 'view district', 'view shehia'])
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title @if(request()->routeIs('regions')) active @endif" href="javascript:void(0)">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-maps') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-maps') }}"></use>
                                </svg>
                                <span >Location</span>
                            </a>
                            <ul class="sidebar-submenu">
                                @can('view region')
                                    <li><a href="{{ route('regions') }}" @if(request()->routeIs('regions')) class="active" @endif>Region</a></li>
                                @endcan
                                @can('view district')
                                    <li><a href="{{ route('districts') }}">District</a></li>
                                @endcan
                                @can('view shehia')
                                    <li><a href="{{ route('shehias') }}">Shehia</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany



                    @canany(['view ministry', 'view department', 'view institution', 'view rd committee', 'view municipal council','view screening question', 'view appraisal question', 'view source of finance', 'view zpc calendar', 'view budget form', 'view unit value', 'view financial particular', 'view sector'])
                        <li class="sidebar-main-title">
                            <div><h6>Setup</h6></div>
                        </li>
                        @canany(['view screening question', 'view appraisal question', 'view source of finance', 'view zpc calendar', 'view budget form', 'view unit value', 'view financial particular', 'view sector'])
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-knowledgebase') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-knowledgebase') }}"></use>
                                    </svg>
                                    <span class="">Basic Setup</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @can('view screening question')
                                        <li><a href="{{ route('project-questions') }}">Screening Questions</a></li>
                                    @endcan
                                    @can('view appraisal question')
                                        <li><a href="{{ route('appraisal-questions') }}">Appraisal Questions</a></li>
                                    @endcan
                                    @can('view source of finance')
                                        <li><a href="{{ route('source-financings') }}">Source of Finance</a></li>
                                    @endcan
                                    @can('view zpc calendar')
                                        <li><a href="{{ route('project-calendars') }}">ZPC Calendar</a></li>
                                    @endcan
                                    @can('view budget form')
                                        <li><a href="{{ route('budget-terms') }}">Financial Year</a></li>
                                    @endcan
                                    @can('view unit value')
                                        <li><a href="{{ route('unit-values') }}">Unit Values</a></li>
                                    @endcan
                                    @can('view financial particular')
                                        <li><a href="{{ route('finance-particulars') }}">Financial Particulars</a></li>
                                    @endcan
                                    @can('view sector')
                                        <li><a href="{{ route('sectors') }}">Sectors</a></li>
                                    @endcan
                                    @can('role permission')
                                        <li><a href="{{ route('imageslide') }}">Slide Image(s)</a></li>
                                    @endcan
                                    @can('view sector')
                                        <li><a href="{{ route('sponsors') }}">Development Partner</a></li>
                                    @endcan

                                </ul>
                            </li>
                        @endcanany
                        @canany(['view ministry', 'view institution', 'view department', 'view rd committee', 'view municipal council'])
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title " href="javascript:void(0)">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-knowledgebase') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-knowledgebase') }}"></use>
                                </svg>
                                <span class="">M<small>DA</small> / L<small>GA</small>'s Setup</span>
                            </a>
                            <ul class="sidebar-submenu">
                                @can('view ministry')
                                <li><a href="{{ route('ministry') }}">Ministries</a></li>
                                @endcan
                                @can('view institution')
                                <li><a href="{{ route('institutions') }}">Institutions</a></li>
                                @endcan
                                @can('view department')
                                <!-- <li><a href="{{ route('departments') }}">Departments</a></li> -->
                                @endcan
                                @can('view rd committee')
                                <!-- {{-- <li><a href="{{ route('divisions') }}">Division</a></li> --}} -->
                                <!-- <li><a href="{{ route('rd-committees') }}">RD Committees</a></li> -->
                                @endcan
                                @can('view municipal council')
                                <!-- <li><a href="{{ route('municipal-council') }}">Municipal Council</a></li> -->
                                @endcan
                                {{-- <li><a href="{{ route('shehia-committees') }}">Shehia Committee</a></li> --}}
                            </ul>
                        </li>
                        @endcanany
                    @endcanany

                    @canany(["national long term","national middle term","national short term", 'international plan', 'regional plan'])
                        <li class="sidebar-main-title">
                            <div><h6>Plan</h6></div>
                        </li>
                        @canany(['national long term', 'national short term', 'national middle term'])
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="{{ route('national-plan') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-task') }}"></use>
                                    </svg>
                                    <span>National Plan</span>
                                </a>
                            </li>
                        @endcanany
                        @can('regional plan')
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="{{ route('regional-plan') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-task') }}"></use>
                                    </svg>
                                    <span>Regional Plan</span>
                                </a>
                            </li>
                        @endcan
                        @can('international plan')
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="{{ route('internation-plan') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-task') }}"></use>
                                    </svg>
                                    <span>Internation Plan</span>
                                </a>
                            </li>
                        @endcan
                    @endcanany

                    @canany(['view concept note', 'view concept note approval', 'view project proposal'])
                        <li class="sidebar-main-title">
                            <div><h6>Program Management</h6></div>

                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="{{ route('programs') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-message') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-message') }}"></use>
                                </svg>
                                <span class="">Programs</span>
                            </a>
                    @endcanany

                    @canany(["view concept note", "view concept note approval", "view project proposal"])
                        <li class="sidebar-main-title">
                            <div><h6>Project Management</h6></div>
                        </li>
                        @canany(["view concept note", "view concept note approval"])
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-to-do') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-to-do') }}"></use>
                                    </svg>
                                    <span class="">Concept Notes</span>
                                </a>
                                <ul class="sidebar-submenu">
                                    @can('view concept note')
                                    <li><a href="{{ route('concept-note-list') }}">Concept Note List</a></li>
                                    @endcan
                                    @can('view concept note approval')
                                    <li><a href="{{ route('concept-note-approved')}}">Concept Note Approved</a></li>
                                    @endcan
                                    {{-- <li><a href="{{ route('concept-note-screening-list') }}">Screening List</a></li> --}}
                                    {{-- <li><a href="{{ route('concept-note-decision') }}">Concept Note Decision</a></li> --}}
                                </ul>
                            </li>
                        @endcanany
                        @canany(['view project proposal'])
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                @can('view project proposal')
                                    <a class="sidebar-link sidebar-title" href="{{ route('proposal-list')}}">
                                        <svg class="stroke-icon">
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-to-do') }}"></use>
                                        </svg>
                                        <svg class="fill-icon">
                                            <use href="{{ asset('assets/svg/icon-sprite.svg#fill-to-do') }}"></use>
                                        </svg>
                                        <span class="">Project Proposal</span>
                                    </a>
                                @endcan

                            </li>
                        @endcanany

                        @can('request implementation')
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-to-do') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-to-do') }}"></use>
                                </svg>
                                <span class="">Implementation</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="{{ route('view-request-implementations') }}">Domestic Financing</a></li>
                                <li><a href="{{ route('implementation-requests-donor') }}">External Financing</a></li>
                            </ul>

                        </li>
                        @endcan
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-layout') }}"></use>
                                </svg>
                                <span class="">Projects</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="{{ route('project-list') }}">Project list</a></li>
                                <li><a href="{{ route('off-budget') }}">OFF Budget</a></li>
                                {{-- <li><a href="{{ route('lga-project-concept-note') }}">LGA's Concept Note</a></li>
                                <li><a href="{{ route('lga-approve-list') }}">Approve List</a></li> --}}
                                <li><a href="{{ route('projects.ppp') }}">PPP Projects</a></li>
                                <li><a href="{{ route('projects.investment') }}">Investment Projects</a></li>
                                <li><a href="{{ route('projects.wabunge') }}">Wabunge & Wawakilishi Projects</a></li>
                                <li><a href="{{ route('projects.ngo') }}">NGO Projects</a></li>

                                <li><a href="{{ route('lga-challeges') }}">LGA's Challenge</a></li>
                            </ul>
                        </li>

                    @endcanany

{{--                        @canany(['view region', 'view district', 'view shehia'])--}}
{{--                            <li class="sidebar-list">--}}
{{--                                <i class="fa fa-thumb-tack"></i>--}}
{{--                                <a class="sidebar-link sidebar-title @if(request()->routeIs('regions')) active @endif" href="javascript:void(0)">--}}
{{--                                    <svg class="stroke-icon">--}}
{{--                                        <use href="../assets/svg/icon-sprite.svg#stroke-maps"></use>--}}
{{--                                    </svg>--}}
{{--                                    <svg class="fill-icon">--}}
{{--                                        <use href="../assets/svg/icon-sprite.svg#fill-maps"></use>--}}
{{--                                    </svg>--}}
{{--                                    <span >LGAs Project</span>--}}
{{--                                </a>--}}
{{--                                <ul class="sidebar-submenu">--}}
{{--                                    @can('view region')--}}
{{--                                        <li><a href="{{ route('lga-challenges') }}" >Add Challenges</a></li>--}}
{{--                                    @endcan--}}
{{--                                    @can('view district')--}}
{{--                                        <li><a href="{{ route('lga-concept-note') }}">Concept Note</a></li>--}}
{{--                                    @endcan--}}
{{--                                    @can('view shehia')--}}
{{--                                        <li><a href="{{ route('lga-project-list') }}">Approval Project</a></li>--}}
{{--                                    @endcan--}}
{{--                                </ul>--}}
{{--                            </li>--}}
{{--                        @endcanany--}}


                    @canany(['view project financial'])
                    <li class="sidebar-main-title">
                        <div><h6>Funding Disbursed</h6></div>
                    </li>


                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('domestic-financings') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-message') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-message') }}"></use>
                            </svg>
                            <span class="">Domestic Financing</span>
                        </a>
                    </li>
                    {{-- <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('financing-agreements') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-message') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-message') }}"></use>
                            </svg>
                            <span class="">Financing Agreement</span>
                        </a>
                    </li> --}}
                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('external-financing') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-message') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-message') }}"></use>
                            </svg>
                            <span class="">External Financing</span>
                        </a>
                    </li>
                    <!-- <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-message') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-message') }}"></use>
                            </svg>
                            <span class="">External Financing</span>
                        </a>
                        <ul class="sidebar-submenu">
                                <li><a href="{{ route('view-request-disbursings') }}">Request Disbursing</a></li>
                                <li><a href="{{ route('domestic-financings') }}">Domestic Financing</a></li>
                                <li><a href="{{ route('external-financing') }}">External Financing</a></li>
                        </ul>
                    </li> -->
                    {{-- <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="{{ route('roles') }}">
                            <svg class="stroke-icon">
                                <use href="../assets/svg/icon-sprite.svg#stroke-widget"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="../assets/svg/icon-sprite.svg#fill-widget"></use>
                            </svg>
                            <span class="">Financing Listing</span>
                        </a>
                    </li> --}}
                    @endcanany

                    @can('view project monitoring')
                        <li class="sidebar-main-title">
                            <div><h6>Project Monitoring</h6></div>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="{{ route('m-e-plans') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-animation') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-animation') }}"></use>
                                </svg>
                                <span class="">Project Monitoring</span>
                            </a>
                        </li>
                        {{-- <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="{{ route('resource-lists') }}">
                                <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-widget"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="../assets/svg/icon-sprite.svg#fill-widget"></use>
                                </svg>
                                <span class="">Resource Tracking</span>
                            </a>
                        </li> --}}

                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="{{ route('resource-lists') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-animation') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-animation') }}"></use>
                                </svg>
                                <span class="">Implementation Rep..</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            @can('add monitoring')
                            <a class="sidebar-link sidebar-title link-nav" href="{{ route('monitoring-form') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-animation') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-animation') }}"></use>
                                </svg>
                                <span class="">Monitoring Form</span>
                            </a>
                            @endcan

                        </li>
                    @endcan

                    @can('view project evaluation')
                        <li class="sidebar-main-title">
                            <div><h6>Project Evaluation</h6></div>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="{{ route('project-evaluation') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-builders') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-builders') }}"></use>
                                </svg>
                                <span class="">Project Evaluation</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="{{ route('plan-evaluation') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-builders') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-builders') }}"></use>
                                </svg>
                                <span class="">Plan Evaluation</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="#">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-builders') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-builders') }}"></use>
                                </svg>
                                <span class="">Org Evaluation</span>
                            </a>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="#">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-builders') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-builders') }}"></use>
                                </svg>
                                <span class="">Risks & Challenges</span>
                            </a>
                        </li>
                    @endcan

                    @canany(['view user authentication', 'view ministry user', 'view institution user', 'view department user', 'view municipal user', 'view rd committee user', 'view role'])
                        <li class="sidebar-main-title">
                            <div><h6>User Management</h6></div>
                        </li>
                        @can('view user authentication')
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="{{ route('users') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-user') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-user') }}"></use>
                                    </svg>
                                    <span class="">System Users</span>
                                </a>
                            </li>
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="{{ route('api-clients.index') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-user') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-user') }}"></use>
                                    </svg>
                                    <span class="">API Clients</span>
                                </a>
                            </li>
                            <li class="sidebar-list">
                                <a class="sidebar-link sidebar-title link-nav" target="_blank" href="/log-viewer">
                                    <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-others') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-others') }}"></use>
                                </svg>
                                    <span class="">System Logs</span>
                                </a>
                            </li>
                            <li class="sidebar-list">
                                <a class="sidebar-link sidebar-title link-nav" target="_blank" href="/admin/user-activity">
                                    <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-others') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-others') }}"></use>
                                </svg>
                                    <span class="">User Activities</span>
                                </a>
                            </li>
                        @endcan
                        @can('view role')
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="{{ route('roles') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-others') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-others') }}"></use>
                                </svg>
                                <span class="">Role and permission</span>
                            </a>
                        </li>
                        @endcan
                    @endcanany

                    @canany(['view program/project report', 'view stakeholder report', 'view monitoring report', 'view financing report', "view LGA's report"])
                        <li class="sidebar-main-title">
                            <div><h6>Report Management</h6></div>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-layout') }}"></use>
                                </svg>
                                <span class="">Planning Reports</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="{{ route('program-reports') }}">MTEF</a></li>
                                <li><a href="{{ route('program-reports') }}">Contract</a></li>
                                <li><a href="{{ route('program-reports') }}">Expendicture (Matumizi)</a></li>
                                <li><a href="{{ route('program-reports') }}">Annual Planning Book</a></li>
                            </ul>
                        </li>
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title" href="javascript:void(0)">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-layout') }}"></use>
                                </svg>
                                <span class="">M&E Reports</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li><a href="{{ route('financing-reports') }}">Financing Report</a></li>
                                <li><a href="{{ route('program-reports') }}">Monitoring Report</a></li>
                                <li><a href="{{ route('program-reports') }}">Evaluation Report</a></li>
                                <li><a href="{{ route('program-reports') }}">Program/Project Report</a></li>
                            </ul>
                        </li>

                        {{-- @can('view financing report')
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="#">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-file') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-file') }}"></use>
                                    </svg>
                                    <span class="">LGAs</span>
                                </a>
                            </li>
                        @endcan
                        @can('view monitoring report')
                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="{{ route('financing-reports') }}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-file') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-file') }}"></use>
                                    </svg>
                                    <span class="">Financing</span>
                                </a>

                            </li>
                        @endcan
                        @can('view stakeholder')
                            <li class="sidebar-list">
                                <i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav" href="#">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-file') }}"></use>
                                    </svg>
                                    <svg class="fill-icon">
                                        <use href="{{ asset('assets/svg/icon-sprite.svg#fill-file') }}"></use>
                                    </svg>
                                    <span class="">Monitoring</span>
                                </a>
                            </li>
                        @endcan

                        @can('view program/project report')
                        <li class="sidebar-list">
                            <i class="fa fa-thumb-tack"></i>
                            <a class="sidebar-link sidebar-title link-nav" href="{{ route('program-reports') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-file') }}"></use>
                                </svg>
                                <svg class="fill-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#fill-file') }}"></use>
                                </svg>
                                <span class="">Program/Project</span>
                            </a>
                        </li>
                        @endcan --}}
                    @endcanany
                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Function to normalize the path and remove query parameters or hashes
        function normalizePath(path) {
            var url = new URL(path, window.location.origin);
            return url.pathname; // Get only the pathname part of the URL
        }

        // Get the current path normalized
        var currentPath = normalizePath(window.location.href);
        console.log("Normalized Current Path:", currentPath);

        // Variables to keep track of the best matching link
        var bestMatch = null;
        var bestMatchLength = 0;

        // Iterate over each link in the sidebar
        document.querySelectorAll('.sidebar-wrapper a').forEach(function (link) {
            var linkPath = normalizePath(link.getAttribute('href'));
            console.log("Link Path:", linkPath); // Log each link path

            // Check if the link path is a part of the current path
            if (currentPath.startsWith(linkPath) && linkPath.length > bestMatchLength) {
                bestMatch = link; // Store the best match
                bestMatchLength = linkPath.length; // Update the length of the best match
            }
        });

        // If a best match is found, mark it as active
        if (bestMatch) {
            bestMatch.classList.add('bg-active'); // Add 'bg-active' class to the matched link
            var submenu = bestMatch.closest('.sidebar-submenu');
            if (submenu) {
                submenu.style.display = 'block'; // Ensure the submenu is open if there is one
            }
            var parent = bestMatch.closest('.sidebar-list');
            if (parent) {
                parent.classList.add('bg-active'); // Optionally highlight the whole list item
            }
        }
    });

    .bg-active, .bg-active > a {
        background-color: #56540B !important; /* Dark greenish-yellow for better visibility */
        color: white; /* Ensures text is readable against a dark background */
    }
</script>
@endpush


