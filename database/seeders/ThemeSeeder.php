<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $baseThemes = ['light', 'dark', 'system'];

        foreach ($teams as $team) {
            foreach ($baseThemes as $type) {
                $theme = Theme::create([
                    'team_id' => $team->id,
                    'name' => ucfirst($type) . ' Theme',
                    'type' => $type,
                    'is_active' => $type === 'light',
                    'settings' => json_encode([
                        'colors' => [
                            'primary' => '#FF4444',
                            'secondary' => '#444444',
                            'accent' => '#4444FF',
                            'success' => '#44FF44',
                            'warning' => '#FFFF44',
                            'error' => '#FF4444',
                            'info' => '#4444FF',
                        ],
                        'typography' => [
                            'font_family' => 'Inter',
                            'heading_font' => 'Poppins',
                            'base_size' => '16px',
                            'scale_ratio' => 1.25,
                            'line_height' => 1.5,
                        ],
                        'spacing' => [
                            'base_unit' => '4px',
                            'scale_ratio' => 2,
                            'container_padding' => '16px',
                            'section_spacing' => '32px',
                        ],
                        'borders' => [
                            'radius' => '8px',
                            'width' => '1px',
                            'style' => 'solid',
                        ],
                        'shadows' => [
                            'small' => '0 2px 4px rgba(0,0,0,0.1)',
                            'medium' => '0 4px 6px rgba(0,0,0,0.1)',
                            'large' => '0 10px 15px rgba(0,0,0,0.1)',
                        ],
                        'animations' => [
                            'duration' => '200ms',
                            'timing' => 'ease-in-out',
                            'hover_scale' => 1.02,
                        ]
                    ])
                ]);
            }
        }
    }
}
