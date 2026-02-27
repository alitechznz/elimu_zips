<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\LogoutOnLoginPage;
use Illuminate\Support\Facades\Response;
use App\Livewire\LGAComponent;
use App\Livewire\PlanComponent;
use App\Livewire\ProjectProposalEditFormComponent;
use App\Livewire\RoleComponent;
use App\Livewire\UserComponent;
use App\Livewire\PillarComponent;
use App\Livewire\ProjectProposalComponent;
use App\Livewire\RegionComponent;
use App\Livewire\SectorComponent;
use App\Livewire\ShehiaComponent;
use App\Livewire\ProjectComponent;
use App\Livewire\RdcUserComponent;
use App\Livewire\SponsorComponent;
use App\Livewire\DistrictComponent;
use App\Livewire\MinistryComponent;
use App\Livewire\OffBudgetComponent;
use App\Livewire\UnitValueComponent;
use Illuminate\Support\Facades\Auth;
use App\Livewire\AspirationComponent;
use App\Livewire\BudgetTermComponent;
use App\Livewire\DepartmentComponent;
use App\Livewire\DisbursingComponent;
use App\Livewire\MonitoringComponent;
use Illuminate\Support\Facades\Route;
use App\Livewire\ConceptNoteComponent;
use App\Livewire\InstitutionComponent;
use App\Livewire\MinistryUserComponent;
use App\Livewire\NationalPlanComponent;
use App\Livewire\PriorityAreaComponent;
use App\Livewire\RegionalPlanComponent;
use App\Http\Controllers\HomeController;
use App\Livewire\LGAChallengesComponent;
use App\Livewire\MunicipalUserComponent;
use App\Livewire\OffBudgetFormComponent;
use App\Livewire\ProgramReportComponent;
use App\Livewire\ResourcesListComponent;
use App\Livewire\ScreeningListComponent;
use App\Livewire\AppraisalListComponents;
use App\Livewire\DepartmentUserComponent;
use App\Livewire\LGAapproveListComponent;
use App\Livewire\LGAConceptNoteComponent;
use App\Livewire\LGAProjectListComponent;
use App\Livewire\ProjectProposalFormView;
use App\Http\Controllers\ShehiaController;
use App\Livewire\ConceptNoteEditComponent;
use App\Livewire\ConceptNoteFormComponent;
use App\Livewire\FinancingReportComponent;
use App\Livewire\InstitutionUserComponent;
use App\Livewire\ManageExtensionComponent;
use App\Livewire\ProjectCalenderComponent;
use App\Livewire\ProjectProposalAppraisal;
use App\Livewire\ProjectProposalDecission;
use App\Livewire\ProjectQuestionComponent;
use App\Livewire\SourceFinancingComponent;
use App\Livewire\DocumentDownloadComponent;
use App\Livewire\MunicipalCouncilComponent;
use App\Livewire\RequestExtensionComponent;
use App\Livewire\ResourceTrackingComponent;
use App\Livewire\AppraisalQuestionComponent;
use App\Livewire\DomesticFinancingComponent;
use App\Livewire\ExternalFinancingComponent;
use App\Livewire\FinanceParticularComponent;
use App\Livewire\InternationalPlanComponent;
use App\Livewire\MEPlanSummaryListComponent;
use App\Livewire\ProjectEvaluationComponent;
use App\Livewire\RegionalAuthorityComponent;
use App\Livewire\RequestDisbursingComponent;
use App\Livewire\FinancingAgreementComponent;
use App\Http\Controllers\PermissionController;
use App\Livewire\AddResourceTrackingComponent;
use App\Livewire\ConceptNoteApprovalComponent;
use App\Livewire\ConceptNoteDecisionComponent;
use App\Livewire\ProjectProposalFormComponent;
use App\Livewire\ConceptNoteFormViewComponentw;
use App\Livewire\ConceptNoteScreeningComponent;
use App\Livewire\AddFinancingAgreementComponent;
use App\Livewire\RequestImplementationComponent;
use App\Livewire\RequestImplementationViewComponent;
use App\Livewire\ViewRequestDisbursingComponent;
use App\Livewire\Reports\ConceptNotePDFComponent;
use App\Livewire\MonitoringEvaluationPlanComponent;
use App\Http\Controllers\RequestExtensionController;
use App\Livewire\ViewImplementationRequestComponent;
use App\Livewire\ExternalFinancingDisbursingComponent;
use App\Http\Controllers\ImplementationReportController;
use App\Http\Controllers\RequestImplementationController;
use App\Livewire\Handover\HandoverComponent;
use App\Livewire\PlanEvaluationComponent;
use App\Livewire\UserProfileComponent;
use App\Livewire\SlideImageUploader;
use App\Http\Controllers\ScreeningReportController;
use App\Livewire\ChangePasswordComponent;
use App\Http\Controllers\ApiClientController;
use App\Http\Controllers\ConceptNotePrintController;
use App\Http\Controllers\ConceptNoteApprovalPrintController;
use App\Livewire\Programs\ProgramComponent;
use App\Livewire\Projects\ProjectListComponent;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Psr\Http\Message\ServerRequestInterface;
// routes/web.php
use App\Livewire\ImplementationPlanComponent;
use App\Livewire\Projects\ProjectTransferComponent;
use App\Livewire\ViewImplementationRequestDonorComponent;

