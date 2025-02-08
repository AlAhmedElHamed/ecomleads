<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;
use Snapchat\Marketing\API\Client as SnapchatClient;

class SnapchatService implements SocialPlatformInterface
{
    protected SnapchatClient $snapchat;
    protected ?string $accessToken;
    protected string $organizationId;

    public function __construct()
    {
        $this->organizationId = config('services.snapchat.organization_id');
        $this->snapchat = new SnapchatClient([
            'client_id' => config('services.snapchat.client_id'),
            'client_secret' => config('services.snapchat.client_secret'),
            'organization_id' => $this->organizationId,
        ]);
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
        $this->snapchat->setAccessToken($token);
    }

    public function validateAccessToken(string $token): bool
    {
        try {
            $this->setAccessToken($token);
            $response = $this->snapchat->organization($this->organizationId)->get();
            return isset($response['organization']['id']);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getAccountPages(SocialAccount $account): array
    {
        try {
            $response = $this->snapchat->organization($this->organizationId)->adAccounts()->get();
            
            return array_map(function ($adAccount) {
                return [
                    'id' => $adAccount['id'],
                    'name' => $adAccount['name'],
                    'status' => $adAccount['status'],
                    'type' => 'snapchat_ad_account',
                ];
            }, $response['ad_accounts'] ?? []);
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch Snapchat ad accounts: ' . $e->getMessage());
        }
    }

    public function createCampaign(Campaign $campaign): string
    {
        try {
            $response = $this->snapchat->adAccount($campaign->adAccount->platform_account_id)
                ->campaigns()
                ->create([
                    'name' => $campaign->name,
                    'status' => $campaign->status === 'active' ? 'ACTIVE' : 'PAUSED',
                    'objective' => 'LEAD_GENERATION',
                    'start_time' => strtotime($campaign->start_date),
                    'end_time' => $campaign->end_date ? strtotime($campaign->end_date) : null,
                    'daily_budget_micro' => $campaign->daily_budget * 1000000, // Convert to micro amount
                ]);

            if (!isset($response['campaign']['id'])) {
                throw new \Exception('Failed to create Snapchat campaign: Invalid response');
            }

            return $response['campaign']['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create Snapchat campaign: ' . $e->getMessage());
        }
    }

    public function createAdSet(Campaign $campaign, array $targeting): string
    {
        try {
            $response = $this->snapchat->adAccount($campaign->adAccount->platform_account_id)
                ->adSquads()
                ->create([
                    'name' => $campaign->name . ' Ad Squad',
                    'campaign_id' => $campaign->platform_campaign_id,
                    'placement' => ['SNAP_ADS'],
                    'optimization_goal' => 'LEAD_GENERATION',
                    'billing_event' => 'IMPRESSION',
                    'bid_micro' => 2000000, // $2.00 default bid
                    'daily_budget_micro' => $campaign->daily_budget * 1000000,
                    'start_time' => strtotime($campaign->start_date),
                    'end_time' => $campaign->end_date ? strtotime($campaign->end_date) : null,
                    'targeting' => $this->prepareSnapchatTargeting($targeting),
                ]);

            if (!isset($response['ad_squad']['id'])) {
                throw new \Exception('Failed to create Snapchat ad squad: Invalid response');
            }

            return $response['ad_squad']['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create Snapchat ad squad: ' . $e->getMessage());
        }
    }

    public function createAd(Campaign $campaign, string $adSetId, array $creative): string
    {
        try {
            // Upload creative media
            $mediaId = $this->uploadMedia($creative['image']);

            $response = $this->snapchat->adAccount($campaign->adAccount->platform_account_id)
                ->ads()
                ->create([
                    'name' => $campaign->name . ' Ad',
                    'ad_squad_id' => $adSetId,
                    'creative' => [
                        'media_info' => [
                            'media_id' => $mediaId,
                            'media_type' => 'IMAGE',
                        ],
                        'top_snap_media_id' => $mediaId,
                        'brand_name' => $campaign->name,
                        'headline' => $creative['headline'],
                        'call_to_action' => $this->mapCtaType($creative['cta_type']),
                        'snap_creative_type' => 'SINGLE_IMAGE',
                    ],
                ]);

            if (!isset($response['ad']['id'])) {
                throw new \Exception('Failed to create Snapchat ad: Invalid response');
            }

            return $response['ad']['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create Snapchat ad: ' . $e->getMessage());
        }
    }

    public function createLeadForm(Campaign $campaign, array $formData): string
    {
        try {
            $response = $this->snapchat->adAccount($campaign->adAccount->platform_account_id)
                ->leadForms()
                ->create([
                    'name' => $formData['name'],
                    'display_name' => $formData['name'],
                    'privacy_policy_url' => $formData['privacy_policy_url'],
                    'headline' => $formData['context_card']['enabled'] ? $formData['context_card']['title'] : $formData['name'],
                    'description' => $formData['context_card']['enabled'] ? $formData['context_card']['content'] : '',
                    'questions' => $this->prepareSnapchatFormQuestions($formData['questions']),
                    'call_to_action' => 'SIGN_UP',
                    'thank_you_message' => 'Thank you for your interest!',
                ]);

            if (!isset($response['lead_form']['id'])) {
                throw new \Exception('Failed to create Snapchat lead form: Invalid response');
            }

            return $response['lead_form']['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create Snapchat lead form: ' . $e->getMessage());
        }
    }

    public function getLeadForms(SocialAccount $account, string $pageId): array
    {
        try {
            $response = $this->snapchat->adAccount($pageId)
                ->leadForms()
                ->get();

            return array_map(function ($form) {
                return [
                    'id' => $form['id'],
                    'name' => $form['name'],
                    'status' => $form['status'],
                ];
            }, $response['lead_forms'] ?? []);
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch Snapchat lead forms: ' . $e->getMessage());
        }
    }

    public function getLeads(Campaign $campaign, string $formId, ?string $after = null): array
    {
        try {
            $params = ['form_id' => $formId];
            if ($after) {
                $params['cursor'] = $after;
            }

            $response = $this->snapchat->adAccount($campaign->adAccount->platform_account_id)
                ->leadForms()
                ->getLeads($params);

            return [
                'data' => array_map(function ($lead) {
                    return [
                        'id' => $lead['id'],
                        'form_id' => $lead['form_id'],
                        'created_time' => $lead['created_time'],
                        'data' => $lead['field_data'],
                    ];
                }, $response['leads'] ?? []),
                'next_cursor' => $response['page_info']['cursor'] ?? null,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch Snapchat leads: ' . $e->getMessage());
        }
    }

    public function getCampaignInsights(Campaign $campaign): array
    {
        try {
            $response = $this->snapchat->stats()->get([
                'campaign_ids' => [$campaign->platform_campaign_id],
                'fields' => [
                    'impressions',
                    'swipes',
                    'spend',
                    'conversion_purchases',
                    'conversion_purchase_value',
                    'conversion_rate',
                ],
                'start_time' => strtotime('-30 days'),
                'end_time' => time(),
                'granularity' => 'TOTAL',
            ]);

            return $response['timeseries_stats'][0] ?? [];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch Snapchat campaign insights: ' . $e->getMessage());
        }
    }

    protected function uploadMedia(string $imagePath): string
    {
        try {
            $response = $this->snapchat->media()->upload([
                'file' => fopen($imagePath, 'r'),
                'media_type' => 'IMAGE',
            ]);

            if (!isset($response['media']['id'])) {
                throw new \Exception('Failed to upload media to Snapchat: Invalid response');
            }

            return $response['media']['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to upload media to Snapchat: ' . $e->getMessage());
        }
    }

    protected function prepareSnapchatTargeting(array $targeting): array
    {
        return [
            'demographics' => [
                'age_groups' => $this->mapAgeRange($targeting['age_range']),
                'genders' => $this->mapGenders($targeting['genders']),
            ],
            'geo' => [
                'countries' => $targeting['countries'],
                'cities' => $targeting['cities'] ?? [],
                'regions' => $targeting['regions'] ?? [],
            ],
            'interests' => $targeting['interests'] ?? [],
            'custom_audiences' => [],
            'excluded_audiences' => $targeting['exclusions'] ?? [],
        ];
    }

    protected function prepareSnapchatFormQuestions(array $questions): array
    {
        return array_map(function ($question) {
            return [
                'type' => $this->mapQuestionType($question['type']),
                'question' => $question['label'],
                'required' => $question['required'],
                'options' => $question['options'] ?? [],
            ];
        }, $questions);
    }

    protected function mapAgeRange(array $range): array
    {
        $ageGroups = [];
        $start = floor($range['min'] / 5) * 5;
        $end = ceil($range['max'] / 5) * 5;

        for ($i = $start; $i < $end; $i += 5) {
            $ageGroups[] = $i . '-' . ($i + 4);
        }

        return $ageGroups;
    }

    protected function mapGenders(array $genders): array
    {
        $map = [
            1 => 'MALE',
            2 => 'FEMALE',
        ];

        return array_map(fn($g) => $map[$g], $genders);
    }

    protected function mapQuestionType(string $type): string
    {
        return match($type) {
            'full_name' => 'NAME',
            'email' => 'EMAIL',
            'phone' => 'PHONE_NUMBER',
            'short_text' => 'FREE_RESPONSE',
            'multiple_choice' => 'MULTIPLE_CHOICE',
            'dropdown' => 'DROPDOWN',
            default => 'FREE_RESPONSE',
        };
    }

    protected function mapCtaType(string $type): string
    {
        return match($type) {
            'LEARN_MORE' => 'LEARN_MORE',
            'SIGN_UP' => 'SIGN_UP',
            'DOWNLOAD' => 'DOWNLOAD',
            'GET_QUOTE' => 'GET_QUOTE',
            'SUBSCRIBE' => 'SUBSCRIBE',
            'GET_OFFER' => 'GET_OFFER',
            default => 'LEARN_MORE',
        };
    }
}
