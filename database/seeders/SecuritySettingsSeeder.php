<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SecuritySettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Session Settings
        Setting::set('session_lifetime', 120, 'integer', 'security', 'Session lifetime in minutes');
        Setting::set('session_secure', true, 'boolean', 'security', 'Require secure session cookies');
        Setting::set('session_http_only', true, 'boolean', 'security', 'HttpOnly flag for session cookies');
        Setting::set('session_same_site', 'lax', 'string', 'security', 'SameSite attribute for cookies');

        // Password Policy
        Setting::set('password_min_length', 8, 'integer', 'security', 'Minimum password length');
        Setting::set('password_require_uppercase', true, 'boolean', 'security', 'Require uppercase letters');
        Setting::set('password_require_numeric', true, 'boolean', 'security', 'Require numbers');
        Setting::set('password_require_special_char', true, 'boolean', 'security', 'Require special characters');
        Setting::set('password_history', 3, 'integer', 'security', 'Number of previous passwords to remember');
        Setting::set('password_expiry_days', 90, 'integer', 'security', 'Password expiry in days');

        // Security Headers
        Setting::set('x_frame_options', 'SAMEORIGIN', 'string', 'security', 'X-Frame-Options header');
        Setting::set('x_content_type_options', 'nosniff', 'string', 'security', 'X-Content-Type-Options header');
        Setting::set('x_xss_protection', '1; mode=block', 'string', 'security', 'X-XSS-Protection header');
        Setting::set('referrer_policy', 'strict-origin-when-cross-origin', 'string', 'security', 'Referrer-Policy header');
        Setting::set('content_security_policy', "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval';", 'string', 'security', 'Content-Security-Policy header');

        // CORS Settings
        Setting::set('cors_allowed_origins', ['*'], 'json', 'security', 'Allowed origins for CORS');
        Setting::set('cors_allowed_methods', ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'], 'json', 'security', 'Allowed HTTP methods for CORS');
        Setting::set('cors_allowed_headers', ['Content-Type', 'X-Requested-With', 'Authorization'], 'json', 'security', 'Allowed headers for CORS');
        Setting::set('cors_exposed_headers', [], 'json', 'security', 'Exposed headers for CORS');
        Setting::set('cors_max_age', 86400, 'integer', 'security', 'Max age for CORS preflight requests');
        Setting::set('cors_supports_credentials', true, 'boolean', 'security', 'Support credentials for CORS');

        // Rate Limits
        Setting::set('api_rate_limit', 60, 'integer', 'security', 'API requests per minute');
        Setting::set('api_rate_limit_window', 1, 'integer', 'security', 'API rate limit window in minutes');
        Setting::set('login_attempts', 5, 'integer', 'security', 'Maximum login attempts');
        Setting::set('login_lockout_time', 15, 'integer', 'security', 'Login lockout duration in minutes');
        Setting::set('password_reset_limit', 3, 'integer', 'security', 'Password reset attempts per hour');
        Setting::set('password_reset_window', 60, 'integer', 'security', 'Password reset window in minutes');
    }
}
