<?php

namespace App\Providers;

use App\Models\SupportTicket;
use App\Models\KnowledgeBase;
use App\Policies\SupportTicketPolicy;
use App\Policies\KnowledgeBasePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        SupportTicket::class => SupportTicketPolicy::class,
        KnowledgeBase::class => KnowledgeBasePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('manage-support', function ($user) {
            return $user->hasTeamRole($user->currentTeam, 'admin') ||
                   $user->hasTeamRole($user->currentTeam, 'support_staff');
        });

        Gate::define('manage-knowledge-base', function ($user) {
            return $user->hasTeamRole($user->currentTeam, 'admin') ||
                   $user->hasTeamRole($user->currentTeam, 'support_staff');
        });
    }
}
