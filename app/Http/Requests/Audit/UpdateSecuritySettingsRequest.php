<?php

declare(strict_types=1);

namespace App\Http\Requests\Audit;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSecuritySettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('updateSecuritySettings', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'authentication' => ['required', 'array'],
            'authentication.two_factor_enabled' => ['boolean'],
            'authentication.two_factor_method' => ['string', 'in:email,sms,app'],
            'authentication.session_lifetime' => ['integer', 'min:30', 'max:1440'],
            'authentication.password_policy' => ['array'],
            'authentication.password_policy.min_length' => ['integer', 'min:8', 'max:32'],
            'authentication.password_policy.require_uppercase' => ['boolean'],
            'authentication.password_policy.require_numbers' => ['boolean'],
            'authentication.password_policy.require_symbols' => ['boolean'],
            'authentication.password_policy.expiry_days' => ['integer', 'min:30', 'max:365'],

            'access_control' => ['required', 'array'],
            'access_control.ip_whitelist' => ['array'],
            'access_control.ip_whitelist.*' => ['ip'],
            'access_control.allowed_countries' => ['array'],
            'access_control.allowed_countries.*' => ['string', 'size:2'],
            'access_control.max_login_attempts' => ['integer', 'min:3', 'max:10'],
            'access_control.lockout_duration' => ['integer', 'min:5', 'max:1440'],

            'data_protection' => ['required', 'array'],
            'data_protection.encryption_enabled' => ['boolean'],
            'data_protection.backup_enabled' => ['boolean'],
            'data_protection.data_retention_days' => ['integer', 'min:30', 'max:3650'],
            'data_protection.gdpr_compliance' => ['boolean'],

            'api_security' => ['required', 'array'],
            'api_security.rate_limiting' => ['array'],
            'api_security.rate_limiting.enabled' => ['boolean'],
            'api_security.rate_limiting.max_requests' => ['integer', 'min:10', 'max:1000'],
            'api_security.rate_limiting.window_minutes' => ['integer', 'min:1', 'max:1440'],
            'api_security.token_expiry' => ['integer', 'min:1', 'max:365'],
            'api_security.require_https' => ['boolean']
        ];
    }

    public function messages(): array
    {
        return [
            'authentication.two_factor_method.in' => 'Invalid two-factor authentication method.',
            'authentication.session_lifetime.min' => 'Session lifetime must be at least 30 minutes.',
            'authentication.session_lifetime.max' => 'Session lifetime cannot exceed 24 hours.',
            'authentication.password_policy.min_length.min' => 'Password must be at least 8 characters.',
            'authentication.password_policy.min_length.max' => 'Password cannot exceed 32 characters.',
            'authentication.password_policy.expiry_days.min' => 'Password expiry must be at least 30 days.',
            'authentication.password_policy.expiry_days.max' => 'Password expiry cannot exceed 365 days.',

            'access_control.ip_whitelist.*.ip' => 'Invalid IP address format.',
            'access_control.allowed_countries.*.size' => 'Country code must be exactly 2 characters.',
            'access_control.max_login_attempts.min' => 'Maximum login attempts must be at least 3.',
            'access_control.max_login_attempts.max' => 'Maximum login attempts cannot exceed 10.',
            'access_control.lockout_duration.min' => 'Lockout duration must be at least 5 minutes.',
            'access_control.lockout_duration.max' => 'Lockout duration cannot exceed 24 hours.',

            'data_protection.data_retention_days.min' => 'Data retention period must be at least 30 days.',
            'data_protection.data_retention_days.max' => 'Data retention period cannot exceed 10 years.',

            'api_security.rate_limiting.max_requests.min' => 'Rate limit must be at least 10 requests.',
            'api_security.rate_limiting.max_requests.max' => 'Rate limit cannot exceed 1000 requests.',
            'api_security.rate_limiting.window_minutes.min' => 'Rate limit window must be at least 1 minute.',
            'api_security.rate_limiting.window_minutes.max' => 'Rate limit window cannot exceed 24 hours.',
            'api_security.token_expiry.min' => 'Token expiry must be at least 1 day.',
            'api_security.token_expiry.max' => 'Token expiry cannot exceed 365 days.'
        ];
    }
}
