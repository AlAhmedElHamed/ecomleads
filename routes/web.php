<?php

use Illuminate\Support\Facades\Route;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SocialAuth\FacebookController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TeamController;
use App\Livewire\Dashboard;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Team\Dashboard as TeamDashboard;
use App\Livewire\Marketing\Dashboard as MarketingDashboard;
use App\Livewire\Support\Dashboard as SupportDashboard;
use App\Livewire\Campaigns\ManageCampaigns;
use App\Livewire\Admin\Leads\LeadsList;
use App\Livewire\Admin\Reports\ReportsList;
use App\Livewire\Admin\Analytics\AnalyticsDashboard;
use App\Livewire\Campaigns\CreateSocialCampaign;
use App\Livewire\Campaigns\EditCampaign;
use App\Livewire\Campaigns\DynamicContent;
use App\Livewire\AdSets\CreateAdSet;
use App\Livewire\Creatives\CreateCreative;
use App\Livewire\LeadForms\CreateLeadForm;
use App\Livewire\LeadForms\ManageLeadForms;
use App\Livewire\SocialAccounts\ManageSocialAccounts;
use App\Livewire\Budgets\ManageBudgets;
use App\Livewire\Budgets\CreateBudget;
use App\Livewire\Schedules\ManageSchedules;
use App\Livewire\Schedules\CreateSchedule;
use App\Livewire\AbTests\ManageAbTests;
use App\Livewire\AbTests\CreateAbTest;
use App\Livewire\AbTests\EditAbTest;
use App\Livewire\AbTests\ViewAbTestResults;
use App\Http\Controllers\NotificationController;
use App\Livewire\Leads\LeadsList as LeadsListLivewire;
use App\Livewire\Reports\ReportsList as ReportsListLivewire;
use App\Livewire\Analytics\AnalyticsDashboard as AnalyticsDashboardLivewire;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\TwoFactorVerify;
use App\Livewire\Auth\Logout;

require __DIR__.'/auth.php';

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('login', App\Livewire\Auth\Login::class)->name('login');
    Route::get('/register', App\Livewire\Auth\RegisterWizard::class)->name('register');
    Route::get('forgot-password', App\Livewire\Auth\ForgotPassword::class)->name('password.request');
    Route::get('reset-password/{token}', App\Livewire\Auth\ResetPassword::class)->name('password.reset');
});

