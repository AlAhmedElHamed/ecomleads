<?php

namespace App\Services\CRM;

use App\Models\Lead;
use App\Models\Team;
use App\Models\CRMConnection;
use App\Models\CRMLeadMapping;
use App\Models\CRMSyncLog;
use App\Services\CRM\Contracts\CRMProviderInterface;
use App\Services\CRM\Providers\SalesforceProvider;
use App\Services\CRM\Providers\HubSpotProvider;
use App\Services\CRM\Providers\ZohoProvider;
use Illuminate\Support\Facades\Log;

class CRMService
{
    protected array $providers = [];

    public function __construct()
    {
        $this->providers = [
            'salesforce' => new SalesforceProvider(),
            // Add other providers as they're implemented
            // 'hubspot' => new HubSpotProvider(),
            // 'zoho' => new ZohoProvider(),
        ];
    }

    public function syncLead(Lead $lead): void
    {
        $team = $lead->campaign->team;
        
        // Get all active CRM connections for the team
        $connections = CRMConnection::where('team_id', $team->id)
            ->where('is_active', true)
            ->get();

        foreach ($connections as $connection) {
            try {
                $provider = $this->getProvider($connection);
                $provider->initialize($connection->credentials);
                $provider->setFieldMapping($connection->field_mapping);

                // Check if lead is already mapped
                $mapping = CRMLeadMapping::firstOrNew([
                    'lead_id' => $lead->id,
                    'crm_connection_id' => $connection->id,
                ]);

                if ($mapping->exists) {
                    // Update existing lead in CRM
                    $success = $provider->updateLeadStatus($lead, $lead->status);
                    $action = 'update_lead';
                } else {
                    // Create new lead in CRM
                    $crmLeadId = $provider->syncLead($lead);
                    $mapping->fill([
                        'crm_lead_id' => $crmLeadId,
                        'status' => 'synced',
                        'last_synced_at' => now(),
                    ])->save();
                    $success = true;
                    $action = 'create_lead';
                }

                // Log the sync
                $this->logSync($connection, $action, $success ? 'success' : 'failed', null, [
                    'lead_id' => $lead->id,
                    'crm_lead_id' => $mapping->crm_lead_id ?? null,
                ]);

                // Update mapping history
                $mapping->addToSyncHistory($action, $success ? 'success' : 'failed');

            } catch (\Exception $e) {
                Log::error("Failed to sync lead with {$connection->provider}", [
                    'lead_id' => $lead->id,
                    'connection_id' => $connection->id,
                    'error' => $e->getMessage(),
                ]);

                $this->logSync($connection, 'sync_lead', 'failed', $e->getMessage(), [
                    'lead_id' => $lead->id,
                ]);
            }
        }
    }

    public function validateConnection(CRMConnection $connection): bool
    {
        try {
            $provider = $this->getProvider($connection);
            $provider->initialize($connection->credentials);
            return $provider->validateCredentials();
        } catch (\Exception $e) {
            Log::error("Failed to validate CRM connection", [
                'connection_id' => $connection->id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function getAvailableFields(CRMConnection $connection): array
    {
        try {
            $provider = $this->getProvider($connection);
            $provider->initialize($connection->credentials);
            return $provider->getLeadFields();
        } catch (\Exception $e) {
            Log::error("Failed to get CRM fields", [
                'connection_id' => $connection->id,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    public function getLeadStatuses(CRMConnection $connection): array
    {
        try {
            $provider = $this->getProvider($connection);
            $provider->initialize($connection->credentials);
            return $provider->getLeadStatuses();
        } catch (\Exception $e) {
            Log::error("Failed to get CRM lead statuses", [
                'connection_id' => $connection->id,
                'error' => $e->getMessage(),
            ]);
            return [];
        }
    }

    protected function getProvider(CRMConnection $connection): CRMProviderInterface
    {
        if (!isset($this->providers[$connection->provider])) {
            throw new \Exception("Unsupported CRM provider: {$connection->provider}");
        }

        return $this->providers[$connection->provider];
    }

    protected function logSync(
        CRMConnection $connection,
        string $action,
        string $status,
        ?string $message = null,
        array $context = []
    ): void {
        CRMSyncLog::create([
            'crm_connection_id' => $connection->id,
            'action' => $action,
            'status' => $status,
            'message' => $message,
            'context' => $context,
        ]);

        if ($status === 'success') {
            $connection->update(['last_sync_at' => now()]);
        }
    }
}
