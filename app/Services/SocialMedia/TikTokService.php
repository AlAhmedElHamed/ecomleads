<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;
use TikTok\Business\TikTokBusinessSDK;

class TikTokService implements SocialPlatformInterface
{
    protected TikTokBusinessSDK $tiktok;
    protected ?string $accessToken;

    public function __construct()
    {
        $this->tiktok = new TikTokBusinessSDK([
            'app_id' => config('services.tiktok.app_id'),
            'app_secret' => config('services.tiktok.client_secret'),
            'advertiser_id' => config('services.tiktok.advertiser_id'),
        ]);
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
        $this->tiktok->setAccessToken($token);
    }

    public function validateAccessToken(string $token): bool
    {
        try {
            $this->setAccessToken($token);
            $response = $this->tiktok->advertiser()->get();
            return isset($response['data']['advertiser_id']);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getAccountPages(SocialAccount $account): array
    {
        try {
            $response = $this->tiktok->advertiser()->get();
            return [
                [
                    'id' => $response['data']['advertiser_id'],
                    'name' => $response['data']['advertiser_name'],
                    'status' => $response['data']['status'],
                ]
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch TikTok advertiser accounts: ' . $e->getMessage());
        }
    }

    public function createCampaign(Campaign $campaign): string
    {
        try {
            $response = $this->tiktok->campaign()->create([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'campaign_name' => $campaign->name,
                'objective_type' => 'LEAD_GENERATION',
                'budget_mode' => 'BUDGET_MODE_DAY',
                'budget_amount' => $campaign->daily_budget * 100, // Convert to cents
                'status' => $campaign->status === 'active' ? 'CAMPAIGN_STATUS_ENABLE' : 'CAMPAIGN_STATUS_DISABLE',
            ]);

            if (!isset($response['data']['campaign_id'])) {
                throw new \Exception('Failed to create TikTok campaign: Invalid response');
            }

            return $response['data']['campaign_id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create TikTok campaign: ' . $e->getMessage());
        }
    }

    public function createAdSet(Campaign $campaign, array $targeting): string
    {
        try {
            $response = $this->tiktok->adgroup()->create([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'campaign_id' => $campaign->platform_campaign_id,
                'adgroup_name' => $campaign->name . ' Ad Group',
                'placement_type' => 'PLACEMENT_TYPE_AUTOMATIC',
                'budget_mode' => 'BUDGET_MODE_DAY',
                'budget_amount' => $campaign->daily_budget * 100,
                'schedule_type' => 'SCHEDULE_TYPE_START_END',
                'schedule_start_time' => $campaign->start_date,
                'schedule_end_time' => $campaign->end_date,
                'optimization_goal' => 'CONVERT',
                'billing_event' => 'OCPM',
                'audience' => $this->prepareTikTokTargeting($targeting),
            ]);

            if (!isset($response['data']['adgroup_id'])) {
                throw new \Exception('Failed to create TikTok ad group: Invalid response');
            }

            return $response['data']['adgroup_id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create TikTok ad group: ' . $e->getMessage());
        }
    }

    public function createAd(Campaign $campaign, string $adSetId, array $creative): string
    {
        try {
            // Upload creative assets
            $imageId = $this->uploadImage($creative['image']);

            $response = $this->tiktok->ad()->create([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'adgroup_id' => $adSetId,
                'ad_name' => $campaign->name . ' Ad',
                'creatives' => [
                    [
                        'ad_format' => 'SINGLE_IMAGE',
                        'ad_text' => $creative['message'],
                        'image_ids' => [$imageId],
                        'display_name' => $campaign->name,
                        'call_to_action' => $this->mapCtaType($creative['cta_type']),
                        'landing_page_url' => $creative['link'],
                    ]
                ],
                'status' => 'AD_STATUS_ENABLE',
            ]);

            if (!isset($response['data']['ad_id'])) {
                throw new \Exception('Failed to create TikTok ad: Invalid response');
            }

            return $response['data']['ad_id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create TikTok ad: ' . $e->getMessage());
        }
    }

    public function createLeadForm(Campaign $campaign, array $formData): string
    {
        try {
            $response = $this->tiktok->leadForm()->create([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'form_name' => $formData['name'],
                'form_type' => 'FORM_TYPE_INSTANT',
                'questions' => $this->prepareTikTokFormQuestions($formData['questions']),
                'privacy_policy_url' => $formData['privacy_policy_url'],
                'context_card' => $formData['context_card']['enabled'] ? [
                    'title' => $formData['context_card']['title'],
                    'content' => $formData['context_card']['content'],
                ] : null,
            ]);

            if (!isset($response['data']['form_id'])) {
                throw new \Exception('Failed to create TikTok lead form: Invalid response');
            }

            return $response['data']['form_id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create TikTok lead form: ' . $e->getMessage());
        }
    }

    public function getLeadForms(SocialAccount $account, string $pageId): array
    {
        try {
            $response = $this->tiktok->leadForm()->get([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
            ]);

            return array_map(function ($form) {
                return [
                    'id' => $form['form_id'],
                    'name' => $form['form_name'],
                    'status' => $form['status'],
                ];
            }, $response['data']['forms'] ?? []);
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch TikTok lead forms: ' . $e->getMessage());
        }
    }

    public function getLeads(Campaign $campaign, string $formId, ?string $after = null): array
    {
        try {
            $params = [
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'form_id' => $formId,
            ];

            if ($after) {
                $params['cursor'] = $after;
            }

            $response = $this->tiktok->leadForm()->getLeads($params);

            return [
                'data' => array_map(function ($lead) {
                    return [
                        'id' => $lead['lead_id'],
                        'form_id' => $lead['form_id'],
                        'created_time' => $lead['create_time'],
                        'data' => $lead['lead_data'],
                    ];
                }, $response['data']['leads'] ?? []),
                'next_cursor' => $response['data']['page_info']['cursor'] ?? null,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch TikTok leads: ' . $e->getMessage());
        }
    }

    public function getCampaignInsights(Campaign $campaign): array
    {
        try {
            $response = $this->tiktok->reporting()->get([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'report_type' => 'BASIC',
                'dimensions' => ['campaign_id'],
                'metrics' => [
                    'spend',
                    'impressions',
                    'clicks',
                    'conversions',
                    'cost_per_conversion',
                    'conversion_rate',
                ],
                'filters' => [
                    [
                        'field_name' => 'campaign_id',
                        'filter_type' => 'IN',
                        'filter_value' => [$campaign->platform_campaign_id],
                    ],
                ],
            ]);

            return $response['data']['list'][0] ?? [];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch TikTok campaign insights: ' . $e->getMessage());
        }
    }

    protected function uploadImage(string $imagePath): string
    {
        try {
            $response = $this->tiktok->file()->imageUpload([
                'advertiser_id' => config('services.tiktok.advertiser_id'),
                'file_name' => basename($imagePath),
                'image_file' => fopen($imagePath, 'r'),
                'image_signature' => md5_file($imagePath),
            ]);

            if (!isset($response['data']['image_id'])) {
                throw new \Exception('Failed to upload image to TikTok: Invalid response');
            }

            return $response['data']['image_id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to upload image to TikTok: ' . $e->getMessage());
        }
    }

    protected function prepareTikTokTargeting(array $targeting): array
    {
        return [
            'age_groups' => $this->mapAgeRange($targeting['age_range']),
            'genders' => $this->mapGenders($targeting['genders']),
            'location' => [
                'location_type' => 'COUNTRIES',
                'location_ids' => $targeting['countries'],
            ],
            'languages' => ['en'],
            'interest_categories' => $targeting['interests'] ?? [],
            'behavior_categories' => $targeting['behaviors'] ?? [],
        ];
    }

    protected function prepareTikTokFormQuestions(array $questions): array
    {
        return array_map(function ($question) {
            return [
                'question_type' => $this->mapQuestionType($question['type']),
                'question_title' => $question['label'],
                'is_required' => $question['required'],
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
            $ageGroups[] = "AGE_" . $i . "-" . ($i + 4);
        }

        return $ageGroups;
    }

    protected function mapGenders(array $genders): array
    {
        $map = [
            1 => 'GENDER_MALE',
            2 => 'GENDER_FEMALE',
        ];

        return array_map(fn($g) => $map[$g], $genders);
    }

    protected function mapQuestionType(string $type): string
    {
        return match($type) {
            'full_name' => 'QUESTION_TYPE_NAME',
            'email' => 'QUESTION_TYPE_EMAIL',
            'phone' => 'QUESTION_TYPE_PHONE',
            'short_text' => 'QUESTION_TYPE_TEXT',
            'multiple_choice' => 'QUESTION_TYPE_MULTIPLE_CHOICE',
            'dropdown' => 'QUESTION_TYPE_DROPDOWN',
            default => 'QUESTION_TYPE_TEXT',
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
