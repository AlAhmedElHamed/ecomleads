<?php

namespace App\Services\SocialMedia;

use Facebook\Facebook;
use App\Models\Campaign;
use App\Models\SocialAccount;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;
use Facebook\Exceptions\FacebookSDKException;
use Facebook\Exceptions\FacebookResponseException;

class FacebookService implements SocialPlatformInterface
{
    protected Facebook $facebook;
    protected ?string $accessToken;
    protected array $config;

    public function __construct()
    {
        $this->config = [
            'app_id' => config('services.facebook.client_id'),
            'app_secret' => config('services.facebook.client_secret'),
            'default_graph_version' => 'v19.0',
        ];

        $this->facebook = new Facebook($this->config);
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
        $this->facebook->setDefaultAccessToken($token);
    }

    public function getAccountPages(SocialAccount $account): array
    {
        try {
            $response = $this->facebook->get('/me/accounts', $account->access_token);
            $pages = $response->getGraphEdge()->asArray();

            return array_map(function ($page) {
                return [
                    'id' => $page['id'],
                    'name' => $page['name'],
                    'access_token' => $page['access_token'],
                    'category' => $page['category']
                ];
            }, $pages);
        } catch (FacebookResponseException $e) {
            Log::error('Facebook API Error: ' . $e->getMessage());
            throw new \Exception('Error fetching Facebook pages: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function createCampaign(Campaign $campaign): string
    {
        try {
            $adAccount = $campaign->socialAccount->ad_account_id;
            
            $campaignData = [
                'name' => $campaign->name,
                'objective' => 'LEAD_GENERATION',
                'status' => $campaign->status === 'active' ? 'ACTIVE' : 'PAUSED',
                'special_ad_categories' => [],
                'bid_strategy' => 'LOWEST_COST_WITHOUT_CAP',
                'daily_budget' => $campaign->daily_budget * 100 // Convert to cents
            ];

            $response = $this->facebook->post(
                "/{$adAccount}/campaigns",
                $campaignData,
                $campaign->socialAccount->access_token
            );

            $result = $response->getGraphNode();
            return $result['id'];

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Campaign Creation Error: ' . $e->getMessage());
            throw new \Exception('Error creating Facebook campaign: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function createAdSet(Campaign $campaign, array $targeting): string
    {
        try {
            $adAccount = $campaign->socialAccount->ad_account_id;
            
            $adSetData = [
                'name' => $campaign->name . ' Ad Set',
                'campaign_id' => $campaign->platform_campaign_id,
                'daily_budget' => $campaign->daily_budget * 100,
                'billing_event' => 'IMPRESSIONS',
                'optimization_goal' => 'LEAD_GENERATION',
                'bid_strategy' => 'LOWEST_COST_WITHOUT_CAP',
                'targeting' => $targeting,
                'status' => $campaign->status === 'active' ? 'ACTIVE' : 'PAUSED',
                'start_time' => $campaign->start_date->format('Y-m-d\TH:i:sO'),
                'end_time' => $campaign->end_date?->format('Y-m-d\TH:i:sO'),
            ];

            $response = $this->facebook->post(
                "/{$adAccount}/adsets",
                $adSetData,
                $campaign->socialAccount->access_token
            );

            $result = $response->getGraphNode();
            return $result['id'];

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Ad Set Creation Error: ' . $e->getMessage());
            throw new \Exception('Error creating Facebook ad set: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function createAd(Campaign $campaign, string $adSetId, array $creative): string
    {
        try {
            $adAccount = $campaign->socialAccount->ad_account_id;
            
            $adData = [
                'name' => $campaign->name . ' Ad',
                'adset_id' => $adSetId,
                'creative' => $creative,
                'status' => $campaign->status === 'active' ? 'ACTIVE' : 'PAUSED',
            ];

            $response = $this->facebook->post(
                "/{$adAccount}/ads",
                $adData,
                $campaign->socialAccount->access_token
            );

            $result = $response->getGraphNode();
            return $result['id'];

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Ad Creation Error: ' . $e->getMessage());
            throw new \Exception('Error creating Facebook ad: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function getLeadForms(SocialAccount $account, string $pageId): array
    {
        try {
            $response = $this->facebook->get(
                "/{$pageId}/leadgen_forms",
                $account->access_token
            );

            return $response->getGraphEdge()->asArray();

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Lead Forms Error: ' . $e->getMessage());
            throw new \Exception('Error fetching Facebook lead forms: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function createLeadForm(Campaign $campaign, array $formData): string
    {
        try {
            $pageId = $campaign->socialAccount->page_id;
            
            $response = $this->facebook->post(
                "/{$pageId}/leadgen_forms",
                $formData,
                $campaign->socialAccount->access_token
            );

            $result = $response->getGraphNode();
            return $result['id'];

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Lead Form Creation Error: ' . $e->getMessage());
            throw new \Exception('Error creating Facebook lead form: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function getLeads(Campaign $campaign, string $formId, ?string $after = null): array
    {
        try {
            $endpoint = "/{$formId}/leads";
            if ($after) {
                $endpoint .= "?after={$after}";
            }

            $response = $this->facebook->get(
                $endpoint,
                $campaign->socialAccount->access_token
            );

            $leads = $response->getGraphEdge();
            $data = [];
            $paging = null;

            foreach ($leads as $lead) {
                $leadData = $lead->asArray();
                $data[] = [
                    'platform_lead_id' => $leadData['id'],
                    'form_id' => $formId,
                    'created_time' => $leadData['created_time'],
                    'field_data' => $leadData['field_data'],
                ];
            }

            $metadata = $leads->getMetaData();
            if (isset($metadata['paging']['cursors']['after'])) {
                $paging = $metadata['paging']['cursors']['after'];
            }

            return [
                'data' => $data,
                'paging' => $paging
            ];

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Leads Error: ' . $e->getMessage());
            throw new \Exception('Error fetching Facebook leads: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function getCampaignInsights(Campaign $campaign): array
    {
        try {
            $response = $this->facebook->get(
                "/{$campaign->platform_campaign_id}/insights?fields=impressions,clicks,spend,leads",
                $campaign->socialAccount->access_token
            );

            return $response->getGraphEdge()->asArray()[0] ?? [];

        } catch (FacebookResponseException $e) {
            Log::error('Facebook Insights Error: ' . $e->getMessage());
            throw new \Exception('Error fetching Facebook insights: ' . $e->getMessage());
        } catch (FacebookSDKException $e) {
            Log::error('Facebook SDK Error: ' . $e->getMessage());
            throw new \Exception('Facebook SDK Error: ' . $e->getMessage());
        }
    }

    public function validateAccessToken(string $token): bool
    {
        try {
            $this->facebook->get('/me', $token);
            return true;
        } catch (FacebookResponseException $e) {
            return false;
        } catch (FacebookSDKException $e) {
            return false;
        }
    }
}
