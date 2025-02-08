<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;
use Abraham\TwitterOAuth\TwitterOAuth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class TwitterService implements SocialPlatformInterface
{
    private TwitterOAuth $client;
    private ?string $accessToken = null;

    public function __construct()
    {
        $this->client = new TwitterOAuth(
            config('services.twitter.client_id'),
            config('services.twitter.client_secret')
        );
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
        $this->client->setOAuth2Token($token);
    }

    public function validateAccessToken(string $token): bool
    {
        try {
            $this->setAccessToken($token);
            $result = $this->client->get('2/users/me');
            return $this->client->getLastHttpCode() === 200;
        } catch (Exception $e) {
            Log::error('Twitter Token Validation Error', [
                'error' => $e->getMessage(),
                'token' => substr($token, 0, 10) . '...'
            ]);
            return false;
        }
    }

    public function getAccountPages(SocialAccount $account): array
    {
        try {
            $this->setAccessToken($account->access_token);
            
            $response = $this->client->get('2/users/me', [
                'user.fields' => 'description,profile_image_url,public_metrics'
            ]);

            if ($this->client->getLastHttpCode() !== 200) {
                throw new Exception('Failed to get Twitter account info');
            }

            return [[
                'id' => $response->data->id,
                'name' => $response->data->name,
                'username' => $response->data->username,
                'followers' => $response->data->public_metrics->followers_count,
                'profile_image' => $response->data->profile_image_url
            ]];
        } catch (Exception $e) {
            Log::error('Twitter Get Pages Error', [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createCampaign(Campaign $campaign): string
    {
        try {
            $this->setAccessToken($campaign->socialAccount->access_token);

            $response = $this->client->post('2/tweets', [
                'text' => $campaign->content,
                'reply_settings' => 'everyone'
            ], true);

            if ($this->client->getLastHttpCode() !== 201) {
                throw new Exception('Failed to create Twitter campaign');
            }

            return $response->data->id;
        } catch (Exception $e) {
            Log::error('Twitter Create Campaign Error', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createAdSet(Campaign $campaign, array $targeting): string
    {
        try {
            $this->setAccessToken($campaign->socialAccount->access_token);

            $response = $this->client->post('8/accounts/' . $campaign->socialAccount->platform_id . '/campaigns', [
                'name' => $campaign->name,
                'objective' => $this->mapObjective($campaign->objective),
                'daily_budget_amount_local_micro' => $campaign->daily_budget * 1000000,
                'start_time' => $campaign->start_date,
                'end_time' => $campaign->end_date,
                'targeting_criteria' => $this->prepareTwitterTargeting($targeting)
            ]);

            if ($this->client->getLastHttpCode() !== 201) {
                throw new Exception('Failed to create Twitter ad set');
            }

            return $response->data->id;
        } catch (Exception $e) {
            Log::error('Twitter Create Ad Set Error', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createAd(Campaign $campaign, string $adSetId, array $creative): string
    {
        try {
            $this->setAccessToken($campaign->socialAccount->access_token);

            // Upload media if present
            $mediaIds = [];
            if (!empty($creative['media'])) {
                foreach ($creative['media'] as $media) {
                    $mediaIds[] = $this->uploadMedia($media);
                }
            }

            $response = $this->client->post('8/accounts/' . $campaign->socialAccount->platform_id . '/cards/tweet', [
                'name' => $campaign->name,
                'tweet_text' => $creative['text'],
                'media_ids' => $mediaIds,
                'campaign_id' => $adSetId
            ]);

            if ($this->client->getLastHttpCode() !== 201) {
                throw new Exception('Failed to create Twitter ad');
            }

            return $response->data->id;
        } catch (Exception $e) {
            Log::error('Twitter Create Ad Error', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function createLeadForm(Campaign $campaign, array $formData): string
    {
        try {
            $this->setAccessToken($campaign->socialAccount->access_token);

            $response = $this->client->post('8/accounts/' . $campaign->socialAccount->platform_id . '/cards/lead_generation', [
                'name' => $formData['name'],
                'title' => $formData['title'],
                'cta' => $this->mapCtaType($formData['cta_type']),
                'questions' => $this->prepareTwitterFormQuestions($formData['questions']),
                'privacy_policy_url' => $formData['privacy_url']
            ]);

            if ($this->client->getLastHttpCode() !== 201) {
                throw new Exception('Failed to create Twitter lead form');
            }

            return $response->data->id;
        } catch (Exception $e) {
            Log::error('Twitter Create Lead Form Error', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getLeadForms(SocialAccount $account, string $pageId): array
    {
        try {
            $this->setAccessToken($account->access_token);

            $response = $this->client->get('8/accounts/' . $account->platform_id . '/cards/lead_generation');

            if ($this->client->getLastHttpCode() !== 200) {
                throw new Exception('Failed to get Twitter lead forms');
            }

            return array_map(function($form) {
                return [
                    'id' => $form->id,
                    'name' => $form->name,
                    'status' => $form->status,
                    'created_at' => $form->created_at
                ];
            }, $response->data);
        } catch (Exception $e) {
            Log::error('Twitter Get Lead Forms Error', [
                'account_id' => $account->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getLeads(Campaign $campaign, string $formId, ?string $after = null): array
    {
        try {
            $this->setAccessToken($campaign->socialAccount->access_token);

            $params = [
                'count' => 1000
            ];

            if ($after) {
                $params['cursor'] = $after;
            }

            $response = $this->client->get('8/accounts/' . $campaign->socialAccount->platform_id . '/cards/lead_generation/' . $formId . '/leads', $params);

            if ($this->client->getLastHttpCode() !== 200) {
                throw new Exception('Failed to get Twitter leads');
            }

            return [
                'data' => array_map(function($lead) {
                    return [
                        'id' => $lead->id,
                        'created_at' => $lead->created_at,
                        'form_id' => $lead->card_id,
                        'campaign_id' => $lead->campaign_id,
                        'data' => $this->formatLeadData($lead->custom_key_values)
                    ];
                }, $response->data),
                'next_cursor' => $response->next_cursor ?? null
            ];
        } catch (Exception $e) {
            Log::error('Twitter Get Leads Error', [
                'campaign_id' => $campaign->id,
                'form_id' => $formId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getCampaignInsights(Campaign $campaign): array
    {
        try {
            $this->setAccessToken($campaign->socialAccount->access_token);

            $response = $this->client->get('8/accounts/' . $campaign->socialAccount->platform_id . '/campaigns/' . $campaign->platform_campaign_id . '/analytics', [
                'metric_groups' => ['ENGAGEMENT', 'BILLING', 'VIDEO']
            ]);

            if ($this->client->getLastHttpCode() !== 200) {
                throw new Exception('Failed to get Twitter campaign insights');
            }

            return [
                'impressions' => $response->data->impressions ?? 0,
                'clicks' => $response->data->clicks ?? 0,
                'spend' => ($response->data->billed_charge_local_micro ?? 0) / 1000000,
                'engagement_rate' => $response->data->engagement_rate ?? 0,
                'video_views' => $response->data->video_total_views ?? 0
            ];
        } catch (Exception $e) {
            Log::error('Twitter Get Campaign Insights Error', [
                'campaign_id' => $campaign->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    private function uploadMedia(string $mediaPath): string
    {
        try {
            $media = file_get_contents($mediaPath);
            $upload = $this->client->upload('media/upload', ['media' => $media]);
            
            if ($this->client->getLastHttpCode() !== 200) {
                throw new Exception('Failed to upload media to Twitter');
            }

            return $upload->media_id_string;
        } catch (Exception $e) {
            Log::error('Twitter Media Upload Error', [
                'path' => $mediaPath,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    private function prepareTwitterTargeting(array $targeting): array
    {
        return [
            'locations' => $targeting['locations'] ?? [],
            'gender' => $this->mapGender($targeting['gender'] ?? null),
            'age_range' => $this->mapAgeRange($targeting['age_range'] ?? []),
            'languages' => $targeting['languages'] ?? [],
            'interests' => $targeting['interests'] ?? [],
            'keywords' => $targeting['keywords'] ?? [],
            'followers_of_users' => $targeting['followers_of_users'] ?? []
        ];
    }

    private function prepareTwitterFormQuestions(array $questions): array
    {
        return array_map(function($question) {
            return [
                'type' => $this->mapQuestionType($question['type']),
                'label' => $question['label'],
                'required' => $question['required'] ?? false
            ];
        }, $questions);
    }

    private function mapGender(?string $gender): ?string
    {
        return match($gender) {
            'male' => 'MALE',
            'female' => 'FEMALE',
            default => null
        };
    }

    private function mapAgeRange(array $range): array
    {
        $mapping = [
            '18-24' => 'AGE_18_TO_24',
            '25-34' => 'AGE_25_TO_34',
            '35-44' => 'AGE_35_TO_44',
            '45-54' => 'AGE_45_TO_54',
            '55-64' => 'AGE_55_TO_64',
            '65+' => 'AGE_OVER_65'
        ];

        return array_map(fn($age) => $mapping[$age] ?? $age, $range);
    }

    private function mapQuestionType(string $type): string
    {
        return match($type) {
            'short_text' => 'TEXT_SHORT',
            'long_text' => 'TEXT_LONG',
            'email' => 'EMAIL',
            'phone' => 'PHONE_NUMBER',
            'multiple_choice' => 'MULTIPLE_CHOICE',
            default => 'TEXT_SHORT'
        };
    }

    private function mapCtaType(string $type): string
    {
        return match($type) {
            'sign_up' => 'SIGN_UP',
            'learn_more' => 'LEARN_MORE',
            'get_quote' => 'GET_QUOTE',
            'apply_now' => 'APPLY_NOW',
            default => 'SIGN_UP'
        };
    }

    private function mapObjective(string $objective): string
    {
        return match($objective) {
            'awareness' => 'AWARENESS',
            'consideration' => 'CONSIDERATION',
            'conversion' => 'CONVERSIONS',
            default => 'AWARENESS'
        };
    }

    private function formatLeadData(array $data): array
    {
        $formatted = [];
        foreach ($data as $item) {
            $formatted[$item->key] = $item->value;
        }
        return $formatted;
    }
}