use App\Livewire\Projects\PppProjectsComponent;
use App\Livewire\Projects\InvestmentProjectsComponent;
use App\Livewire\Projects\NgoProjectsComponent;
use App\Livewire\Projects\WabungeWawakilishiProjectsComponent;
 use App\Livewire\ImplementationPlanIndexComponent;
use App\Livewire\ImplementationPlanEditorComponent;
use App\Livewire\DomesticFinancingReportComponent;
use App\Livewire\MonitoringDashboardComponent;



Auth::routes();

// Session refresh route - accessible to authenticated users
// Route::middleware('auth')->group(function () {
//     Route::get('/session/refresh', function () {
//         return response()->json(['status' => 'ok', 'message' => 'Session refreshed']);
//     })->middleware('refresh.session')->name('session.refresh');
// });

Route::get('/session-refresh', function () {
    session()->put('last_activity', now());
    return response()->json(['status' => 'ok']);
})->name('session.refresh');


Route::get('/api-docs/zips.yaml', function () {
    return Response::file(
        storage_path('api-docs/api-docs.yaml'),
        ['Content-Type' => 'application/yaml']
    );
});

Route::get('/api/documentation', function () {
    return view('swagger.index');
});


Route::post('/oauth/test', function () {
    return response()->json(['ok' => true]);
});



Route::get('/login', [LoginController::class, 'showLoginForm'])->middleware(LogoutOnLoginPage::class)->name('login');

Route::get('/', [HomeController::class, 'index']);
Route::get('/download-pdf/{id}', [DocumentDownloadComponent::class, 'downloadPdf'])->name('download.pdf');

