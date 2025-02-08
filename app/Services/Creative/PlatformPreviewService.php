<?php

namespace App\Services\Creative;

use App\Models\CreativeVariant;
use Illuminate\Support\Collection;

class PlatformPreviewService
{
    protected array $platformSpecs = [
        'facebook' => [
            'feed_image' => [
                'width' => 1200,
                'height' => 628,
                'aspect_ratio' => '1.91:1',
                'formats' => ['jpg', 'png'],
                'max_size' => 30720, // 30MB
            ],
            'feed_video' => [
                'aspect_ratio' => ['16:9', '1:1', '4:5'],
                'formats' => ['mp4', 'mov'],
                'max_duration' => 240, // 4 minutes
                'max_size' => 4096, // 4GB
            ],
            'story' => [
                'width' => 1080,
                'height' => 1920,
                'aspect_ratio' => '9:16',
                'formats' => ['jpg', 'png', 'mp4', 'mov'],
                'max_duration' => 15,
                'max_size' => 4096,
            ],
        ],
        'instagram' => [
            'feed_image' => [
                'width' => 1080,
                'height' => 1080,
                'aspect_ratio' => '1:1',
                'formats' => ['jpg', 'png'],
                'max_size' => 30720,
            ],
            'feed_video' => [
                'aspect_ratio' => ['16:9', '1:1', '4:5'],
                'formats' => ['mp4', 'mov'],
                'max_duration' => 60,
                'max_size' => 4096,
            ],
            'story' => [
                'width' => 1080,
                'height' => 1920,
                'aspect_ratio' => '9:16',
                'formats' => ['jpg', 'png', 'mp4', 'mov'],
                'max_duration' => 15,
                'max_size' => 4096,
            ],
            'reels' => [
                'width' => 1080,
                'height' => 1920,
                'aspect_ratio' => '9:16',
                'formats' => ['mp4', 'mov'],
                'max_duration' => 90,
                'max_size' => 4096,
            ],
        ],
        'tiktok' => [
            'feed_video' => [
                'width' => 1080,
                'height' => 1920,
                'aspect_ratio' => '9:16',
                'formats' => ['mp4', 'mov'],
                'max_duration' => 180,
                'max_size' => 512, // 512MB
            ],
        ],
        'linkedin' => [
            'feed_image' => [
                'width' => 1200,
                'height' => 627,
                'aspect_ratio' => '1.91:1',
                'formats' => ['jpg', 'png'],
                'max_size' => 10240, // 10MB
            ],
            'feed_video' => [
                'aspect_ratio' => ['16:9'],
                'formats' => ['mp4', 'mov'],
                'max_duration' => 600, // 10 minutes
                'max_size' => 5120, // 5GB
            ],
        ],
    ];

    public function __construct(
        protected DynamicContentService $dynamicContent,
        protected AssetStorageService $assetStorage
    ) {}

    public function generatePreviews(CreativeVariant $variant, array $platforms, array $context = []): Collection
    {
        $previews = collect();
        $content = $this->dynamicContent->generateContent($variant, $context);

        foreach ($platforms as $platform) {
            if (isset($this->platformSpecs[$platform])) {
                $previews[$platform] = $this->generatePlatformPreviews($variant, $platform, $content);
            }
        }

        return $previews;
    }

