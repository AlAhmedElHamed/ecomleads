<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\AdCreative;
use App\Models\Audience;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;

class DynamicContentService
{
    private const CACHE_TTL = 3600; // 1 hour

    public function generateAdVariants(Campaign $campaign, array $options = []): Collection
    {
        $baseCreative = $campaign->creatives()->where('is_base', true)->first();
        if (!$baseCreative) {
            throw new \Exception('Campaign does not have a base creative');
        }

        $audience = $campaign->audience;
        $segments = $this->getAudienceSegments($audience);
        
        return $segments->map(function ($segment) use ($baseCreative, $options) {
            return $this->generateVariant($baseCreative, $segment, $options);
        });
    }

    public function generateVariant(AdCreative $baseCreative, array $segment, array $options = []): AdCreative
    {
        $cacheKey = "creative_variant:{$baseCreative->id}:" . md5(json_encode($segment));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($baseCreative, $segment, $options) {
            $prompt = $this->buildPrompt($baseCreative, $segment, $options);
            $variations = $this->generateAIVariations($prompt);
            
            return $this->createCreativeVariant($baseCreative, $variations, $segment);
        });
    }

    public function personalizeContent(string $content, array $userData): string
    {
        $patterns = [
            '{{name}}' => $userData['name'] ?? '',
            '{{location}}' => $userData['location'] ?? '',
            '{{interest}}' => $userData['interest'] ?? '',
            '{{last_product}}' => $userData['last_product'] ?? '',
            '{{company}}' => $userData['company'] ?? '',
            '{{industry}}' => $userData['industry'] ?? '',
            '{{job_title}}' => $userData['job_title'] ?? '',
        ];

        return str_replace(array_keys($patterns), array_values($patterns), $content);
    }

    public function generateDynamicImages(AdCreative $creative, array $segment): array
    {
        $prompt = $this->buildImagePrompt($creative, $segment);
        
        $response = OpenAI::images()->create([
            'model' => 'dall-e-3',
            'prompt' => $prompt,
            'n' => 1,
            'size' => '1024x1024',
            'quality' => 'standard',
            'style' => 'natural',
        ]);

        return collect($response->data)->map(function ($image) use ($creative, $segment) {
            return [
                'url' => $image->url,
                'segment' => $segment,
                'creative_id' => $creative->id,
                'prompt' => $image->revised_prompt,
            ];
        })->all();
    }

    public function optimizeForPlatform(AdCreative $creative, string $platform): array
    {
        $specs = $this->getPlatformSpecs($platform);
        
        return [
            'headline' => $this->truncateText($creative->headline, $specs['headline_length']),
            'description' => $this->truncateText($creative->description, $specs['description_length']),
            'call_to_action' => $this->optimizeCallToAction($creative->call_to_action, $platform),
            'image_specs' => $specs['image_specs'],
        ];
    }

    public function testVariations(Campaign $campaign): array
    {
        $variants = $campaign->creatives()->where('is_variant', true)->get();
        $baseMetrics = $campaign->getBaseCreativeMetrics();
        
        return $variants->map(function ($variant) use ($baseMetrics) {
            $metrics = $variant->getMetrics();
            
            return [
                'variant_id' => $variant->id,
                'segment' => $variant->segment_data,
                'improvement' => [
                    'ctr' => $this->calculateImprovement($metrics['ctr'], $baseMetrics['ctr']),
                    'conversion_rate' => $this->calculateImprovement($metrics['conversion_rate'], $baseMetrics['conversion_rate']),
                    'engagement_rate' => $this->calculateImprovement($metrics['engagement_rate'], $baseMetrics['engagement_rate']),
                ],
                'confidence_level' => $this->calculateConfidenceLevel($metrics, $baseMetrics),
            ];
        })->all();
    }

    private function getAudienceSegments(Audience $audience): Collection
    {
        return collect($audience->segmentation_data)->map(function ($segment) {
            return [
                'demographics' => $segment['demographics'] ?? [],
                'interests' => $segment['interests'] ?? [],
                'behavior' => $segment['behavior'] ?? [],
                'location' => $segment['location'] ?? null,
                'language' => $segment['language'] ?? null,
            ];
        });
    }

    private function buildPrompt(AdCreative $creative, array $segment, array $options): string
    {
        $template = "Create an optimized ad variation for the following base ad:\n\n";
        $template .= "Headline: {$creative->headline}\n";
        $template .= "Description: {$creative->description}\n";
        $template .= "Call to Action: {$creative->call_to_action}\n\n";
        
        $template .= "Target Audience Segment:\n";
        $template .= "- Demographics: " . json_encode($segment['demographics']) . "\n";
        $template .= "- Interests: " . json_encode($segment['interests']) . "\n";
        $template .= "- Location: {$segment['location']}\n";
        $template .= "- Language: {$segment['language']}\n\n";
        
        $template .= "Requirements:\n";
        $template .= "- Maintain the core message and value proposition\n";
        $template .= "- Adapt the language and tone for the specific segment\n";
        $template .= "- Use culturally relevant references when appropriate\n";
        $template .= "- Keep the call to action clear and compelling\n";
        
        if (!empty($options['tone'])) {
            $template .= "- Use a {$options['tone']} tone\n";
        }
        
        return $template;
    }

    private function buildImagePrompt(AdCreative $creative, array $segment): string
    {
        $template = "Create an engaging ad image that resonates with the following audience:\n\n";
        
        $template .= "Target Audience:\n";
        $template .= "- Demographics: " . json_encode($segment['demographics']) . "\n";
        $template .= "- Interests: " . json_encode($segment['interests']) . "\n";
        $template .= "- Location: {$segment['location']}\n\n";
        
        $template .= "Ad Context:\n";
        $template .= "- Headline: {$creative->headline}\n";
        $template .= "- Key Message: {$creative->description}\n";
        $template .= "- Brand Guidelines: " . json_encode($creative->brand_guidelines) . "\n";
        
        return $template;
    }

    private function generateAIVariations(string $prompt): array
    {
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4-turbo-preview',
            'messages' => [
                ['role' => 'system', 'content' => 'You are an expert marketing copywriter specializing in creating highly converting ad variations.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ]);

        return $this->parseAIResponse($response->choices[0]->message->content);
    }

    private function parseAIResponse(string $response): array
    {
        // Extract headline, description, and CTA from the AI response
        preg_match('/Headline:(.*?)Description:/s', $response, $headlineMatch);
        preg_match('/Description:(.*?)Call to Action:/s', $response, $descriptionMatch);
        preg_match('/Call to Action:(.*?)$/s', $response, $ctaMatch);

        return [
            'headline' => trim($headlineMatch[1] ?? ''),
            'description' => trim($descriptionMatch[1] ?? ''),
            'call_to_action' => trim($ctaMatch[1] ?? ''),
        ];
    }

    private function createCreativeVariant(AdCreative $baseCreative, array $variations, array $segment): AdCreative
    {
        return AdCreative::create([
            'campaign_id' => $baseCreative->campaign_id,
            'headline' => $variations['headline'],
            'description' => $variations['description'],
            'call_to_action' => $variations['call_to_action'],
            'is_variant' => true,
            'base_creative_id' => $baseCreative->id,
            'segment_data' => $segment,
        ]);
    }

    private function getPlatformSpecs(string $platform): array
    {
        return match($platform) {
            'facebook' => [
                'headline_length' => 40,
                'description_length' => 125,
                'image_specs' => [
                    'aspect_ratio' => '1.91:1',
                    'recommended_size' => '1200x628',
                ],
            ],
            'instagram' => [
                'headline_length' => 40,
                'description_length' => 125,
                'image_specs' => [
                    'aspect_ratio' => '1:1',
                    'recommended_size' => '1080x1080',
                ],
            ],
            'linkedin' => [
                'headline_length' => 70,
                'description_length' => 150,
                'image_specs' => [
                    'aspect_ratio' => '1.91:1',
                    'recommended_size' => '1200x627',
                ],
            ],
            default => throw new \InvalidArgumentException("Unsupported platform: {$platform}"),
        };
    }

    private function truncateText(string $text, int $length): string
    {
        return Str::limit($text, $length, '...');
    }

    private function optimizeCallToAction(string $cta, string $platform): string
    {
        $platformCtas = [
            'facebook' => [
                'Learn More',
                'Shop Now',
                'Sign Up',
                'Download',
                'Get Offer',
            ],
            'instagram' => [
                'Learn More',
                'Shop Now',
                'Sign Up',
                'Download',
                'Get Offer',
            ],
            'linkedin' => [
                'Learn More',
                'Sign Up',
                'Subscribe',
                'Register',
                'Download',
            ],
        ];

        $available = $platformCtas[$platform] ?? $platformCtas['facebook'];
        
        // Find the closest match in available CTAs
        return collect($available)
            ->sortBy(fn($available) => levenshtein(strtolower($cta), strtolower($available)))
            ->first();
    }

    private function calculateImprovement(float $current, float $base): float
    {
        if ($base == 0) return 0;
        return (($current - $base) / $base) * 100;
    }

    private function calculateConfidenceLevel(array $metrics, array $baseMetrics): float
    {
        // Implement statistical significance calculation
        // This is a simplified version, in practice you'd want to use a proper statistical test
        $sampleSize = $metrics['impressions'];
        $baseSampleSize = $baseMetrics['impressions'];
        
        if ($sampleSize < 100 || $baseSampleSize < 100) {
            return 0;
        }
        
        $improvement = $this->calculateImprovement($metrics['conversion_rate'], $baseMetrics['conversion_rate']);
        $confidence = min(abs($improvement) / 10, 1); // Simplified confidence calculation
        
        return $confidence;
    }
}
