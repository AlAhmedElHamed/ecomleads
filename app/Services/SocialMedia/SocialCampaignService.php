<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;
use App\Models\AdAccount;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;
use App\Services\SocialMedia\FacebookService;
use App\Services\SocialMedia\InstagramService;
use App\Services\SocialMedia\TikTokService;
use App\Services\SocialMedia\SnapchatService;
use App\Services\SocialMedia\LinkedInService;
use App\Events\LeadReceived;
use App\Events\NewLeadReceived;
use App\Notifications\NewLeadNotification;
use App\Services\LeadQualificationService;
use Exception;

class SocialCampaignService
{
    protected array $platforms = [];
    protected LeadQualificationService $qualificationService;

    public function __construct(
        FacebookService $facebookService,
        InstagramService $instagramService,
        TikTokService $tiktokService,
        SnapchatService $snapchatService,
        LinkedInService $linkedInService,
        LeadQualificationService $qualificationService
    ) {
        $this->platforms = [
            'facebook' => $facebookService,
            'instagram' => $instagramService,
            'tiktok' => $tiktokService,
            'snapchat' => $snapchatService,
            'linkedin' => $linkedInService,
        ];
        $this->qualificationService = $qualificationService;
    }

    public function createCampaign(Campaign $campaign): string
    {
        try {
            $platform = $this->getPlatformService($campaign->socialAccount->platform);
            
            // Create campaign
            $campaignId = $platform->createCampaign($campaign);
            $campaign->update(['platform_campaign_id' => $campaignId]);

            // Create ad set with targeting
            $adSetId = $platform->createAdSet($campaign, $this->prepareTargeting($campaign));
            $campaign->update(['platform_adset_id' => $adSetId]);

            // Create ad with creative
            $adId = $platform->createAd($campaign, $adSetId, $this->prepareCreative($campaign));
            $campaign->update(['platform_ad_id' => $adId]);

            // Create lead form if needed
            if ($campaign->lead_form_data) {
                $formId = $platform->createLeadForm($campaign, $campaign->lead_form_data);
                $campaign->update(['platform_form_id' => $formId]);
            }

            return $campaignId;

        } catch (Exception $e) {
            Log::error('Campaign Creation Error: ' . $e->getMessage(), [
                'campaign_id' => $campaign->id,
                'platform' => $campaign->socialAccount->platform
            ]);
            throw $e;
        }
    }

    public function syncLeads(Campaign $campaign): void
    {
        try {
            $platform = $this->getPlatformService($campaign->socialAccount->platform);
            $after = $campaign->last_lead_sync_cursor;

            $response = $platform->getLeads($campaign, $campaign->platform_form_id, $after);
            
            foreach ($response['data'] as $leadData) {
                $this->processLead($campaign, $leadData);
            }

            $campaign->update([
                'last_lead_sync_cursor' => $response['paging'] ?? null,
                'last_lead_sync_at' => now()
            ]);

        } catch (Exception $e) {
            Log::error('Lead Sync Error: ' . $e->getMessage(), [
                'campaign_id' => $campaign->id,
                'platform' => $campaign->socialAccount->platform
            ]);
            throw $e;
        }
    }

    public function syncCampaignInsights(Campaign $campaign): void
    {
        try {
            $platform = $this->getPlatformService($campaign->socialAccount->platform);
            $insights = $platform->getCampaignInsights($campaign);

            $campaign->insights()->create([
                'impressions' => $insights['impressions'] ?? 0,
                'clicks' => $insights['clicks'] ?? 0,
                'spend' => $insights['spend'] ?? 0,
                'leads' => $insights['leads'] ?? 0,
                'date' => now()->toDateString()
            ]);

        } catch (Exception $e) {
            Log::error('Campaign Insights Sync Error: ' . $e->getMessage(), [
                'campaign_id' => $campaign->id,
                'platform' => $campaign->socialAccount->platform
            ]);
            throw $e;
        }
    }