    public function validateForPlatform(CreativeVariant $variant, string $platform, string $placement): array
    {
        if (!isset($this->platformSpecs[$platform][$placement])) {
            return [
                'valid' => false,
                'errors' => ['Unsupported platform or placement'],
            ];
        }

        $specs = $this->platformSpecs[$platform][$placement];
        $asset = $variant->asset;
        $errors = [];

        // Check file format
        $extension = strtolower(pathinfo($asset->name, PATHINFO_EXTENSION));
        if (!in_array($extension, $specs['formats'])) {
            $errors[] = "Invalid file format. Supported formats: " . implode(', ', $specs['formats']);
        }

        // Check dimensions and aspect ratio
        if (isset($specs['width']) && isset($specs['height'])) {
            $dimensions = $this->getAssetDimensions($asset);
            if ($dimensions) {
                if ($dimensions['width'] !== $specs['width'] || $dimensions['height'] !== $specs['height']) {
                    $errors[] = "Invalid dimensions. Required: {$specs['width']}x{$specs['height']}";
                }
            }
        }

        // Check file size
        if ($asset->size > ($specs['max_size'] * 1024)) { // Convert KB to bytes
            $errors[] = "File size exceeds maximum limit of {$specs['max_size']}KB";
        }

        // Check video duration
        if (isset($specs['max_duration']) && $this->isVideo($asset)) {
            $duration = $this->getVideoDuration($asset);
            if ($duration > $specs['max_duration']) {
                $errors[] = "Video duration exceeds maximum limit of {$specs['max_duration']} seconds";
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    public function getRequiredAdaptations(CreativeVariant $variant, string $platform, string $placement): array
    {
        $validation = $this->validateForPlatform($variant, $platform, $placement);
        if ($validation['valid']) {
            return [];
        }

        $adaptations = [];
        $specs = $this->platformSpecs[$platform][$placement];
        $asset = $variant->asset;

        // Check dimensions
        if (isset($specs['width']) && isset($specs['height'])) {
            $dimensions = $this->getAssetDimensions($asset);
            if ($dimensions) {
                if ($dimensions['width'] !== $specs['width'] || $dimensions['height'] !== $specs['height']) {
                    $adaptations[] = [
                        'type' => 'resize',
                        'width' => $specs['width'],
                        'height' => $specs['height'],
                    ];
                }
            }
        }

        // Check file format
        $extension = strtolower(pathinfo($asset->name, PATHINFO_EXTENSION));
        if (!in_array($extension, $specs['formats'])) {
            $adaptations[] = [
                'type' => 'convert',
                'format' => $specs['formats'][0],
            ];
        }

        // Check file size
        if ($asset->size > ($specs['max_size'] * 1024)) {
            $adaptations[] = [
                'type' => 'compress',
                'target_size' => $specs['max_size'] * 1024,
            ];
        }

        // Check video duration
        if (isset($specs['max_duration']) && $this->isVideo($asset)) {
            $duration = $this->getVideoDuration($asset);
            if ($duration > $specs['max_duration']) {
                $adaptations[] = [
                    'type' => 'trim',
                    'duration' => $specs['max_duration'],
                ];
            }
        }

        return $adaptations;
    }

    protected function generatePlatformPreviews(CreativeVariant $variant, string $platform, array $content): array
    {
        $previews = [];
        $specs = $this->platformSpecs[$platform];

        foreach ($specs as $placement => $spec) {
            $validation = $this->validateForPlatform($variant, $platform, $placement);
            $previews[$placement] = [
                'valid' => $validation['valid'],
                'errors' => $validation['errors'],
                'adaptations' => $this->getRequiredAdaptations($variant, $platform, $placement),
                'preview_url' => $validation['valid'] 
                    ? $this->generatePreviewUrl($variant, $platform, $placement) 
                    : null,
            ];
        }

        return $previews;
    }

    protected function generatePreviewUrl(CreativeVariant $variant, string $platform, string $placement): string
    {
        // In a real implementation, this would generate a preview image/video
        // For now, just return the asset URL
        return $variant->asset->url;
    }

    protected function getAssetDimensions($asset): ?array
    {
        // Implement image/video dimension detection
        return null;
    }

    protected function isVideo($asset): bool
    {
        $videoExtensions = ['mp4', 'mov', 'avi', 'wmv'];
        $extension = strtolower(pathinfo($asset->name, PATHINFO_EXTENSION));
        return in_array($extension, $videoExtensions);
    }

    protected function getVideoDuration($asset): int
    {
        // Implement video duration detection
        return 0;
    }
}
