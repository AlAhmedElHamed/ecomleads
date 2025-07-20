<?php

declare(strict_types=1);

namespace App\Services\Audit;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class AuditService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function getActivityLogs(Team $team, array $filters = []): Collection
    {
        $query = Activity::where('team_id', $team->id)
            ->with(['causer', 'subject']);

        if (isset($filters['start_date'])) {
            $query->where('created_at', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->where('created_at', '<=', $filters['end_date']);
        }

        if (isset($filters['causer_id'])) {
            $query->where('causer_id', $filters['causer_id']);
        }

        if (isset($filters['subject_type'])) {
            $query->where('subject_type', $filters['subject_type']);
        }

        if (isset($filters['event'])) {
            $query->where('event', $filters['event']);
        }

        if (isset($filters['log_name'])) {
            $query->where('log_name', $filters['log_name']);
        }

        return $query->latest()->get();
    }

    public function getSecuritySettings(Team $team): array
    {
        $cacheKey = "team:{$team->id}:security_settings";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team) {
            return [
                'authentication' => [
                    'two_factor_enabled' => $team->settings['security']['two_factor_enabled'] ?? false,
                    'two_factor_method' => $team->settings['security']['two_factor_method'] ?? 'email',
                    'session_lifetime' => $team->settings['security']['session_lifetime'] ?? 120,
                    'password_policy' => [
                        'min_length' => $team->settings['security']['password_policy']['min_length'] ?? 8,
                        'require_uppercase' => $team->settings['security']['password_policy']['require_uppercase'] ?? true,
                        'require_numbers' => $team->settings['security']['password_policy']['require_numbers'] ?? true,
                        'require_symbols' => $team->settings['security']['password_policy']['require_symbols'] ?? true,
                        'expiry_days' => $team->settings['security']['password_policy']['expiry_days'] ?? 90
                    ]
                ],
                'access_control' => [
                    'ip_whitelist' => $team->settings['security']['ip_whitelist'] ?? [],
                    'allowed_countries' => $team->settings['security']['allowed_countries'] ?? [],
                    'max_login_attempts' => $team->settings['security']['max_login_attempts'] ?? 5,
                    'lockout_duration' => $team->settings['security']['lockout_duration'] ?? 15
                ],
                'data_protection' => [
                    'encryption_enabled' => $team->settings['security']['encryption_enabled'] ?? true,
                    'backup_enabled' => $team->settings['security']['backup_enabled'] ?? true,
                    'data_retention_days' => $team->settings['security']['data_retention_days'] ?? 365,
                    'gdpr_compliance' => $team->settings['security']['gdpr_compliance'] ?? true
                ],
                'api_security' => [
                    'rate_limiting' => [
                        'enabled' => $team->settings['security']['rate_limiting']['enabled'] ?? true,
                        'max_requests' => $team->settings['security']['rate_limiting']['max_requests'] ?? 100,
                        'window_minutes' => $team->settings['security']['rate_limiting']['window_minutes'] ?? 60
                    ],
                    'token_expiry' => $team->settings['security']['token_expiry'] ?? 30,
                    'require_https' => $team->settings['security']['require_https'] ?? true
                ]
            ];
        });
    }

    public function updateSecuritySettings(Team $team, array $settings): array
    {
        $team->settings = array_merge($team->settings ?? [], [
            'security' => $settings
        ]);
        
        $team->save();
        Cache::forget("team:{$team->id}:security_settings");

        return $this->getSecuritySettings($team);
    }

    public function getRolePermissions(Team $team): array
    {
        $cacheKey = "team:{$team->id}:role_permissions";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team) {
            return $team->settings['permissions']['roles'] ?? [];
        });
    }

    public function updateRolePermissions(Team $team, array $roles): array
    {
        $team->settings = array_merge($team->settings ?? [], [
            'permissions' => [
                'roles' => $roles
            ]
        ]);
        
        $team->save();
        Cache::forget("team:{$team->id}:role_permissions");

        return $this->getRolePermissions($team);
    }

    public function getUserPermissions(Team $team, User $user): array
    {
        $cacheKey = "team:{$team->id}:user:{$user->id}:permissions";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team, $user) {
            $role = $team->userRole($user);
            return $team->settings['permissions']['roles'][$role] ?? [];
        });
    }

    public function getAccessControlList(Team $team): array
    {
        $cacheKey = "team:{$team->id}:acl";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($team) {
            return [
                'roles' => $this->getRolePermissions($team),
                'users' => $team->users->map(function ($user) use ($team) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $team->userRole($user),
                        'permissions' => $this->getUserPermissions($team, $user),
                        'last_login' => $user->last_login_at,
                        'two_factor_enabled' => $user->two_factor_enabled,
                        'status' => $user->status
                    ];
                })
            ];
        });
    }

    public function getSecurityAuditReport(Team $team): array
    {
        return [
            'authentication' => $this->getAuthenticationAudit($team),
            'access_control' => $this->getAccessControlAudit($team),
            'data_protection' => $this->getDataProtectionAudit($team),
            'api_security' => $this->getApiSecurityAudit($team),
            'compliance' => $this->getComplianceAudit($team)
        ];
    }

    private function getAuthenticationAudit(Team $team): array
    {
        $settings = $this->getSecuritySettings($team);
        $users = $team->users;

        return [
            'two_factor_adoption' => [
                'enabled_count' => $users->where('two_factor_enabled', true)->count(),
                'total_users' => $users->count(),
                'adoption_rate' => $users->count() > 0 
                    ? ($users->where('two_factor_enabled', true)->count() / $users->count()) * 100 
                    : 0
            ],
            'password_policy' => [
                'strength' => $this->calculatePasswordPolicyStrength($settings['authentication']['password_policy']),
                'last_updated' => $team->settings['security']['password_policy_updated_at'] ?? null
            ],
            'recent_login_attempts' => Activity::where('team_id', $team->id)
                ->where('log_name', 'auth')
                ->where('created_at', '>=', now()->subDays(30))
                ->get()
                ->groupBy('event')
                ->map(fn($group) => $group->count())
        ];
    }

    private function getAccessControlAudit(Team $team): array
    {
        return [
            'role_distribution' => $team->users
                ->groupBy(fn($user) => $team->userRole($user))
                ->map(fn($group) => $group->count()),
            'permission_usage' => $this->getPermissionUsageStats($team),
            'ip_access_logs' => Activity::where('team_id', $team->id)
                ->where('log_name', 'access')
                ->where('created_at', '>=', now()->subDays(30))
                ->get()
                ->groupBy('properties->ip_address')
                ->map(fn($group) => $group->count()),
            'suspicious_activities' => $this->getSuspiciousActivities($team)
        ];
    }

    private function getDataProtectionAudit(Team $team): array
    {
        return [
            'encryption_status' => [
                'enabled' => $team->settings['security']['encryption_enabled'] ?? true,
                'algorithms' => $team->settings['security']['encryption_algorithms'] ?? ['AES-256-CBC']
            ],
            'backup_status' => [
                'enabled' => $team->settings['security']['backup_enabled'] ?? true,
                'last_backup' => $team->settings['security']['last_backup_at'] ?? null,
                'frequency' => $team->settings['security']['backup_frequency'] ?? 'daily'
            ],
            'data_retention' => [
                'policy_days' => $team->settings['security']['data_retention_days'] ?? 365,
                'last_cleanup' => $team->settings['security']['last_cleanup_at'] ?? null
            ],
            'sensitive_data_access' => $this->getSensitiveDataAccessLogs($team)
        ];
    }

    private function getApiSecurityAudit(Team $team): array
    {
        return [
            'rate_limiting' => [
                'blocked_requests' => Activity::where('team_id', $team->id)
                    ->where('log_name', 'api')
                    ->where('event', 'rate_limited')
                    ->where('created_at', '>=', now()->subDays(30))
                    ->count(),
                'settings' => $team->settings['security']['rate_limiting'] ?? []
            ],
            'token_usage' => $this->getApiTokenUsageStats($team),
            'endpoints' => $this->getApiEndpointStats($team)
        ];
    }

    private function getComplianceAudit(Team $team): array
    {
        return [
            'gdpr_status' => [
                'enabled' => $team->settings['security']['gdpr_compliance'] ?? true,
                'data_processing_records' => $this->getDataProcessingRecords($team),
                'consent_logs' => $this->getConsentLogs($team)
            ],
            'audit_logs' => [
                'retention_days' => $team->settings['security']['audit_log_retention_days'] ?? 365,
                'storage_size' => $this->getAuditLogStorageSize($team)
            ],
            'security_measures' => $this->assessSecurityMeasures($team)
        ];
    }

    private function calculatePasswordPolicyStrength(array $policy): string
    {
        $score = 0;
        
        if (($policy['min_length'] ?? 8) >= 12) $score += 2;
        elseif (($policy['min_length'] ?? 8) >= 8) $score += 1;
        
        if ($policy['require_uppercase'] ?? false) $score += 1;
        if ($policy['require_numbers'] ?? false) $score += 1;
        if ($policy['require_symbols'] ?? false) $score += 1;
        if (($policy['expiry_days'] ?? 90) <= 90) $score += 1;

        if ($score >= 5) return 'strong';
        if ($score >= 3) return 'medium';
        return 'weak';
    }

    private function getPermissionUsageStats(Team $team): array
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'permission')
            ->where('created_at', '>=', now()->subDays(30))
            ->get()
            ->groupBy('properties->permission')
            ->map(fn($group) => $group->count())
            ->toArray();
    }

    private function getSuspiciousActivities(Team $team): Collection
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'security')
            ->where('event', 'suspicious')
            ->where('created_at', '>=', now()->subDays(30))
            ->get();
    }

    private function getSensitiveDataAccessLogs(Team $team): Collection
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'data_access')
            ->where('properties->sensitive', true)
            ->where('created_at', '>=', now()->subDays(30))
            ->get();
    }

    private function getApiTokenUsageStats(Team $team): array
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'api')
            ->where('created_at', '>=', now()->subDays(30))
            ->get()
            ->groupBy('properties->token_id')
            ->map(fn($group) => [
                'requests' => $group->count(),
                'last_used' => $group->max('created_at')
            ])
            ->toArray();
    }

    private function getApiEndpointStats(Team $team): array
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'api')
            ->where('created_at', '>=', now()->subDays(30))
            ->get()
            ->groupBy('properties->endpoint')
            ->map(fn($group) => [
                'total_requests' => $group->count(),
                'average_response_time' => $group->avg('properties.response_time'),
                'error_rate' => $group->where('event', 'error')->count() / $group->count()
            ])
            ->toArray();
    }

    private function getDataProcessingRecords(Team $team): Collection
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'gdpr')
            ->where('event', 'data_processing')
            ->where('created_at', '>=', now()->subDays(30))
            ->get();
    }

    private function getConsentLogs(Team $team): Collection
    {
        return Activity::where('team_id', $team->id)
            ->where('log_name', 'gdpr')
            ->where('event', 'consent')
            ->where('created_at', '>=', now()->subDays(30))
            ->get();
    }

    private function getAuditLogStorageSize(Team $team): int
    {
        return DB::table('activity_log')
            ->where('team_id', $team->id)
            ->sum(DB::raw('LENGTH(properties) + LENGTH(description)'));
    }

    private function assessSecurityMeasures(Team $team): array
    {
        $settings = $this->getSecuritySettings($team);
        
        return [
            'authentication' => [
                'status' => $settings['authentication']['two_factor_enabled'] ? 'strong' : 'weak',
                'recommendations' => $this->getAuthenticationRecommendations($settings['authentication'])
            ],
            'access_control' => [
                'status' => !empty($settings['access_control']['ip_whitelist']) ? 'strong' : 'medium',
                'recommendations' => $this->getAccessControlRecommendations($settings['access_control'])
            ],
            'data_protection' => [
                'status' => $settings['data_protection']['encryption_enabled'] ? 'strong' : 'weak',
                'recommendations' => $this->getDataProtectionRecommendations($settings['data_protection'])
            ],
            'api_security' => [
                'status' => $settings['api_security']['rate_limiting']['enabled'] ? 'strong' : 'medium',
                'recommendations' => $this->getApiSecurityRecommendations($settings['api_security'])
            ]
        ];
    }

    private function getAuthenticationRecommendations(array $settings): array
    {
        $recommendations = [];

        if (!$settings['two_factor_enabled']) {
            $recommendations[] = 'Enable two-factor authentication for enhanced security';
        }

        if (($settings['password_policy']['min_length'] ?? 8) < 12) {
            $recommendations[] = 'Increase minimum password length to at least 12 characters';
        }

        if (($settings['password_policy']['expiry_days'] ?? 90) > 90) {
            $recommendations[] = 'Reduce password expiry period to 90 days or less';
        }

        return $recommendations;
    }

    private function getAccessControlRecommendations(array $settings): array
    {
        $recommendations = [];

        if (empty($settings['ip_whitelist'])) {
            $recommendations[] = 'Configure IP whitelist for restricted access';
        }

        if (($settings['max_login_attempts'] ?? 5) > 5) {
            $recommendations[] = 'Reduce maximum login attempts to 5 or less';
        }

        if (($settings['lockout_duration'] ?? 15) < 15) {
            $recommendations[] = 'Increase account lockout duration to at least 15 minutes';
        }

        return $recommendations;
    }

    private function getDataProtectionRecommendations(array $settings): array
    {
        $recommendations = [];

        if (!($settings['encryption_enabled'] ?? true)) {
            $recommendations[] = 'Enable data encryption for sensitive information';
        }

        if (!($settings['backup_enabled'] ?? true)) {
            $recommendations[] = 'Enable regular data backups';
        }

        if (($settings['data_retention_days'] ?? 365) > 365) {
            $recommendations[] = 'Review data retention period and consider reducing it';
        }

        return $recommendations;
    }

    private function getApiSecurityRecommendations(array $settings): array
    {
        $recommendations = [];

        if (!($settings['rate_limiting']['enabled'] ?? true)) {
            $recommendations[] = 'Enable API rate limiting';
        }

        if (($settings['rate_limiting']['max_requests'] ?? 100) > 100) {
            $recommendations[] = 'Reduce API rate limit threshold';
        }

        if (($settings['token_expiry'] ?? 30) > 30) {
            $recommendations[] = 'Reduce API token expiry period';
        }

        return $recommendations;
    }
}
