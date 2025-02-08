<?php

namespace App\Services\CRM\Contracts;

use App\Models\Lead;
use App\Models\Team;

interface CRMProviderInterface
{
    /**
     * Initialize the CRM provider with credentials
     */
    public function initialize(array $credentials): void;

    /**
     * Validate the CRM credentials
     */
    public function validateCredentials(): bool;

    /**
     * Create or update a lead in the CRM
     */
    public function syncLead(Lead $lead): string;

    /**
     * Update lead status in the CRM
     */
    public function updateLeadStatus(Lead $lead, string $status): bool;

    /**
     * Get lead details from CRM
     */
    public function getLead(string $crmLeadId): ?array;

    /**
     * Get available lead fields from CRM
     */
    public function getLeadFields(): array;

    /**
     * Get field mapping configuration
     */
    public function getFieldMapping(): array;

    /**
     * Set field mapping configuration
     */
    public function setFieldMapping(array $mapping): void;

    /**
     * Get available lead statuses from CRM
     */
    public function getLeadStatuses(): array;
}
