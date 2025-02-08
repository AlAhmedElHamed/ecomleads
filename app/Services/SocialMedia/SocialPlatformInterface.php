<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;

interface SocialPlatformInterface
{
    /**
     * Set the access token for API requests
     */
    public function setAccessToken(string $token): void;

    /**
     * Get all pages/accounts associated with the social account
     */
    public function getAccountPages(SocialAccount $account): array;

    /**
     * Create a new campaign on the platform
     */
    public function createCampaign(Campaign $campaign): string;

    /**
     * Create a new ad set within a campaign
     */
    public function createAdSet(Campaign $campaign, array $targeting): string;

    /**
     * Create a new ad within an ad set
     */
    public function createAd(Campaign $campaign, string $adSetId, array $creative): string;

    /**
     * Get all lead forms for a page/account
     */
    public function getLeadForms(SocialAccount $account, string $pageId): array;

    /**
     * Create a new lead form
     */
    public function createLeadForm(Campaign $campaign, array $formData): string;

    /**
     * Get leads from a specific form
     */
    public function getLeads(Campaign $campaign, string $formId, ?string $after = null): array;

    /**
     * Get campaign performance insights
     */
    public function getCampaignInsights(Campaign $campaign): array;

    /**
     * Validate an access token
     */
    public function validateAccessToken(string $token): bool;
}
