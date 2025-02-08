<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;
use Facebook\Facebook;

class InstagramService extends FacebookService
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAccountPages(SocialAccount $account): array
    {
        try {
            $response = $this->facebook->get('/me/accounts?fields=id,name,instagram_business_account{id,name,profile_picture_url}', $account->access_token);
            $pages = $response->getGraphEdge();
            
            $instagramAccounts = [];
            foreach ($pages as $page) {
                $pageData = $page->asArray();
                if (isset($pageData['instagram_business_account'])) {
                    $instagramAccounts[] = [
                        'id' => $pageData['instagram_business_account']['id'],
                        'name' => $pageData['instagram_business_account']['name'],
                        'profile_picture' => $pageData['instagram_business_account']['profile_picture_url'],
                        'page_id' => $pageData['id'],
                    ];
                }
            }
            
            return $instagramAccounts;
        } catch (\Facebook\Exceptions\FacebookSDKException $e) {
            throw new \Exception('Failed to fetch Instagram business accounts: ' . $e->getMessage());
        }
    }

    public function createAd(Campaign $campaign, string $adSetId, array $creative): string
    {
        // Customize creative for Instagram
        $creative['instagram_actor_id'] = $campaign->socialAccount->platform_account_id;
        $creative['instagram_permalink_url'] = $creative['link'] ?? null;
        
        return parent::createAd($campaign, $adSetId, $creative);
    }

    public function createLeadForm(Campaign $campaign, array $formData): string
    {
        // Add Instagram-specific form customization
        $formData['instant_experience_template'] = 'INSTAGRAM_LEAD_GEN';
        $formData['allow_organic_lead_retrieval'] = true;
        
        return parent::createLeadForm($campaign, $formData);
    }

    protected function getAdCreativeSpecs(array $creative): array
    {
        $specs = parent::getAdCreativeSpecs($creative);
        
        // Add Instagram-specific specs
        $specs['instagram_permalink_url'] = $creative['instagram_permalink_url'] ?? null;
        $specs['instagram_actor_id'] = $creative['instagram_actor_id'];
        $specs['call_to_action_type'] = $creative['cta_type'];
        
        return $specs;
    }
}
