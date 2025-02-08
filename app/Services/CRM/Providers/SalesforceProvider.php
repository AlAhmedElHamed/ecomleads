<?php

namespace App\Services\CRM\Providers;

use App\Models\Lead;
use App\Services\CRM\Contracts\CRMProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SalesforceProvider implements CRMProviderInterface
{
    protected array $credentials;
    protected ?string $accessToken = null;
    protected array $fieldMapping = [];
    protected string $instanceUrl;

    public function initialize(array $credentials): void
    {
        $this->credentials = $credentials;
        $this->authenticate();
    }

    public function validateCredentials(): bool
    {
        try {
            $this->authenticate();
            return true;
        } catch (\Exception $e) {
            Log::error('Salesforce authentication failed', [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function syncLead(Lead $lead): string
    {
        try {
            $leadData = $this->mapLeadData($lead);
            
            $response = Http::withToken($this->getAccessToken())
                ->post("{$this->instanceUrl}/services/data/v57.0/sobjects/Lead", $leadData);

            if (!$response->successful()) {
                throw new \Exception("Failed to sync lead: " . $response->body());
            }

            $result = $response->json();
            return $result['id'];
        } catch (\Exception $e) {
            Log::error('Failed to sync lead to Salesforce', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function updateLeadStatus(Lead $lead, string $status): bool
    {
        try {
            $mapping = $lead->crmMappings()
                ->where('crm_connection_id', $this->credentials['connection_id'])
                ->first();

            if (!$mapping) {
                throw new \Exception("No CRM mapping found for lead");
            }

            $response = Http::withToken($this->getAccessToken())
                ->patch("{$this->instanceUrl}/services/data/v57.0/sobjects/Lead/{$mapping->crm_lead_id}", [
                    'Status' => $status,
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Failed to update lead status in Salesforce', [
                'lead_id' => $lead->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function getLead(string $crmLeadId): ?array
    {
        try {
            $response = Http::withToken($this->getAccessToken())
                ->get("{$this->instanceUrl}/services/data/v57.0/sobjects/Lead/{$crmLeadId}");

            if (!$response->successful()) {
                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Failed to get lead from Salesforce', [
                'crm_lead_id' => $crmLeadId,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function getLeadFields(): array
    {
        try {
            $response = Http::withToken($this->getAccessToken())
                ->get("{$this->instanceUrl}/services/data/v57.0/sobjects/Lead/describe");

            if (!$response->successful()) {
                throw new \Exception("Failed to get lead fields: " . $response->body());
            }

            $fields = [];
            foreach ($response->json()['fields'] as $field) {
                $fields[] = [
                    'name' => $field['name'],
                    'label' => $field['label'],
                    'type' => $field['type'],
                    'required' => $field['nillable'] === false,
                ];
            }

            return $fields;
        } catch (\Exception $e) {
            Log::error('Failed to get Salesforce lead fields', [
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    public function getFieldMapping(): array
    {
        return $this->fieldMapping;
    }

    public function setFieldMapping(array $mapping): void
    {
        $this->fieldMapping = $mapping;
    }

    public function getLeadStatuses(): array
    {
        try {
            $response = Http::withToken($this->getAccessToken())
                ->get("{$this->instanceUrl}/services/data/v57.0/sobjects/Lead/describe/layouts");

            if (!$response->successful()) {
                throw new \Exception("Failed to get lead statuses: " . $response->body());
            }

            $statuses = [];
            foreach ($response->json()[0]['picklistFields'] as $field) {
                if ($field['name'] === 'Status') {
                    foreach ($field['picklistValues'] as $value) {
                        $statuses[] = [
                            'value' => $value['value'],
                            'label' => $value['label'],
                            'default' => $value['defaultValue'],
                        ];
                    }
                    break;
                }
            }

            return $statuses;
        } catch (\Exception $e) {
            Log::error('Failed to get Salesforce lead statuses', [
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    protected function authenticate(): void
    {
        try {
            $cacheKey = "salesforce_token_{$this->credentials['client_id']}";

            if ($cachedToken = Cache::get($cacheKey)) {
                $this->accessToken = $cachedToken['access_token'];
                $this->instanceUrl = $cachedToken['instance_url'];
                return;
            }

            $response = Http::post('https://login.salesforce.com/services/oauth2/token', [
                'grant_type' => 'password',
                'client_id' => $this->credentials['client_id'],
                'client_secret' => $this->credentials['client_secret'],
                'username' => $this->credentials['username'],
                'password' => $this->credentials['password'] . $this->credentials['security_token'],
            ]);

            if (!$response->successful()) {
                throw new \Exception("Authentication failed: " . $response->body());
            }

            $data = $response->json();
            $this->accessToken = $data['access_token'];
            $this->instanceUrl = $data['instance_url'];

            Cache::put($cacheKey, [
                'access_token' => $this->accessToken,
                'instance_url' => $this->instanceUrl,
            ], now()->addMinutes(55));
        } catch (\Exception $e) {
            Log::error('Salesforce authentication failed', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    protected function getAccessToken(): string
    {
        if (!$this->accessToken) {
            $this->authenticate();
        }
        return $this->accessToken;
    }

    protected function mapLeadData(Lead $lead): array
    {
        $mappedData = [];
        foreach ($this->fieldMapping as $crmField => $localField) {
            $value = data_get($lead->form_data, $localField);
            if ($value !== null) {
                $mappedData[$crmField] = $value;
            }
        }

        // Add required fields if not mapped
        if (!isset($mappedData['Company'])) {
            $mappedData['Company'] = $lead->campaign->name;
        }

        return $mappedData;
    }
}