// Auth routes
Route::middleware('auth')->group(function () {
    Route::post('logout', App\Livewire\Auth\Logout::class)->name('logout');
    Route::get('profile', App\Livewire\Profile\ShowProfile::class)->name('profile');

    // Facebook Auth
    Route::get('auth/facebook', [FacebookController::class, 'redirect'])->name('facebook.auth');
    Route::get('auth/facebook/callback', [FacebookController::class, 'callback'])->name('facebook.callback');

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');
        
        // Teams Management
        Route::get('/teams', App\Livewire\Admin\Teams\TeamsList::class)->name('teams.index');
        Route::get('/teams/create', App\Livewire\Admin\Teams\CreateTeam::class)->name('teams.create');
        Route::get('/teams/{team}', App\Livewire\Admin\Teams\ShowTeam::class)->name('teams.show');
        Route::get('/teams/{team}/edit', App\Livewire\Admin\Teams\EditTeam::class)->name('teams.edit');
        
        // Users Management
        Route::get('/users', App\Livewire\Admin\Users\UsersList::class)->name('users.index');
        Route::get('/users/create', App\Livewire\Admin\Users\CreateUser::class)->name('users.create');
        Route::get('/users/{user}', App\Livewire\Admin\Users\ShowUser::class)->name('users.show');
        Route::get('/users/{user}/edit', App\Livewire\Admin\Users\EditUser::class)->name('users.edit');
        
        // Analytics
        Route::get('/analytics', App\Livewire\Admin\Analytics::class)->name('analytics');
        
        // A/B Tests
        Route::get('/ab-tests', App\Livewire\Admin\AbTests\AbTestsList::class)->name('ab-tests.index');
        Route::get('/ab-tests/create', App\Livewire\Admin\AbTests\CreateAbTest::class)->name('ab-tests.create');
        Route::get('/ab-tests/{abTest}', App\Livewire\Admin\AbTests\ShowAbTest::class)->name('ab-tests.show');
        Route::get('/ab-tests/{abTest}/edit', App\Livewire\Admin\AbTests\EditAbTest::class)->name('ab-tests.edit');
        
        // Role Management
        Route::get('/roles', App\Livewire\Admin\Roles\RolesList::class)->name('roles.index');
        Route::get('/roles/create', App\Livewire\Admin\Roles\CreateRole::class)->name('roles.create');
        Route::get('/roles/{role}', App\Livewire\Admin\Roles\ShowRole::class)->name('roles.show');
        Route::get('/roles/{role}/edit', App\Livewire\Admin\Roles\EditRole::class)->name('roles.edit');
        
        // System Health
        Route::get('/system-health', App\Livewire\Admin\SystemHealth::class)->name('system-health');
        
        // Settings
        Route::get('/settings', App\Livewire\Admin\Settings\Settings::class)->name('settings');
        
        // Security Settings
        Route::get('/security', App\Livewire\Admin\SecuritySettings::class)->name('security');
        
        // Audit Log
        Route::get('/audit-log', App\Livewire\Admin\AuditLogViewer::class)->name('audit-log');

        // Marketing Campaigns
        Route::get('/marketing-campaigns', App\Livewire\Admin\MarketingCampaigns\CampaignsList::class)->name('marketing-campaigns.index');
        Route::get('/marketing-campaigns/create', App\Livewire\Admin\MarketingCampaigns\CreateCampaign::class)->name('marketing-campaigns.create');
        Route::get('/marketing-campaigns/{campaign}', App\Livewire\Admin\MarketingCampaigns\ShowCampaign::class)->name('marketing-campaigns.show');
        Route::get('/marketing-campaigns/{campaign}/edit', App\Livewire\Admin\MarketingCampaigns\EditCampaign::class)->name('marketing-campaigns.edit');
    });

    // Team routes
    Route::middleware(['auth', 'role:team-owner'])->prefix('team')->name('team.')->group(function () {
        Route::get('/dashboard', App\Livewire\Team\Dashboard::class)->name('dashboard');
        Route::get('/billing', [App\Http\Controllers\Team\BillingController::class, 'index'])->name('billing');
        Route::get('/members', [App\Http\Controllers\Team\MemberController::class, 'index'])->name('members');
        Route::get('/members/{user}', [App\Http\Controllers\Team\MemberController::class, 'show'])->name('members.show');
        Route::get('/campaigns', [App\Http\Controllers\Team\CampaignController::class, 'index'])->name('campaigns');
        Route::get('/analytics', [App\Http\Controllers\Team\AnalyticsController::class, 'index'])->name('analytics');
        Route::get('/settings', [App\Http\Controllers\Team\SettingsController::class, 'index'])->name('settings');
        Route::get('/activity', App\Livewire\Team\MemberActivity::class)->name('activity');
        Route::get('leads/distribution', App\Livewire\Team\LeadDistribution::class)->name('leads.distribution');
        Route::get('collaboration', App\Livewire\Team\CollaborationTools::class)->name('collaboration');
        Route::get('metrics', App\Livewire\Team\PerformanceMetrics::class)->name('metrics');
        Route::get('chat', App\Livewire\Team\TeamChat::class)->name('chat');
        Route::get('tasks', App\Livewire\Team\TaskBoard::class)->name('tasks');

        // Team Management
        Route::post('/members/invite', [App\Http\Controllers\Team\MemberController::class, 'invite'])->name('members.invite');
        Route::delete('/members/{user}', [App\Http\Controllers\Team\MemberController::class, 'remove'])->name('members.remove');
        Route::put('/members/{user}/role', [App\Http\Controllers\Team\MemberController::class, 'updateRole'])->name('members.role.update');
    });

    // Marketing routes
    Route::middleware('role:marketing_manager')->prefix('marketing')->name('marketing.')->group(function () {
        Route::get('/dashboard', App\Livewire\Marketing\Dashboard::class)->name('dashboard');
    });

    // Support routes
    Route::middleware('role:support_staff')->prefix('support')->name('support.')->group(function () {
        Route::get('/dashboard', App\Livewire\Support\Dashboard::class)->name('dashboard');
    });

    // Social Accounts
    Route::get('social-accounts', [App\Livewire\SocialAccounts\ManageSocialAccounts::class, '__invoke'])->name('social-accounts');

    // Campaigns
    Route::get('campaigns', [App\Livewire\Campaigns\ManageCampaigns::class, '__invoke'])->name('campaigns');
    Route::get('campaigns/create', [App\Livewire\Campaigns\CreateSocialCampaign::class, '__invoke'])->name('campaigns.create');
    Route::get('campaigns/{campaign}/edit', [App\Livewire\Campaigns\EditCampaign::class, '__invoke'])->name('campaigns.edit');
    Route::get('campaigns/{campaign}/ad-sets/create', [App\Livewire\AdSets\CreateAdSet::class, '__invoke'])->name('campaigns.ad-sets.create');
    Route::get('campaigns/{campaign}/ad-sets/{adSet}/creatives/create', [App\Livewire\Creatives\CreateCreative::class, '__invoke'])->name('campaigns.ad-sets.creatives.create');
    Route::get('campaigns/{campaign}/dynamic-content', [App\Livewire\Campaigns\DynamicContent::class, '__invoke'])->name('campaigns.dynamic-content');

    // Lead Forms
    Route::get('lead-forms', [App\Livewire\LeadForms\ManageLeadForms::class, '__invoke'])->name('lead-forms.index');
    Route::get('lead-forms/create', [App\Livewire\LeadForms\CreateLeadForm::class, '__invoke'])->name('lead-forms.create');

    // Leads
    Route::get('leads', [App\Livewire\Leads\LeadsList::class, '__invoke'])->name('leads.index');
    Route::get('leads/create', [App\Livewire\Leads\CreateLead::class, '__invoke'])->name('leads.create');

    // Budgets
    Route::get('budgets', [App\Livewire\Budgets\ManageBudgets::class, '__invoke'])->name('budgets.index');
    Route::get('budgets/create', [App\Livewire\Budgets\CreateBudget::class, '__invoke'])->name('budgets.create');

    // Schedules
    Route::get('schedules', [App\Livewire\Schedules\ManageSchedules::class, '__invoke'])->name('schedules.index');
    Route::get('schedules/create', [App\Livewire\Schedules\CreateSchedule::class, '__invoke'])->name('schedules.create');

    // A/B Tests
    Route::get('ab-tests', [App\Livewire\AbTests\ManageAbTests::class, '__invoke'])->name('ab-tests.index');
    Route::get('ab-tests/create', [App\Livewire\AbTests\CreateAbTest::class, '__invoke'])->name('ab-tests.create');
    Route::get('ab-tests/{abTest}/edit', [App\Livewire\AbTests\EditAbTest::class, '__invoke'])->name('ab-tests.edit');
    Route::get('ab-tests/{abTest}/results', [App\Livewire\AbTests\ViewAbTestResults::class, '__invoke'])->name('ab-tests.results');

    // Asset Management
    Route::get('/assets', [App\Livewire\Assets\ManageAssets::class, '__invoke'])->name('assets.index');

    // User Activity
    Route::get('/user-activity', [App\Livewire\UserActivity\ActivityMonitor::class, '__invoke'])->name('user-activity');
    Route::get('/staff-performance', [App\Livewire\Support\StaffPerformance::class, '__invoke'])->name('staff-performance');

    // Notification Routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/mark-as-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
        Route::delete('/notifications/{id}', [App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    });

    // Report Routes
    Route::middleware(['auth'])->prefix('reports')->group(function () {
        Route::get('/', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/create', [App\Http\Controllers\ReportController::class, 'create'])->name('reports.create');
        Route::get('/{report}', [App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
        Route::get('/{report}/edit', [App\Http\Controllers\ReportController::class, 'edit'])->name('reports.edit');
        Route::delete('/{report}', [App\Http\Controllers\ReportController::class, 'destroy'])->name('reports.destroy');
    });

    // Support System Routes
    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        // Tickets
        Route::get('/tickets', [App\Livewire\Support\TicketList::class, '__invoke'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [App\Livewire\Support\TicketDetails::class, '__invoke'])->name('tickets.show');

        // Knowledge Base
        Route::get('/knowledge-base', [App\Livewire\Support\KnowledgeBaseList::class, '__invoke'])->name('kb.index');
        Route::get('/knowledge-base/create', [App\Livewire\Support\KnowledgeBaseEditor::class, '__invoke'])->name('kb.create');
        Route::get('/knowledge-base/{article}/edit', [App\Livewire\Support\KnowledgeBaseEditor::class, '__invoke'])->name('kb.edit');
        Route::get('/knowledge-base/{article}', [App\Livewire\Support\KnowledgeBaseShow::class, '__invoke'])->name('kb.show');

        // Response Templates
        Route::get('/templates', [App\Livewire\Support\ResponseTemplates::class, '__invoke'])->name('templates.index');

        // A/B Testing Routes
        Route::get('/ab-tests', [App\Livewire\AbTests\AbTestManager::class, '__invoke'])->name('ab-tests.index');
    });

    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        Route::get('/', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/activity', App\Livewire\User\ActivityDashboard::class)->name('user.activity');
        Route::get('/activity/reports', App\Livewire\User\ActivityReports::class)->name('user.activity.reports');

        Route::get('/notifications/preferences', App\Livewire\User\NotificationPreferences::class)->name('user.notifications.preferences');

        Route::prefix('support')->group(function () {
            Route::get('tickets', App\Livewire\Support\TicketManager::class)->name('support.tickets');
            Route::get('tickets/board', App\Livewire\Support\TicketStatusBoard::class)->name('support.tickets.board');
            Route::get('team/performance', App\Livewire\Support\TeamPerformance::class)->name('support.team.performance');
            // Tickets
            Route::get('/tickets', [App\Livewire\Support\TicketList::class, '__invoke'])->name('tickets.index');
            Route::get('/tickets/{ticket}', [App\Livewire\Support\TicketDetails::class, '__invoke'])->name('tickets.show');

            // Knowledge Base
            Route::get('/knowledge-base', [App\Livewire\Support\KnowledgeBaseList::class, '__invoke'])->name('kb.index');
            Route::get('/knowledge-base/create', [App\Livewire\Support\KnowledgeBaseEditor::class, '__invoke'])->name('kb.create');
            Route::get('/knowledge-base/{article}/edit', [App\Livewire\Support\KnowledgeBaseEditor::class, '__invoke'])->name('kb.edit');
            Route::get('/knowledge-base/{article}', [App\Livewire\Support\KnowledgeBaseShow::class, '__invoke'])->name('kb.show');

            // Response Templates
            Route::get('/templates', [App\Livewire\Support\ResponseTemplates::class, '__invoke'])->name('templates.index');

            // A/B Testing Routes
            Route::get('/ab-tests', [App\Livewire\AbTests\AbTestManager::class, '__invoke'])->name('ab-tests.index');
        });

        Route::prefix('testing')->name('testing.')->group(function () {
            Route::get('/ab-test/create', App\Livewire\Testing\ABTestCreator::class)->name('ab-test.create');
            Route::get('/ab-test/{testId}/edit', App\Livewire\Testing\ABTestCreator::class)->name('ab-test.edit');
            Route::get('/ab-test/{test}/monitor', App\Livewire\Testing\ABTestMonitor::class)->name('ab-test.monitor');
            Route::get('/ab-test/{test}/results', App\Livewire\Testing\ABTestResults::class)->name('ab-test.results');
            Route::get('/ab-test/{test}/variants', App\Livewire\Testing\VariantManager::class)->name('ab-test.variants');
            Route::get('/ab-test/{test}/analysis', App\Livewire\Testing\StatisticalAnalysis::class)->name('ab-test.analysis');
        });
    });

    // Reports Routes
    Route::middleware(['auth'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [App\Livewire\Reports\ReportCenter::class, '__invoke'])->name('index');
        Route::get('/exports/{export}/download', function (\App\Models\ReportExport $export) {
            abort_unless($export->user_id === auth()->id(), 403);
            return Storage::download($export->file_path);
        })->name('exports.download');

        Route::get('/snapshots/{snapshot}', function (\App\Models\ReportSnapshot $snapshot) {
            abort_unless($snapshot->user_id === auth()->id(), 403);
            return response()->json($snapshot->data);
        })->name('snapshots.view');
    });

    // Admin Routes
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('analytics', App\Livewire\Admin\Analytics::class)->name('analytics');
        Route::get('leads', App\Livewire\Admin\Leads\LeadsList::class)->name('leads.index');
        Route::get('reports', App\Livewire\Admin\Reports\ReportsList::class)->name('reports.index');
        Route::get('teams', App\Livewire\Admin\Teams\TeamsList::class)->name('teams.index');
        Route::get('users', App\Livewire\Admin\Users\UsersList::class)->name('users.index');
        Route::get('users/create', App\Livewire\Admin\Users\CreateUser::class)->name('users.create');
        Route::get('users/{user}', App\Livewire\Admin\Users\ShowUser::class)->name('users.show');
        Route::get('users/{user}/edit', App\Livewire\Admin\Users\EditUser::class)->name('users.edit');
        Route::get('campaigns', App\Livewire\Admin\Campaigns\CampaignsList::class)->name('campaigns.index');
        Route::get('settings', App\Livewire\Admin\Settings::class)->name('settings');
        Route::get('audit-log', App\Livewire\Admin\AuditLog::class)->name('audit-log');
        Route::get('system-health', App\Livewire\Admin\SystemHealth::class)->name('system-health');
        Route::get('roles', App\Livewire\Admin\Roles\RolesList::class)->name('roles.index');
        Route::get('roles/create', App\Livewire\Admin\Roles\CreateRole::class)->name('roles.create');
        Route::get('roles/{role}', App\Livewire\Admin\Roles\ShowRole::class)->name('roles.show');
        Route::get('roles/{role}/edit', App\Livewire\Admin\Roles\EditRole::class)->name('roles.edit');
    });

    // Team Owner Routes
    Route::middleware('role:team-owner')->prefix('team')->group(function () {
        Route::get('/dashboard', App\Livewire\Team\Dashboard::class)->name('team.dashboard');
        Route::get('/billing', [App\Http\Controllers\Team\BillingController::class, 'index'])->name('team.billing');
        Route::get('/members', [App\Http\Controllers\Team\MemberController::class, 'index'])->name('team.members');
        Route::get('/members/{user}', [App\Http\Controllers\Team\MemberController::class, 'show'])->name('team.members.show');
        Route::get('/campaigns', [App\Http\Controllers\Team\CampaignController::class, 'index'])->name('team.campaigns');
        Route::get('/analytics', [App\Http\Controllers\Team\AnalyticsController::class, 'index'])->name('team.analytics');
        Route::get('/settings', [App\Http\Controllers\Team\SettingsController::class, 'index'])->name('team.settings');
        Route::get('/activity', App\Livewire\Team\MemberActivity::class)->name('team.activity');
        Route::get('leads/distribution', App\Livewire\Team\LeadDistribution::class)->name('team.leads.distribution');
        Route::get('collaboration', App\Livewire\Team\CollaborationTools::class)->name('team.collaboration');
        Route::get('metrics', App\Livewire\Team\PerformanceMetrics::class)->name('team.metrics');
        Route::get('chat', App\Livewire\Team\TeamChat::class)->name('team.chat');
        Route::get('tasks', App\Livewire\Team\TaskBoard::class)->name('team.tasks');

        // Team Management
        Route::post('/members/invite', [App\Http\Controllers\Team\MemberController::class, 'invite'])->name('team.members.invite');
        Route::delete('/members/{user}', [App\Http\Controllers\Team\MemberController::class, 'remove'])->name('team.members.remove');
        Route::put('/members/{user}/role', [App\Http\Controllers\Team\MemberController::class, 'updateRole'])->name('team.members.role.update');
    });

    // Marketing Manager Routes
    Route::middleware('role:marketing_manager')->prefix('marketing')->group(function () {
        Route::get('dashboard', [App\Livewire\Marketing\Dashboard::class, '__invoke'])->name('marketing.dashboard');
        Route::get('budget', [App\Livewire\Marketing\BudgetTracker::class, '__invoke'])->name('marketing.budget');
        Route::get('conversions', [App\Livewire\Marketing\ConversionTracker::class, '__invoke'])->name('marketing.conversions');
        Route::get('/campaigns', [App\Http\Controllers\Marketing\CampaignController::class, 'index'])->name('marketing.campaigns');
        Route::get('/campaign-metrics', App\Livewire\Marketing\CampaignMetrics::class)->name('marketing.campaign-metrics');
    });

    // Support Team Routes
    Route::middleware('role:support_agent')->prefix('support')->group(function () {
        Route::get('/dashboard', [App\Livewire\Support\Dashboard::class, '__invoke'])->name('support.dashboard');
        Route::get('/tickets', [App\Http\Controllers\Support\TicketController::class, 'index'])->name('support.tickets');
        Route::get('/users', [App\Http\Controllers\Support\UserController::class, 'index'])->name('support.users');
        Route::get('/knowledge', [App\Http\Controllers\Support\KnowledgeController::class, 'index'])->name('support.knowledge');
    });

    Route::middleware(['auth', 'throttle:6,1'])->group(function () {
        Route::get('2fa', App\Livewire\Auth\TwoFactorVerify::class)->name('2fa.verify');
    });

    // Mobile detection middleware
    Route::middleware(['mobile.detect'])->group(function () {
        Route::get('/dashboard', function () {
            $agent = new Agent();
            return $agent->isMobile()
                ? view('mobile.dashboard')
                : view('dashboard');
        })->name('dashboard');

        Route::get('/leads', function () {
            $agent = new Agent();
            return $agent->isMobile()
                ? view('mobile.leads.index')
                : view('leads.index');
        })->name('leads.index');

        Route::get('/campaigns', function () {
            $agent = new Agent();
            return $agent->isMobile()
                ? view('mobile.campaigns.index')
                : view('campaigns.index');
        })->name('campaigns.index');

        Route::get('/settings', function () {
            $agent = new Agent();
            return $agent->isMobile()
                ? view('mobile.settings.index')
                : view('settings.index');
        })->name('settings.index');

        Route::get('/offline', function () {
            $agent = new Agent();
            return $agent->isMobile()
                ? view('mobile.offline')
                : view('offline');
        })->name('offline');
    });

    // Team Management
    Route::middleware(['auth'])->group(function () {
        Route::put('/current-team', [App\Http\Controllers\CurrentTeamController::class, 'update'])
            ->name('current-team.update');
    });
});