    public function validateAccount(SocialAccount $account): bool
    {
        try {
            $platform = $this->getPlatformService($account->platform);
            return $platform->validateAccessToken($account->access_token);
        } catch (Exception $e) {
            Log::error('Account Validation Error: ' . $e->getMessage(), [
                'account_id' => $account->id,
                'platform' => $account->platform
            ]);
            return false;
        }
    }

    public function syncAdAccounts(SocialAccount $account): void
    {
        try {
            $platform = $this->getPlatformService($account->platform);
            $pages = $platform->getAccountPages($account);

            foreach ($pages as $page) {
                AdAccount::updateOrCreate(
                    [
                        'social_account_id' => $account->id,
                        'platform_account_id' => $page['id']
                    ],
                    [
                        'name' => $page['name'],
                        'status' => true,
                        'metadata' => [
                            'category' => $page['category'],
                            'access_token' => $page['access_token']
                        ]
                    ]
                );
            }

        } catch (Exception $e) {
            Log::error('Ad Accounts Sync Error: ' . $e->getMessage(), [
                'account_id' => $account->id,
                'platform' => $account->platform
            ]);
            throw $e;
        }
    }

    protected function getPlatformService(string $platform): SocialPlatformInterface
    {
        if (!isset($this->platforms[$platform])) {
            throw new Exception("Platform {$platform} is not supported.");
        }

        return $this->platforms[$platform];
    }

    protected function prepareTargeting(Campaign $campaign): array
    {
        // Convert campaign targeting settings to platform-specific format
        $targeting = $campaign->targeting_data;

        return [
            'age_min' => $targeting['age_range']['min'] ?? 18,
            'age_max' => $targeting['age_range']['max'] ?? 65,
            'genders' => $targeting['genders'] ?? [1, 2], // 1: male, 2: female
            'geo_locations' => [
                'countries' => $targeting['countries'] ?? [],
                'cities' => $targeting['cities'] ?? [],
                'regions' => $targeting['regions'] ?? [],
            ],
            'interests' => $targeting['interests'] ?? [],
            'behaviors' => $targeting['behaviors'] ?? [],
            'exclusions' => $targeting['exclusions'] ?? [],
        ];
    }

    protected function prepareCreative(Campaign $campaign): array
    {
        // Convert campaign creative settings to platform-specific format
        $creative = $campaign->creative_data;

        return [
            'name' => $campaign->name . ' Creative',
            'object_story_spec' => [
                'page_id' => $campaign->socialAccount->page_id,
                'link_data' => [
                    'message' => $creative['message'] ?? '',
                    'link' => $creative['link'] ?? '',
                    'image_hash' => $creative['image_hash'] ?? null,
                    'call_to_action' => [
                        'type' => $creative['cta_type'] ?? 'LEARN_MORE',
                    ],
                ],
            ],
        ];
    }

    protected function processLead(Campaign $campaign, array $leadData): void
    {
        try {
            $lead = Lead::create([
                'user_id' => $campaign->user_id,
                'campaign_id' => $campaign->id,
                'lead_form_id' => $campaign->leadForm->id,
                'platform_lead_id' => $leadData['id'],
                'form_data' => $leadData['data'],
                'status' => 'new',
                'metadata' => [
                    'platform' => $campaign->platform,
                    'received_at' => now(),
                ],
            ]);

            // Broadcast the new lead event
            event(new NewLeadReceived($lead));

            // Send notifications
            $campaign->user->notify(new NewLeadNotification($lead));
            
            // Notify team members if campaign belongs to a team
            if ($campaign->team_id) {
                $campaign->team->members
                    ->where('id', '!=', $campaign->user_id)
                    ->each(function ($member) use ($lead) {
                        $member->notify(new NewLeadNotification($lead));
                    });
            }

            // Qualify and potentially assign the lead
            $this->qualificationService->qualifyLead($lead);

            Log::info('Lead processed successfully', [
                'lead_id' => $lead->id,
                'campaign_id' => $campaign->id,
                'platform' => $campaign->platform,
            ]);
        } catch (Exception $e) {
            Log::error('Failed to process lead', [
                'campaign_id' => $campaign->id,
                'platform' => $campaign->platform,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
