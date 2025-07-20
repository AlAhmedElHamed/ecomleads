<?php

declare(strict_types=1);

namespace App\Services\Integration;

use App\Models\Team;
use App\Models\Integration;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class IntegrationService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function getIntegrations(Team $team): Collection
    {
        return Integration::where('team_id', $team->id)
            ->with('lastSync')
            ->get();
    }

    public function createIntegration(Team $team, array $data): Integration
    {
        $integration = new Integration([
            'name' => $data['name'],
            'provider' => $data['provider'],
            'status' => 'pending',
            'credentials' => $this->encryptCredentials($data['credentials']),
            'settings' => $data['settings'] ?? [],
            'metadata' => [
                'created_by' => auth()->id(),
                'last_validated_at' => null,
                'error_count' => 0,
                'last_error' => null
            ]
        ]);

        $integration->team()->associate($team);
        $integration->save();

        // Validate the integration
        $this->validateIntegration($integration);

        return $integration->fresh();
    }

    public function updateIntegration(Integration $integration, array $data): Integration
    {
        $integration->update([
            'name' => $data['name'] ?? $integration->name,
            'credentials' => isset($data['credentials']) 
                ? $this->encryptCredentials($data['credentials'])
                : $integration->credentials,
            'settings' => array_merge($integration->settings, $data['settings'] ?? []),
            'metadata' => array_merge($integration->metadata, [
                'updated_by' => auth()->id(),
                'updated_at' => now()
            ])
        ]);

        if (isset($data['credentials'])) {
            $this->validateIntegration($integration);
        }

        return $integration->fresh();
    }

    public function deleteIntegration(Integration $integration): bool
    {
        // Revoke access tokens if applicable
        $this->revokeIntegrationAccess($integration);
        
        return $integration->delete();
    }

    public function validateIntegration(Integration $integration): bool
    {
        try {
            $credentials = $this->decryptCredentials($integration->credentials);
            $valid = $this->testIntegrationConnection($integration->provider, $credentials);

            $integration->update([
                'status' => $valid ? 'active' : 'invalid',
                'metadata' => array_merge($integration->metadata, [
                    'last_validated_at' => now(),
                    'last_error' => $valid ? null : 'Failed to validate credentials'
                ])
            ]);

            return $valid;
        } catch (\Exception $e) {
            Log::error('Integration validation failed', [
                'integration_id' => $integration->id,
                'error' => $e->getMessage()
            ]);

            $integration->update([
                'status' => 'error',
                'metadata' => array_merge($integration->metadata, [
                    'last_validated_at' => now(),
                    'error_count' => ($integration->metadata['error_count'] ?? 0) + 1,
                    'last_error' => $e->getMessage()
                ])
            ]);

            return false;
        }
    }

    public function refreshOAuthToken(Integration $integration): bool
    {
        try {
            $credentials = $this->decryptCredentials($integration->credentials);

            if (!isset($credentials['refresh_token'])) {
                throw new \Exception('No refresh token available');
            }

            $response = Http::post($this->getOAuthTokenUrl($integration->provider), [
                'grant_type' => 'refresh_token',
                'refresh_token' => $credentials['refresh_token'],
                'client_id' => config("services.{$integration->provider}.client_id"),
                'client_secret' => config("services.{$integration->provider}.client_secret")
            ]);

            if (!$response->successful()) {
                throw new \Exception('Failed to refresh token: ' . $response->body());
            }

            $newCredentials = array_merge($credentials, [
                'access_token' => $response['access_token'],
                'refresh_token' => $response['refresh_token'] ?? $credentials['refresh_token'],
                'expires_at' => isset($response['expires_in']) 
                    ? now()->addSeconds($response['expires_in'])->toDateTimeString()
                    : null
            ]);

            $integration->update([
                'credentials' => $this->encryptCredentials($newCredentials),
                'metadata' => array_merge($integration->metadata, [
                    'last_token_refresh' => now()
                ])
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('OAuth token refresh failed', [
                'integration_id' => $integration->id,
                'error' => $e->getMessage()
            ]);

            $integration->update([
                'status' => 'error',
                'metadata' => array_merge($integration->metadata, [
                    'error_count' => ($integration->metadata['error_count'] ?? 0) + 1,
                    'last_error' => $e->getMessage()
                ])
            ]);

            return false;
        }
    }

    public function getIntegrationStatus(Integration $integration): array
    {
        $cacheKey = "integration:{$integration->id}:status";

        return Cache::remember($cacheKey, 300, function () use ($integration) {
            return [
                'status' => $integration->status,
                'last_sync' => $integration->lastSync?->created_at,
                'error_count' => $integration->metadata['error_count'] ?? 0,
                'last_error' => $integration->metadata['last_error'] ?? null,
                'last_validated_at' => $integration->metadata['last_validated_at'] ?? null,
                'token_expires_at' => $this->getTokenExpiryDate($integration),
                'features' => $this->getIntegrationFeatures($integration->provider),
                'limits' => $this->getIntegrationLimits($integration),
                'usage' => $this->getIntegrationUsage($integration)
            ];
        });
    }

    public function syncIntegration(Integration $integration): bool
    {
        try {
            // Refresh token if needed
            if ($this->shouldRefreshToken($integration)) {
                $this->refreshOAuthToken($integration);
            }

            // Perform the sync based on integration provider
            $syncMethod = 'sync' . Str::studly($integration->provider);
            if (method_exists($this, $syncMethod)) {
                $result = $this->$syncMethod($integration);
            } else {
                throw new \Exception("Sync method not implemented for {$integration->provider}");
            }

            $integration->lastSync()->create([
                'status' => 'success',
                'details' => $result
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Integration sync failed', [
                'integration_id' => $integration->id,
                'error' => $e->getMessage()
            ]);

            $integration->lastSync()->create([
                'status' => 'error',
                'details' => ['error' => $e->getMessage()]
            ]);

            return false;
        }
    }

    private function encryptCredentials(array $credentials): string
    {
        return encrypt(json_encode($credentials));
    }

    private function decryptCredentials(string $encrypted): array
    {
        return json_decode(decrypt($encrypted), true);
    }

    private function testIntegrationConnection(string $provider, array $credentials): bool
    {
        $testMethod = 'test' . Str::studly($provider) . 'Connection';
        
        if (method_exists($this, $testMethod)) {
            return $this->$testMethod($credentials);
        }

        // Default test implementation
        try {
            $baseUrl = $this->getApiBaseUrl($provider);
            $response = Http::withToken($credentials['access_token'])
                ->get($baseUrl . '/test');

            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Failed to test {$provider} connection", [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    private function revokeIntegrationAccess(Integration $integration): void
    {
        try {
            $credentials = $this->decryptCredentials($integration->credentials);
            
            if (isset($credentials['access_token'])) {
                $revokeUrl = $this->getRevokeTokenUrl($integration->provider);
                
                Http::post($revokeUrl, [
                    'token' => $credentials['access_token'],
                    'client_id' => config("services.{$integration->provider}.client_id"),
                    'client_secret' => config("services.{$integration->provider}.client_secret")
                ]);
            }
        } catch (\Exception $e) {
            Log::warning("Failed to revoke integration access", [
                'integration_id' => $integration->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function shouldRefreshToken(Integration $integration): bool
    {
        $credentials = $this->decryptCredentials($integration->credentials);
        
        if (!isset($credentials['expires_at'])) {
            return false;
        }

        $expiryDate = Carbon::parse($credentials['expires_at']);
        return $expiryDate->subMinutes(5)->isPast();
    }

    private function getTokenExpiryDate(Integration $integration): ?string
    {
        try {
            $credentials = $this->decryptCredentials($integration->credentials);
            return $credentials['expires_at'] ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function getIntegrationFeatures(string $provider): array
    {
        return config("integrations.{$provider}.features", []);
    }

    private function getIntegrationLimits(Integration $integration): array
    {
        $provider = $integration->provider;
        return config("integrations.{$provider}.limits", [
            'requests_per_second' => 10,
            'requests_per_day' => 10000
        ]);
    }

    private function getIntegrationUsage(Integration $integration): array
    {
        $cacheKey = "integration:{$integration->id}:usage";

        return Cache::remember($cacheKey, 300, function () use ($integration) {
            return [
                'requests_today' => $this->getRequestCount($integration, 'daily'),
                'requests_this_month' => $this->getRequestCount($integration, 'monthly')
            ];
        });
    }

    private function getRequestCount(Integration $integration, string $period): int
    {
        $query = $integration->requests();

        if ($period === 'daily') {
            $query->whereDate('created_at', today());
        } elseif ($period === 'monthly') {
            $query->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year);
        }

        return $query->count();
    }

    private function getApiBaseUrl(string $provider): string
    {
        return config("services.{$provider}.api_url");
    }

    private function getOAuthTokenUrl(string $provider): string
    {
        return config("services.{$provider}.token_url");
    }

    private function getRevokeTokenUrl(string $provider): string
    {
        return config("services.{$provider}.revoke_url");
    }
}
