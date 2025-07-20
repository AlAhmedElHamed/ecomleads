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
use App\Http\Controllers\Campaigns\DynamicContentController;
use App\Http\Controllers\Marketing\DashboardController;
use App\Http\Controllers\Marketing\CampaignController;
use App\Http\Controllers\Marketing\TemplateController;
use App\Http\Controllers\Marketing\AnalyticsController;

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

    // User routes
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('profile', App\Livewire\User\Profile::class)->name('profile');
        Route::get('settings', App\Livewire\User\Settings::class)->name('settings');
    });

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

        // Campaigns Management
        Route::get('campaigns', App\Livewire\Admin\Campaigns\CampaignsList::class)->name('campaigns.index');
        Route::get('campaigns/create', App\Livewire\Admin\Campaigns\CreateCampaign::class)->name('campaigns.create');
        Route::get('campaigns/{campaign}', App\Livewire\Admin\Campaigns\ShowCampaign::class)->name('campaigns.show');
        Route::get('campaigns/{campaign}/edit', App\Livewire\Admin\Campaigns\EditCampaign::class)->name('campaigns.edit');

        // Marketing Campaigns
        Route::get('/marketing-campaigns', App\Livewire\Admin\MarketingCampaigns\CampaignsList::class)->name('marketing-campaigns.index');
        Route::get('/marketing-campaigns/create', App\Livewire\Admin\MarketingCampaigns\CreateCampaign::class)->name('marketing-campaigns.create');
        Route::get('/marketing-campaigns/{campaign}', App\Livewire\Admin\MarketingCampaigns\ShowCampaign::class)->name('marketing-campaigns.show');
        Route::get('/marketing-campaigns/{campaign}/edit', App\Livewire\Admin\MarketingCampaigns\EditCampaign::class)->name('marketing-campaigns.edit');
    });

    // Team routes
    Route::middleware(['auth', 'role:team-owner,marketing-manager,support'])->prefix('team')->name('team.')->group(function () {
        // Dashboard
        Route::get('/dashboard', App\Livewire\Team\Dashboard::class)->name('dashboard');

        // Analytics & Tracking
        Route::get('/analytics', App\Livewire\Team\Analytics::class)->name('analytics');
        
        // Campaigns
        Route::get('/campaigns', App\Livewire\Team\Campaigns::class)->name('campaigns');
        Route::get('/campaigns/create', App\Livewire\Team\Campaigns\Create::class)->name('campaigns.create');
        Route::get('/campaigns/{campaign}', App\Livewire\Team\Campaigns\Show::class)->name('campaigns.show');
        Route::get('/campaigns/{campaign}/edit', App\Livewire\Team\Campaigns\Edit::class)->name('campaigns.edit');
        
        // Team Members
        Route::get('/members', App\Livewire\Team\Members::class)->name('members');
        Route::get('/members/{user}', App\Livewire\Team\Members\Show::class)->name('members.show');
        
        // Communication Hub
        Route::get('/communication', App\Livewire\Team\Communication::class)->name('communication');
        
        // Brand Assets
        Route::get('/brand-assets', App\Livewire\Team\BrandAssets::class)->name('brand-assets');
        
        // Reports & Analytics
        Route::get('/reports', App\Livewire\Team\Reports::class)->name('reports');
        
        // Billing & Subscription
        Route::get('/billing', App\Livewire\Team\Billing::class)->name('billing');
        
        // Team Settings
        Route::get('/settings', App\Livewire\Team\Settings::class)->name('settings');
        
        // Performance
        Route::get('/performance', App\Livewire\Team\Performance::class)->name('performance');
        
        // Lead Management
        Route::get('/leads', App\Livewire\Team\Leads::class)->name('leads');
        
        // Budget & Billing
        Route::get('/budget', App\Livewire\Team\Budget::class)->name('budget');
        
        // Performance Metrics
        Route::get('/performance', App\Livewire\Team\Performance::class)->name('performance');
        
        // Reporting Center
        Route::get('/reports', App\Livewire\Team\Reports::class)->name('reports');
        
        // Communication Hub
        Route::get('/communication', App\Livewire\Team\Communication::class)->name('communication');
        
        // Brand Asset Management
        Route::get('/brand-assets', App\Livewire\Team\BrandAssets::class)->name('brand-assets');
        
        // Team Workspace
        Route::get('/workspace', App\Livewire\Team\Workspace::class)->name('workspace');
        
        // Audit & Security
        Route::get('/audit', App\Livewire\Team\Audit::class)->name('audit');
        
        // Integration Management
        Route::get('/integrations', App\Livewire\Team\Integrations::class)->name('integrations');
        Route::get('/analytics-tracking', App\Livewire\Team\AnalyticsTracking::class)->name('analytics-tracking');
        Route::get('/communication-hub', App\Livewire\Team\CommunicationHub::class)->name('communication-hub');
        Route::get('/members/{user}', App\Livewire\Team\Member::class)->name('members.show');
        Route::get('/budget', App\Livewire\Team\Billing::class)->name('budget');
        Route::get('/leads', App\Livewire\Team\LeadDistribution::class)->name('leads');
        Route::get('/settings', App\Livewire\Team\Settings::class)->name('settings');
        Route::get('/integrations', App\Livewire\Team\SocialMediaIntegrations::class)->name('integrations');

        // Team Management
        Route::post('/members/invite', App\Livewire\Team\InviteMember::class)->name('members.invite');
        Route::delete('/members/{user}', [App\Http\Controllers\Team\MemberController::class, 'remove'])->name('members.remove');
        Route::put('/members/{user}/role', [App\Http\Controllers\Team\MemberController::class, 'updateRole'])->name('members.role.update');
    });

    // Marketing routes
    Route::middleware('role:marketing-manager')->prefix('marketing')->name('marketing.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Marketing\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/campaigns', [App\Http\Controllers\Marketing\CampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/campaigns/{campaign}', [App\Http\Controllers\Marketing\CampaignController::class, 'show'])->name('campaigns.show');
        Route::get('/campaigns/{campaign}/edit', [App\Http\Controllers\Marketing\CampaignController::class, 'edit'])->name('campaigns.edit');
        Route::get('/campaigns/{campaign}/content', [App\Http\Controllers\Marketing\CampaignController::class, 'content'])->name('campaigns.content');
        Route::get('/templates', [App\Http\Controllers\Marketing\TemplateController::class, 'index'])->name('templates');
        Route::get('/analytics', [App\Http\Controllers\Marketing\AnalyticsController::class, 'index'])->name('analytics');
    });

    // Support routes
    Route::middleware('role:support')->prefix('support')->name('support.')->group(function () {
        Route::get('/dashboard', App\Livewire\Support\Dashboard::class)->name('dashboard');
        Route::get('/metrics', App\Livewire\Support\SupportMetrics::class)->name('metrics');
        Route::get('/knowledge-base', App\Livewire\Support\KnowledgeBaseList::class)->name('knowledge-base');
        Route::get('/tickets', App\Livewire\Support\TicketList::class)->name('tickets');
        Route::get('/tickets/create', App\Livewire\Support\CreateTicket::class)->name('tickets.create');
        Route::get('/tickets/{ticket}', App\Livewire\Support\ShowTicket::class)->name('tickets.show');
        Route::get('/users', App\Livewire\Support\UserList::class)->name('users');
    });

    // Social Accounts
    Route::get('social-accounts', App\Livewire\SocialAccounts\ManageSocialAccounts::class)->name('social-accounts');

    // Campaigns
    Route::get('campaigns', App\Livewire\Campaigns\ManageCampaigns::class)->name('campaigns');
    Route::get('campaigns/create', App\Livewire\Campaigns\CreateSocialCampaign::class)->name('campaigns.create');
    Route::get('campaigns/{campaign}/edit', App\Livewire\Campaigns\EditCampaign::class)->name('campaigns.edit');
    Route::get('campaigns/{campaign}/ad-sets/create', App\Livewire\AdSets\CreateAdSet::class)->name('campaigns.ad-sets.create');
    Route::get('campaigns/{campaign}/ad-sets/{adSet}/creatives/create', App\Livewire\Creatives\CreateCreative::class)->name('campaigns.ad-sets.creatives.create');
    Route::get('campaigns/{campaign}/dynamic-content', [App\Http\Controllers\Campaigns\DynamicContentController::class, 'index'])->name('campaigns.dynamic-content');

    // Lead Forms
    Route::get('lead-forms', App\Livewire\LeadForms\ManageLeadForms::class)->name('lead-forms.index');
    Route::get('lead-forms/create', App\Livewire\LeadForms\CreateLeadForm::class)->name('lead-forms.create');

    // Leads
    Route::get('leads', App\Livewire\Leads\LeadsList::class)->name('leads.index');
    Route::get('leads/create', App\Livewire\Leads\CreateLead::class)->name('leads.create');

    // Budgets
    Route::get('budgets', App\Livewire\Budgets\ManageBudgets::class)->name('budgets.index');
    Route::get('budgets/create', App\Livewire\Budgets\CreateBudget::class)->name('budgets.create');

    // Schedules
    Route::get('schedules', App\Livewire\Schedules\ManageSchedules::class)->name('schedules.index');
    Route::get('schedules/create', App\Livewire\Schedules\CreateSchedule::class)->name('schedules.create');

    // A/B Tests
    Route::get('ab-tests', App\Livewire\AbTests\ManageAbTests::class)->name('ab-tests.index');
    Route::get('ab-tests/create', App\Livewire\AbTests\CreateAbTest::class)->name('ab-tests.create');
    Route::get('ab-tests/{abTest}/edit', App\Livewire\AbTests\EditAbTest::class)->name('ab-tests.edit');
    Route::get('ab-tests/{abTest}/results', App\Livewire\AbTests\ViewAbTestResults::class)->name('ab-tests.results');

    // Asset Management
    Route::get('assets', App\Livewire\Assets\ManageAssets::class)->name('assets.index');
    Route::get('assets/create', [App\Http\Controllers\Assets\AssetController::class, 'create'])->name('assets.create');
    Route::post('assets', [App\Http\Controllers\Assets\AssetController::class, 'store'])->name('assets.store');
    Route::get('assets/{asset}/edit', [App\Http\Controllers\Assets\AssetController::class, 'edit'])->name('assets.edit');
    Route::put('assets/{asset}', [App\Http\Controllers\Assets\AssetController::class, 'update'])->name('assets.update');
    Route::delete('assets/{asset}', [App\Http\Controllers\Assets\AssetController::class, 'destroy'])->name('assets.destroy');

    // User Activity
    Route::get('/user-activity', App\Livewire\UserActivity\ActivityMonitor::class)->name('user-activity');
    Route::get('/staff-performance', App\Livewire\Support\StaffPerformance::class)->name('staff-performance');

    // Notifications
    Route::get('notifications', App\Livewire\Notification\NotificationList::class)->name('notifications.index');

    // Notification Routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/notifications', App\Livewire\Notification\NotificationList::class)->name('notifications.index');
        Route::get('/notifications/{notification}', App\Livewire\Notification\NotificationList::class)->name('notifications.show');
    });

    // Report Routes
    Route::middleware(['auth'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', App\Livewire\Reports\ReportList::class)->name('index');
        Route::get('/{report}/export', App\Livewire\Reports\DownloadExport::class)->name('export');
        Route::get('/exports/{export}/download', App\Livewire\Reports\DownloadExport::class)->name('exports.download');
        Route::get('/snapshots/{snapshot}', App\Livewire\Reports\ViewSnapshot::class)->name('snapshots.view');
        Route::get('/custom', App\Livewire\Reports\ReportCenter::class)->name('custom');
        Route::get('/custom/{report}', App\Livewire\Reports\ReportCenter::class)->name('edit');
        Route::get('/custom/{report}/show', App\Livewire\Reports\ReportCenter::class)->name('show');
    });

    // Admin Routes
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('analytics', App\Livewire\Admin\Analytics::class)->name('analytics');
        Route::get('audit-log', App\Livewire\Admin\AuditLog::class)->name('audit-log');
        Route::get('settings', App\Livewire\Admin\Settings::class)->name('settings');
        Route::get('system-health', App\Livewire\Admin\SystemHealth::class)->name('system-health');
        
        // Users Management
        Route::get('users', App\Livewire\Admin\Users\UsersList::class)->name('users.index');
        Route::get('users/create', App\Livewire\Admin\Users\CreateUser::class)->name('users.create');
        Route::get('users/{user}', App\Livewire\Admin\Users\ShowUser::class)->name('users.show');
        Route::get('users/{user}/edit', App\Livewire\Admin\Users\EditUser::class)->name('users.edit');
        
        // Roles Management
        Route::get('roles', App\Livewire\Admin\Roles\RolesList::class)->name('roles.index');
        Route::get('roles/create', App\Livewire\Admin\Roles\CreateRole::class)->name('roles.create');
        Route::get('roles/{role}', App\Livewire\Admin\Roles\ShowRole::class)->name('roles.show');
        Route::get('roles/{role}/edit', App\Livewire\Admin\Roles\EditRole::class)->name('roles.edit');

        // Teams Management
        Route::get('teams', App\Livewire\Admin\Teams\TeamsList::class)->name('teams.index');
        Route::get('teams/create', App\Livewire\Admin\Teams\CreateTeam::class)->name('teams.create');
        Route::get('teams/{team}', App\Livewire\Admin\Teams\ShowTeam::class)->name('teams.show');
        Route::get('teams/{team}/edit', App\Livewire\Admin\Teams\EditTeam::class)->name('teams.edit');

        // Campaigns Management
        Route::get('campaigns', App\Livewire\Admin\Campaigns\CampaignsList::class)->name('campaigns.index');
        Route::get('campaigns/create', App\Livewire\Admin\Campaigns\CreateCampaign::class)->name('campaigns.create');
        Route::get('campaigns/{campaign}', App\Livewire\Admin\Campaigns\ShowCampaign::class)->name('campaigns.show');
        Route::get('campaigns/{campaign}/edit', App\Livewire\Admin\Campaigns\EditCampaign::class)->name('campaigns.edit');

        // Leads Routes
        Route::get('leads', App\Livewire\Leads\LeadsList::class)->name('leads.index');
        Route::get('leads/create', App\Livewire\Leads\CreateLead::class)->name('leads.create');
        Route::get('leads/manage', App\Livewire\Leads\ManageLeads::class)->name('leads.manage');

        // Reports Routes
        Route::get('reports', App\Livewire\Reports\ReportCenter::class)->name('reports.index');
        Route::get('reports/exports/{export}/download', App\Livewire\Reports\DownloadExport::class)->name('reports.exports.download');
        Route::get('reports/snapshots/{snapshot}', App\Livewire\Reports\ViewSnapshot::class)->name('reports.snapshots.view');

        // Team Routes
        Route::get('/teams/members', App\Livewire\Team\Members::class)->name('teams.members');
        Route::get('/teams/members/{member}', App\Livewire\Team\Member::class)->name('teams.members.show');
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
        Route::put('/current-team', App\Livewire\Team\UpdateCurrentTeam::class)->name('current-team.update');
    });

    // Payment and Refund Routes
    Route::middleware(['auth'])->prefix('payment')->name('payment.')->group(function () {
        Route::get('/refunds', App\Livewire\Payment\RefundManager::class)->name('refunds');
        Route::get('/refunds/{transactionId}', App\Livewire\Payment\RefundManager::class)->name('refunds.process');

        // Instapay Routes
        Route::get('/instapay', App\Livewire\Payment\InstapayManager::class)->name('instapay');
        Route::post('/instapay/callback', App\Livewire\Payment\InstapayCallback::class)->name('instapay.callback');
        Route::post('/instapay/webhook', App\Livewire\Payment\InstapayWebhook::class)->name('instapay.webhook');

        // Auto-recharge Routes
        Route::get('/auto-recharge', App\Livewire\Payment\AutoRechargeManager::class)->name('auto-recharge');
    });
});
