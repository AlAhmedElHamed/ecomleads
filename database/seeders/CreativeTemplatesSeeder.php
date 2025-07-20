<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\CreativeTemplate;
use App\Models\CreativeTemplateVersion;
use Illuminate\Database\Seeder;

class CreativeTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $platforms = ['facebook', 'instagram', 'tiktok', 'snapchat'];
        $templateTypes = ['image', 'video', 'carousel', 'story'];

        foreach ($teams as $team) {
            foreach ($platforms as $platform) {
                foreach ($templateTypes as $type) {
                    // Create template
                    $template = CreativeTemplate::create([
                        'team_id' => $team->id,
                        'name' => ucfirst($type) . ' Template - ' . ucfirst($platform),
                        'description' => "Standard {$type} template for {$platform} ads",
                        'platform' => $platform,
                        'type' => $type,
                        'is_active' => true,
                        'created_by' => $team->owner->id,
                        'settings' => $this->getTemplateSettings($type, $platform),
                        'variables' => json_encode($this->getTemplateVariables($type)),
                    ]);

                    // Create template versions
                    for ($i = 1; $i <= 2; $i++) {
                        CreativeTemplateVersion::create([
                            'template_id' => $template->id,
                            'version' => $i,
                            'content' => json_encode($this->getTemplateContent($type, $platform)),
                            'changes' => json_encode(['version' => $i, 'changes' => 'Initial version']),
                            'created_by' => $team->owner->id,
                        ]);
                    }
                }
            }
        }
    }

    private function getTemplateTags(string $type): array
    {
        return match($type) {
            'image' => ['single-image', 'static', 'photo'],
            'video' => ['video-ad', 'motion', 'animation'],
            'carousel' => ['multi-image', 'product-catalog', 'slideshow'],
            'story' => ['vertical', 'full-screen', 'immersive'],
            default => [],
        };
    }

    private function getTemplateSettings(string $type, string $platform): array
    {
        $base = [
            'auto_crop' => true,
            'preserve_text' => true,
            'apply_brand_colors' => true,
            'use_brand_fonts' => true,
        ];

        return match($type) {
            'image' => [
                ...$base,
                'dimensions' => $this->getPlatformDimensions($platform, $type),
                'format' => 'jpg',
                'quality' => 85,
            ],
            'video' => [
                ...$base,
                'dimensions' => $this->getPlatformDimensions($platform, $type),
                'max_duration' => 60,
                'format' => 'mp4',
                'quality' => 'high',
            ],
            'carousel' => [
                ...$base,
                'card_count' => rand(3, 5),
                'dimensions' => $this->getPlatformDimensions($platform, 'image'),
                'format' => 'jpg',
            ],
            'story' => [
                ...$base,
                'dimensions' => ['width' => 1080, 'height' => 1920],
                'duration' => 15,
                'swipe_up' => true,
            ],
            default => $base,
        };
    }

    private function getTemplateContent(string $type, string $platform): array
    {
        return [
            'layout' => [
                'header' => [
                    'height' => '20%',
                    'elements' => ['logo', 'headline'],
                ],
                'body' => [
                    'height' => '60%',
                    'elements' => ['media', 'product_details'],
                ],
                'footer' => [
                    'height' => '20%',
                    'elements' => ['cta', 'disclaimer'],
                ],
            ],
            'styles' => [
                'primary_color' => '#FF4444',
                'secondary_color' => '#444444',
                'font_family' => 'Inter',
                'border_radius' => '8px',
            ],
            'animations' => $type === 'video' ? [
                'intro' => 'fade-in',
                'transition' => 'slide-left',
                'outro' => 'fade-out',
            ] : null,
        ];
    }

    private function getTemplateVariables(string $type): array
    {
        $base = [
            'headline' => [
                'type' => 'text',
                'max_length' => 90,
                'required' => true,
            ],
            'description' => [
                'type' => 'text',
                'max_length' => 250,
                'required' => false,
            ],
            'cta_text' => [
                'type' => 'text',
                'max_length' => 20,
                'required' => true,
            ],
        ];

        return match($type) {
            'image' => [
                ...$base,
                'primary_image' => [
                    'type' => 'image',
                    'required' => true,
                ],
            ],
            'video' => [
                ...$base,
                'video_url' => [
                    'type' => 'video',
                    'required' => true,
                    'max_duration' => 60,
                ],
            ],
            'carousel' => [
                ...$base,
                'images' => [
                    'type' => 'image[]',
                    'min_count' => 2,
                    'max_count' => 10,
                    'required' => true,
                ],
            ],
            'story' => [
                ...$base,
                'background' => [
                    'type' => 'image|video',
                    'required' => true,
                ],
                'swipe_up_link' => [
                    'type' => 'url',
                    'required' => true,
                ],
            ],
            default => $base,
        };
    }

    private function getPlatformDimensions(string $platform, string $type): array
    {
        return match($platform) {
            'facebook' => ['width' => 1200, 'height' => 628],
            'instagram' => $type === 'story' ? ['width' => 1080, 'height' => 1920] : ['width' => 1080, 'height' => 1080],
            'tiktok' => ['width' => 1080, 'height' => 1920],
            'snapchat' => ['width' => 1080, 'height' => 1920],
            default => ['width' => 1200, 'height' => 628],
        };
    }
}
