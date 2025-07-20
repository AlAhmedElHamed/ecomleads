<?php

declare(strict_types=1);

namespace App\Http\Requests\Integration;

use Illuminate\Foundation\Http\FormRequest;

class StoreIntegrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('createIntegration', $this->user()->currentTeam);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['required', 'string', 'in:' . implode(',', $this->getAllowedProviders())],
            'credentials' => ['required', 'array'],
            'credentials.client_id' => ['required_if:provider,oauth2', 'string'],
            'credentials.client_secret' => ['required_if:provider,oauth2', 'string'],
            'credentials.access_token' => ['required_if:provider,token', 'string'],
            'credentials.refresh_token' => ['nullable', 'string'],
            'credentials.api_key' => ['required_if:provider,apikey', 'string'],
            'credentials.api_secret' => ['required_if:provider,apikey', 'string'],
            'credentials.webhook_url' => ['nullable', 'url'],
            'credentials.webhook_secret' => ['nullable', 'string'],
            'settings' => ['nullable', 'array'],
            'settings.sync_frequency' => ['nullable', 'string', 'in:realtime,hourly,daily,weekly'],
            'settings.webhook_events' => ['nullable', 'array'],
            'settings.webhook_events.*' => ['string'],
            'settings.rate_limit' => ['nullable', 'integer', 'min:1'],
            'settings.timeout' => ['nullable', 'integer', 'min:1', 'max:30'],
            'settings.retry_attempts' => ['nullable', 'integer', 'min:0', 'max:5']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Integration name is required.',
            'provider.required' => 'Integration provider is required.',
            'provider.in' => 'Invalid integration provider specified.',
            'credentials.required' => 'Integration credentials are required.',
            'credentials.client_id.required_if' => 'Client ID is required for OAuth2 integrations.',
            'credentials.client_secret.required_if' => 'Client secret is required for OAuth2 integrations.',
            'credentials.access_token.required_if' => 'Access token is required for token-based integrations.',
            'credentials.api_key.required_if' => 'API key is required for API key integrations.',
            'credentials.api_secret.required_if' => 'API secret is required for API key integrations.',
            'credentials.webhook_url.url' => 'Invalid webhook URL format.',
            'settings.sync_frequency.in' => 'Invalid sync frequency specified.',
            'settings.rate_limit.min' => 'Rate limit must be at least 1.',
            'settings.timeout.min' => 'Timeout must be at least 1 second.',
            'settings.timeout.max' => 'Timeout cannot exceed 30 seconds.',
            'settings.retry_attempts.min' => 'Retry attempts cannot be negative.',
            'settings.retry_attempts.max' => 'Retry attempts cannot exceed 5.'
        ];
    }

    private function getAllowedProviders(): array
    {
        return [
            'oauth2',
            'token',
            'apikey',
            'facebook',
            'google',
            'twitter',
            'linkedin',
            'instagram',
            'slack',
            'github',
            'stripe',
            'mailchimp',
            'hubspot',
            'salesforce',
            'zendesk',
            'intercom',
            'zapier'
        ];
    }
}
