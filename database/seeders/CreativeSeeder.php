<?php

namespace Database\Seeders;

use App\Models\CreativeTemplate;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class CreativeSeeder extends Seeder
{
    public function run(): void
    {
        Team::with('members')->get()->each(function ($team) {
            // Get the team owner
            $owner = $team->members()->where('team_members.role', 'owner')->first();
            if (!$owner) {
                return;
            }

            // Create creative templates
            $templates = [
                [
                    'name' => 'Single Image Template',
                    'type' => 'single_image',
                    'settings' => [
                        'dimensions' => [
                            'width' => 1200,
                            'height' => 628,
                        ],
                        'format' => 'jpg',
                        'max_file_size' => 5120, // 5MB
                    ],
                ],
                [
                    'name' => 'Carousel Template',
                    'type' => 'carousel',
                    'settings' => [
                        'dimensions' => [
                            'width' => 1080,
                            'height' => 1080,
                        ],
                        'format' => 'jpg',
                        'max_file_size' => 5120,
                        'max_cards' => 10,
                    ],
                ],
                [
                    'name' => 'Video Template',
                    'type' => 'video',
                    'settings' => [
                        'dimensions' => [
                            'width' => 1920,
                            'height' => 1080,
                        ],
                        'format' => 'mp4',
                        'max_file_size' => 102400, // 100MB
                        'max_duration' => 180, // 3 minutes
                    ],
                ],
            ];

            foreach ($templates as $template) {
                CreativeTemplate::create([
                    'name' => $template['name'],
                    'type' => $template['type'],
                    'settings' => $template['settings'],
                    'team_id' => $team->id,
                    'created_by' => $owner->id,
                    'is_active' => true,
                ]);
            }
        });
    }
}