Route::middleware(['auth', 'user.active'])->prefix('v1')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');

    Route::get('imageslide', SlideImageUploader::class)->name('imageslide');

    //screening reports
    Route::get('/screening-report/export/{id}', [ScreeningReportController::class, 'export'])->name('screening.report.export');

    Route::get('plans', PlanComponent::class)->name('plans')->middleware('permission:view plan');
    Route::get('pillars', PillarComponent::class)->name('pillars')->middleware('permission:view pillar');
    Route::get('priority-areas', PriorityAreaComponent::class)->name('priority-areas')->middleware('permission:view priority area');
    Route::get('aspirations', AspirationComponent::class)->name('aspirations')->middleware('permission:view aspiration');
    Route::get('national-plan', NationalPlanComponent::class)->name('national-plan')->middleware('permission:national long term|national middle term|national short term');
    Route::get('regional-plan', RegionalPlanComponent::class)->name('regional-plan')->middleware('permission:regional plan');
    Route::get('internation-plan', InternationalPlanComponent::class)->name('internation-plan')->middleware('permission:international plan');

    # user setup
    Route::get('ministry', MinistryComponent::class)->name('ministry')->middleware('can:view ministry');
    Route::get('institutions', InstitutionComponent::class)->name('institutions')->middleware('can:view institution');
    Route::get('departments', DepartmentComponent::class)->name('departments')->middleware('can:view department');
    //    Route::get('divisions', UnitComponent::class)->name('divisions')->middleware('can:view division');
    Route::get('rd-committees', RegionalAuthorityComponent::class)->name('rd-committees')->middleware('can:view rd committee');
    Route::get('municipal-councils', MunicipalCouncilComponent::class)->name('municipal-council')->middleware('can:view municipal council');
    //    Route::get('shehia-committees', ShehiaCommitteeComponent::class)->name('shehia-committees')->middleware('can:view shehia committee');
    # user management
    Route::get('ministry/users', MinistryUserComponent::class)->name('ministry.users')->middleware('can:view ministry user');
    Route::get('institution/users', InstitutionUserComponent::class)->name('institution.users')->middleware('can:view institution user');
    Route::get('department/users', DepartmentUserComponent::class)->name('department.users')->middleware('can:view department user');
    //    Route::get('division/user', UnitUserComponent::class)->name('division.users')->middleware('can:view division user');
    Route::get('municipal/users', MunicipalUserComponent::class)->name('municipal.users')->middleware('can:view municipal user');
    Route::get('rd-committee/users', RdcUserComponent::class)->name('rd-committee.users')->middleware('can:view rd committee user');

    Route::get('users', UserComponent::class)->name('users')->middleware('permission:view user authentication');
    Route::get('roles', RoleComponent::class)->name('roles')->middleware('permission:view role');
    Route::get('role/permissions/{role}', [PermissionController::class, 'index'])->name('role.permissions')->middleware('permission:sync permission');
    Route::post('role/permissions/{role}', [PermissionController::class, 'storePermission'])->name('store.permission')->middleware('permission:sync permission');
    # location
    Route::get('regions', RegionComponent::class)->name('regions')->middleware('permission:view region');
    Route::get('districts', DistrictComponent::class)->name('districts')->middleware('permission:view district');
    Route::get('shehias', ShehiaComponent::class)->name('shehias')->middleware('permission:view shehia');
    # PROJECT MANAGEMENT -> BASIC SETUP
    Route::get('project-questions', ProjectQuestionComponent::class)->name('project-questions')->middleware('permission:view screening question');
    Route::get('appraisal-questions', AppraisalQuestionComponent::class)->name('appraisal-questions')->middleware('permission:view appraisal question');
    Route::get('source-financing', SourceFinancingComponent::class)->name('source-financings')->middleware('permission:view source of finance');
    Route::get('project-calendars', ProjectCalenderComponent::class)->name('project-calendars')->middleware('permission:view zpc calendar');
    Route::get('budget-terms', BudgetTermComponent::class)->name('budget-terms')->middleware('permission:view budget form');
    Route::get('finance-particulars', FinanceParticularComponent::class)->name('finance-particulars')->middleware('permission:view financial particular');
    Route::get('sectors', SectorComponent::class)->name('sectors')->middleware('permission:view sector');
    Route::get('view-request-implementations', ViewImplementationRequestComponent::class)->name('view-request-implementations');
    Route::get('view-request-disbursings', ViewRequestDisbursingComponent::class)->name('view-request-disbursings')->middleware('permission:view disbursing');
    Route::get('request-implementations/{id}', RequestImplementationComponent::class)->name('request-implementations')->middleware('permission:view implementation request');

    Route::get('request-implementations-view/{id}', RequestImplementationViewComponent::class)->name('request-implementations-view');

    Route::get('request-disbursings', RequestDisbursingComponent::class)->name('request-disbursings')->middleware('permission:view disbursing');
    Route::get('lga-challeges', LGAComponent::class)->name('lga-challeges');
    Route::get('lga-approve-list', LGAapproveListComponent::class)->name('lga-approve-list');
    Route::get('lga-project-concept-note', LGAConceptNoteComponent::class)->name('lga-project-concept-note');


    Route::get('request-extension/{project}', RequestExtensionComponent::class)->name('request-extension');
    Route::get('manage-extension/{project}', ManageExtensionComponent::class)->name('manage-extension');

    Route::get('off-budget', OffBudgetComponent::class)->name('off-budget');
    Route::get('off-budget/form', OffBudgetFormComponent::class)->name('off-budget-form');
    Route::get('shehias/{districtId}', [ShehiaController::class, 'getByDistrict']);

    Route::get('outcomes/{id}/outputs', [RequestImplementationController::class, "getOutputsByOutcome"]);
    Route::get('outputs/{id}/activities', [RequestImplementationController::class, "getActivitiesByOutput"]);
    Route::get('get-project-code/{id}', [RequestExtensionController::class, "getProjectCode"]);

    #Concept note
    Route::get('concept-note-list', ConceptNoteComponent::class)->name('concept-note-list')->middleware('permission:view concept note');
    Route::get('concept-note-form/{type?}', ConceptNoteFormComponent::class)->name('concept-note-form')->middleware('permission:add concept note');
    Route::get('concept-note-edit/{id}', ConceptNoteEditComponent::class)->name('concept-note-edit')->middleware('permission:edit concept note');
    Route::get('concept-note-view/{id}', ConceptNoteFormViewComponentw::class)->name('concept-note-view')->middleware('permission:view concept note');
    Route::get('concept-note-decision/{id}', ConceptNoteDecisionComponent::class)->name('concept-note-decision')->middleware('permission:decision concept note');
    Route::get('concept-note-approved', ConceptNoteApprovalComponent::class)->name('concept-note-approved')->middleware('permission:view concept note approval');
    Route::get('concept-note-screening/{id}', ConceptNoteScreeningComponent::class)->name('concept-note-screening')->middleware('permission:screening concept note');

    Route::get('concept-note-screening-report/{id}', ScreeningListComponent::class)->name('concept-note-screening-report')->middleware('permission:screening concept note');
    Route::get('/print-concept-note/{conceptNote}', [ConceptNotePDFComponent::class, 'printConceptNotePdf'])->name('print.conceptNote')->middleware('permission:print concept note');

    Route::get('lga-challenges', LGAChallengesComponent::class)->name('lga-challenges');
    Route::get('lga-concept-note', LGAConceptNoteComponent::class)->name('lga-concept-note');
    Route::get('lga-project-list', LGAProjectListComponent::class)->name('lga-project-list');

    Route::get('proposal-list', ProjectProposalComponent::class)->name('proposal-list')->middleware('permission:view project proposal');
    Route::get('proposal-form/{id}', ProjectProposalFormComponent::class)->name('proposal-form')->middleware('permission:add project proposal');
    Route::get('proposal-form-edit/{id}', ProjectProposalEditFormComponent::class)->name('proposal-edit-form')->middleware('permission:add project proposal');
    Route::get('proposal-form-view/{id}', ProjectProposalFormView::class)->name('proposal-form-view')->middleware('permission:view project proposal');
    Route::get('proposal-appraisal/{id}', ProjectProposalAppraisal::class)->name('proposal-appraisal')->middleware('permission:view  project proposal appraisal');
    Route::get('proposal-appraisal-list', AppraisalListComponents::class)->name('proposal-appraisal-list')->middleware('permission:view  project proposal appraisal');
    Route::get('proposal-decision', ProjectProposalDecission::class)->name('proposal-decision');

    Route::get('unit-values', UnitValueComponent::class)->name('unit-values')->middleware('permission:view unit value');
    Route::get('concept-notes/{id}/view', [ConceptNoteComponent::class, 'view'])->name('concept-notes.view')->middleware('permission:view concept note');
    Route::get('concept-notes/{id}/edit', [ConceptNoteComponent::class, 'edit'])->name('concept-notes.edit')->middleware('permission:edit concept note');

    # PROJECT MONITORING & SUMMARY
    Route::get('m-e-plan', MonitoringEvaluationPlanComponent::class)->name('m-e-plans')->middleware('permission:view monitoring');
    Route::get('m-e-plan-summary/{id}', MEPlanSummaryListComponent::class)->name('m-e-plan-summaries');

    # PROJECT
    Route::get('projects', ProjectComponent::class)->name('projects');

    # PROJECT MONITORING ===> RESOURCE TRACKING
    Route::get('resource-lists', ResourcesListComponent::class)->name('resource-lists');
    Route::get('resource-tracking', ResourceTrackingComponent::class)->name('resource-tracking');
    Route::get('add-resource-tracking', AddResourceTrackingComponent::class)->name('add-resource-tracking');
    Route::get('monitoring-form', MonitoringComponent::class)->name('monitoring-form');
    Route::get('lga-challenges', MonitoringComponent::class)->name('lga-challenges');
    Route::get('lga-concept-note', MonitoringComponent::class)->name('lga-concept-note');
    Route::get('lga-project-list', MonitoringComponent::class)->name('lga-project-list');

    Route::get('get-project-code/{projectId}', [ImplementationReportController::class, 'getProjectCode']);

    # PROJECT FINANCING
    Route::get('sponsors', SponsorComponent::class)->name('sponsors');
    Route::get('financing-agreements', FinancingAgreementComponent::class)->name('financing-agreements');
    Route::get('add-financing-agreements/{conceptNoteId}', AddFinancingAgreementComponent::class)->name('add-financing-agreements');
    Route::get('domestic-financings', DomesticFinancingComponent::class)->name('domestic-financings');
    Route::get('external-financing', ExternalFinancingComponent::class)->name('external-financing');
    Route::get('disbursing', DisbursingComponent::class)->name('disbursings');
    Route::get('financing-external-disbursings', ExternalFinancingDisbursingComponent::class)->name('financing-external-disbursings');

    # PROJECT FINANCING
    Route::get('program-reports', ProgramReportComponent::class)->name('program-reports');
    Route::get('financing-reports', FinancingReportComponent::class)->name('financing-reports');



    #Project evaluation
    Route::get('project-evaluation', ProjectEvaluationComponent::class)->name('project-evaluation');
    Route::get('plan-evaluation', PlanEvaluationComponent::class)->name('plan-evaluation');

    #User Profile
    Route::get('profile', UserProfileComponent::class)->name('user-profile');
    // Route::get('change/password', ChangePasswordComponent::class)->name('user.change.password');

    # HANDOVER
    Route::get('handovers', HandoverComponent::class)->name('handover');

    // Institution API Clients
    Route::get('/api-clients', [ApiClientController::class, 'index'])
        ->name('api-clients.index');

    Route::get('/api-clients/create', [ApiClientController::class, 'create'])
        ->name('api-clients.create');

    Route::post('/api-clients', [ApiClientController::class, 'store'])
        ->name('api-clients.store');



    Route::get('/api-clients/{apiClient}/edit', [ApiClientController::class, 'edit'])
        ->name('api-clients.edit');

    Route::put('/api-clients/{apiClient}', [ApiClientController::class, 'update'])
        ->name('api-clients.update');

    Route::post('/api-clients/{apiClient}/rotate', [ApiClientController::class, 'rotateSecret']);
    Route::post('/api-clients/{apiClient}/revoke', [ApiClientController::class, 'revoke']);

    Route::get('/api-clients/{apiClient}/credentials-pdf', [ApiClientController::class, 'credentialsPdf'])->name('api-clients.credentials.pdf');

    // routes/web.php
    Route::get('/concept-note-print', [ConceptNotePrintController::class, 'print'])->name('concept-note-print');
    // routes/web.php
    Route::get('/concept-note-approval-print', [ConceptNoteApprovalPrintController::class, 'print'])->name('concept-note-approval-print');

    #PROGRAMS
    Route::get('programs', ProgramComponent::class)->name('programs');
    Route::get('projects/list', ProjectListComponent::class)->name('project-list');

    Route::get('/implementation-plan/{conceptNote}', ImplementationPlanComponent::class)->name('implementation-plan');

    Route::get('/transfer-project/{project}', ProjectTransferComponent::class)->name('transfer-project');

    Route::get('/implementation-requests/donor', ViewImplementationRequestDonorComponent::class)->name('implementation-requests-donor');

    Route::get('/projects/ppp', PppProjectsComponent::class)->name('projects.ppp');
    Route::get('/projects/investment', InvestmentProjectsComponent::class)->name('projects.investment');
    Route::get('/projects/ngo', NgoProjectsComponent::class)->name('projects.ngo');
    Route::get('/projects/wabunge-wawakilishi', WabungeWawakilishiProjectsComponent::class)->name('projects.wabunge');


    Route::get('/concept-note/{conceptNote}/implementation-plans', ImplementationPlanIndexComponent::class)
        ->name('impl.plans.index');

    Route::get('/implementation-plan/{plan}/edit', ImplementationPlanEditorComponent::class)
        ->name('impl.plan.edit'); // only draft can edit

    Route::get('/implementation-plan/{plan}/view', ImplementationPlanEditorComponent::class)
        ->name('impl.plan.view'); // submitted/approved view only

    Route::get('/domestic-financings', DomesticFinancingComponent::class)->name('domestic-financings');

    Route::get('/disbursings/{concept_note_id}', DisbursingComponent::class)->name('disbursings');


    Route::get('/domestic-financing-report/{concept_note_id}', DomesticFinancingReportComponent::class)->name('domestic-financing-report');
    Route::get('/monitoring-dashboard', MonitoringDashboardComponent::class)->name('monitoring-dashboard');

});
