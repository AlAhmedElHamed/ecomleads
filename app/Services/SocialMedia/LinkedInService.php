<?php

namespace App\Services\SocialMedia;

use App\Models\Campaign;
use App\Models\SocialAccount;
use LinkedIn\Client as LinkedInClient;
use LinkedIn\Scope;

class LinkedInService implements SocialPlatformInterface
{
    protected LinkedInClient $linkedin;
    protected ?string $accessToken;
    protected string $organizationId;

    public function __construct()
    {
        $this->organizationId = config('services.linkedin.organization_id');
        $this->linkedin = new LinkedInClient(
            config('services.linkedin.client_id'),
            config('services.linkedin.client_secret')
        );
    }

    public function setAccessToken(string $token): void
    {
        $this->accessToken = $token;
        $this->linkedin->setAccessToken($token);
    }

    public function validateAccessToken(string $token): bool
    {
        try {
            $this->setAccessToken($token);
            $response = $this->linkedin->get('v2/organizations/' . $this->organizationId);
            return isset($response['id']);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getAccountPages(SocialAccount $account): array
    {
        try {
            $response = $this->linkedin->get('v2/adAccountsV2', [
                'q' => 'search',
                'search' => [
                    'test' => 'urn:li:organization:' . $this->organizationId,
                ],
            ]);

            return array_map(function ($adAccount) {
                return [
                    'id' => $adAccount['id'],
                    'name' => $adAccount['name'],
                    'status' => $adAccount['status'],
                    'type' => 'linkedin_ad_account',
                ];
            }, $response['elements'] ?? []);
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch LinkedIn ad accounts: ' . $e->getMessage());
        }
    }

    public function createCampaign(Campaign $campaign): string
    {
        try {
            $response = $this->linkedin->post('v2/adCampaignsV2', [
                'account' => 'urn:li:sponsoredAccount:' . $campaign->adAccount->platform_account_id,
                'name' => $campaign->name,
                'status' => $campaign->status === 'active' ? 'ACTIVE' : 'PAUSED',
                'objectiveType' => 'LEAD_GENERATION',
                'dailyBudget' => [
                    'amount' => $campaign->daily_budget * 100, // Convert to cents
                    'currencyCode' => 'USD',
                ],
                'runSchedule' => [
                    'start' => strtotime($campaign->start_date) * 1000, // Convert to milliseconds
                    'end' => $campaign->end_date ? strtotime($campaign->end_date) * 1000 : null,
                ],
            ]);

            if (!isset($response['id'])) {
                throw new \Exception('Failed to create LinkedIn campaign: Invalid response');
            }

            return $response['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create LinkedIn campaign: ' . $e->getMessage());
        }
    }

    public function createAdSet(Campaign $campaign, array $targeting): string
    {
        try {
            $response = $this->linkedin->post('v2/adSetV2', [
                'campaign' => 'urn:li:sponsoredCampaign:' . $campaign->platform_campaign_id,
                'name' => $campaign->name . ' Ad Set',
                'status' => $campaign->status === 'active' ? 'ACTIVE' : 'PAUSED',
                'dailyBudget' => [
                    'amount' => $campaign->daily_budget * 100,
                    'currencyCode' => 'USD',
                ],
                'billing' => 'AUTO',
                'optimization' => 'LEAD_GENERATION',
                'targeting' => $this->prepareLinkedInTargeting($targeting),
            ]);

            if (!isset($response['id'])) {
                throw new \Exception('Failed to create LinkedIn ad set: Invalid response');
            }

            return $response['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create LinkedIn ad set: ' . $e->getMessage());
        }
    }

    public function createAd(Campaign $campaign, string $adSetId, array $creative): string
    {
        try {
            // Upload creative image
            $imageUrn = $this->uploadImage($creative['image']);

            // Create sponsored content
            $contentResponse = $this->linkedin->post('v2/sponsoredContent', [
                'account' => 'urn:li:sponsoredAccount:' . $campaign->adAccount->platform_account_id,
                'contentType' => 'SINGLE_IMAGE_AD',
                'contentMetadata' => [
                    'title' => $creative['headline'],
                    'description' => $creative['description'],
                    'landingPage' => $creative['link'],
                ],
                'media' => [
                    'id' => $imageUrn,
                ],
            ]);

            if (!isset($contentResponse['id'])) {
                throw new \Exception('Failed to create LinkedIn sponsored content');
            }

            // Create the ad creative
            $response = $this->linkedin->post('v2/creatives', [
                'account' => 'urn:li:sponsoredAccount:' . $campaign->adAccount->platform_account_id,
                'type' => 'SPONSORED_STATUS',
                'status' => 'ACTIVE',
                'variables' => [
                    'sponsoredStatusText' => $creative['message'],
                    'callToAction' => $this->mapCtaType($creative['cta_type']),
                ],
                'content' => [
                    'id' => $contentResponse['id'],
                ],
            ]);

            if (!isset($response['id'])) {
                throw new \Exception('Failed to create LinkedIn ad creative');
            }

            return $response['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create LinkedIn ad: ' . $e->getMessage());
        }
    }

    public function createLeadForm(Campaign $campaign, array $formData): string
    {
        try {
            $response = $this->linkedin->post('v2/leadGenerationForms', [
                'account' => 'urn:li:sponsoredAccount:' . $campaign->adAccount->platform_account_id,
                'name' => $formData['name'],
                'privacyPolicy' => [
                    'url' => $formData['privacy_policy_url'],
                ],
                'headline' => $formData['context_card']['enabled'] ? $formData['context_card']['title'] : $formData['name'],
                'description' => $formData['context_card']['enabled'] ? $formData['context_card']['content'] : '',
                'questions' => $this->prepareLinkedInFormQuestions($formData['questions']),
                'thankYouMessage' => 'Thank you for your interest!',
            ]);

            if (!isset($response['id'])) {
                throw new \Exception('Failed to create LinkedIn lead form: Invalid response');
            }

            return $response['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to create LinkedIn lead form: ' . $e->getMessage());
        }
    }

    public function getLeadForms(SocialAccount $account, string $pageId): array
    {
        try {
            $response = $this->linkedin->get('v2/leadGenerationForms', [
                'q' => 'account',
                'account' => 'urn:li:sponsoredAccount:' . $pageId,
            ]);

            return array_map(function ($form) {
                return [
                    'id' => $form['id'],
                    'name' => $form['name'],
                    'status' => $form['status'],
                ];
            }, $response['elements'] ?? []);
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch LinkedIn lead forms: ' . $e->getMessage());
        }
    }

    public function getLeads(Campaign $campaign, string $formId, ?string $after = null): array
    {
        try {
            $params = [
                'q' => 'form',
                'form' => 'urn:li:form:' . $formId,
            ];

            if ($after) {
                $params['start'] = $after;
            }

            $response = $this->linkedin->get('v2/leadGenerationFormResponses', $params);

            return [
                'data' => array_map(function ($lead) {
                    return [
                        'id' => $lead['id'],
                        'form_id' => $lead['formId'],
                        'created_time' => $lead['submissionDateTime'],
                        'data' => $lead['answers'],
                    ];
                }, $response['elements'] ?? []),
                'next_cursor' => $response['paging']['start'] ?? null,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch LinkedIn leads: ' . $e->getMessage());
        }
    }

    public function getCampaignInsights(Campaign $campaign): array
    {
        try {
            $response = $this->linkedin->get('v2/adAnalytics', [
                'q' => 'analytics',
                'campaigns[0]' => 'urn:li:sponsoredCampaign:' . $campaign->platform_campaign_id,
                'timeGranularity' => 'DAILY',
                'fields' => implode(',', [
                    'impressions',
                    'clicks',
                    'spend',
                    'leadGenerationMailContactInfoShares',
                    'conversionValueInLocalCurrency',
                    'costInLocalCurrency',
                ]),
            ]);

            return $response['elements'][0] ?? [];
        } catch (\Exception $e) {
            throw new \Exception('Failed to fetch LinkedIn campaign insights: ' . $e->getMessage());
        }
    }

    protected function uploadImage(string $imagePath): string
    {
        try {
            $response = $this->linkedin->upload('v2/adCreativesV2', [
                'account' => 'urn:li:sponsoredAccount:' . $this->organizationId,
                'file' => fopen($imagePath, 'r'),
            ]);

            if (!isset($response['id'])) {
                throw new \Exception('Failed to upload image to LinkedIn: Invalid response');
            }

            return $response['id'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to upload image to LinkedIn: ' . $e->getMessage());
        }
    }

    protected function prepareLinkedInTargeting(array $targeting): array
    {
        return [
            'includedTargetingFacets' => [
                'locations' => array_merge(
                    array_map(fn($code) => ['country' => ['values' => [$code]]], $targeting['countries']),
                    array_map(fn($city) => ['city' => ['values' => [$city]]], $targeting['cities'] ?? [])
                ),
                'age' => [
                    'range' => [
                        'min' => $targeting['age_range']['min'],
                        'max' => $targeting['age_range']['max'],
                    ],
                ],
                'gender' => array_map(fn($g) => $this->mapGender($g), $targeting['genders']),
            ],
            'excludedTargetingFacets' => [
                'locations' => array_map(fn($location) => ['values' => [$location]], $targeting['exclusions'] ?? []),
            ],
        ];
    }

    protected function prepareLinkedInFormQuestions(array $questions): array
    {
        return array_map(function ($question) {
            return [
                'type' => $this->mapQuestionType($question['type']),
                'text' => $question['label'],
                'required' => $question['required'],
                'options' => $question['options'] ?? [],
            ];
        }, $questions);
    }

    protected function mapGender(int $gender): string
    {
        return match($gender) {
            1 => 'MALE',
            2 => 'FEMALE',
            default => 'UNKNOWN',
        };
    }

    protected function mapQuestionType(string $type): string
    {
        return match($type) {
            'full_name' => 'FULL_NAME',
            'email' => 'EMAIL_ADDRESS',
            'phone' => 'PHONE_NUMBER',
            'short_text' => 'TEXT_SINGLE_LINE',
            'multiple_choice' => 'MULTIPLE_CHOICE',
            'dropdown' => 'DROPDOWN',
            default => 'TEXT_SINGLE_LINE',
        };
    }

    protected function mapCtaType(string $type): string
    {
        return match($type) {
            'LEARN_MORE' => 'LEARN_MORE',
            'SIGN_UP' => 'SIGN_UP',
            'DOWNLOAD' => 'DOWNLOAD',
            'GET_QUOTE' => 'REQUEST_DEMO',
            'SUBSCRIBE' => 'SUBSCRIBE',
            'GET_OFFER' => 'GET_QUOTE',
            default => 'LEARN_MORE',
        };
    }
}
