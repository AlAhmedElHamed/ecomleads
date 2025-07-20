<?php

namespace Database\Seeders;

use App\Models\BrandAsset;
use App\Models\BrandGuideline;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BrandAssetsSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();

        foreach ($teams as $team) {
            // Create brand guidelines
            $guidelines = BrandGuideline::create([
                'team_id' => $team->id,
                'name' => 'Main Brand Guidelines',
                'title' => 'Main Brand Guidelines',
                'description' => 'Official brand guidelines and style guide',
                'primary_color' => '#FF4444',
                'secondary_color' => '#44FF44',
                'accent_color' => '#4444FF',
                'font_primary' => 'Inter',
                'font_secondary' => 'Roboto',
            ]);

            // Create sample brand assets
            $assetTypes = [
                'logo' => [
                    'Main Logo.png',
                    'Logo Dark.png',
                    'Logo Light.png',
                    'Icon.png',
                ],
                'banner' => [
                    'Facebook Cover.jpg',
                    'LinkedIn Banner.jpg',
                    'Email Header.jpg',
                ],
                'document' => [
                    'Brand Guidelines.pdf',
                    'Style Guide.pdf',
                    'Marketing Kit.pdf',
                ],
            ];

            foreach ($assetTypes as $type => $files) {
                foreach ($files as $fileName) {
                    // Create a dummy file in storage
                    $path = "brand-assets/team-{$team->id}/" . strtolower(str_replace(' ', '-', $fileName));
                    Storage::disk('public')->put($path, 'Demo Asset Content');

                    // Create asset record
                    BrandAsset::create([
                        'team_id' => $team->id,
                        'brand_guideline_id' => $guidelines->id,
                        'title' => pathinfo($fileName, PATHINFO_FILENAME),
                        'description' => "Sample {$type} asset for demonstration",
                        'type' => $type,
                        'path' => $path,
                        'file_name' => $fileName,
                        'file_size' => rand(50000, 2000000),
                        'mime_type' => $this->mime_content_type_from_extension(pathinfo($fileName, PATHINFO_EXTENSION)),
                        'file_type' => $this->mime_content_type_from_extension(pathinfo($fileName, PATHINFO_EXTENSION)),
                        'social_media_platforms' => $type === 'banner' ? json_encode(['facebook', 'instagram', 'linkedin']) : json_encode([]),
                        'usage_count' => rand(0, 50),
                    ]);
                }
            }
        }
    }

    private function mime_content_type_from_extension($extension)
    {
        return match (strtolower($extension)) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'pdf' => 'application/pdf',
            default => 'application/octet-stream',
        };
    }
}
