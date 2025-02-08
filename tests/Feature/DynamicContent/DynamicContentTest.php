<?php

namespace Tests\Feature\DynamicContent;

use App\Models\Campaign;
use App\Models\AdCreative;
use App\Models\User;
use App\Services\DynamicContentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DynamicContentTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    private User $user;
    private Campaign $campaign;
    private AdCreative $baseCreative;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        
        $this->user = User::factory()->create();
        $this->campaign = Campaign::factory()->create();
        $this->baseCreative = AdCreative::factory()->create([
            'campaign_id' => $this->campaign->id,
            'is_base' => true,
        ]);
    }

    public function test_can_view_dynamic_content_page()
    {
        $this->actingAs($this->user)
            ->get(route('campaigns.dynamic-content', $this->campaign))
            ->assertSuccessful()
            ->assertSeeLivewire('campaigns.dynamic-content');
    }

    public function test_can_save_base_creative()
    {
        $image = UploadedFile::fake()->image('ad.jpg');

        Livewire::test('campaigns.dynamic-content', ['campaign' => $this->campaign])
            ->set('baseCreative.headline', 'New Headline')
            ->set('baseCreative.description', 'New Description')
            ->set('baseCreative.call_to_action', 'Learn More')
            ->set('newImage', $image)
            ->call('saveBaseCreative')
            ->assertEmitted('notify');

        $this->assertDatabaseHas('ad_creatives', [
            'campaign_id' => $this->campaign->id,
            'headline' => 'New Headline',
            'description' => 'New Description',
            'call_to_action' => 'Learn More',
            'is_base' => true,
        ]);

        Storage::disk('public')->assertExists('ad-images/' . $image->hashName());
    }

    public function test_can_generate_variants()
    {
        $this->mock(DynamicContentService::class, function ($mock) {
            $mock->shouldReceive('generateAdVariants')
                ->once()
                ->andReturn(collect([
                    AdCreative::factory()->create([
                        'campaign_id' => $this->campaign->id,
                        'is_variant' => true,
                        'base_creative_id' => $this->baseCreative->id,
                    ]),
                ]));
            
            $mock->shouldReceive('generateDynamicImages')
                ->andReturn([
                    ['url' => 'path/to/generated/image.jpg'],
                ]);
        });

        Livewire::test('campaigns.dynamic-content', ['campaign' => $this->campaign])
            ->call('generateVariants')
            ->assertEmitted('notify');

        $this->assertDatabaseHas('ad_creatives', [
            'campaign_id' => $this->campaign->id,
            'is_variant' => true,
            'base_creative_id' => $this->baseCreative->id,
        ]);
    }

    public function test_can_optimize_for_platform()
    {
        $variant = AdCreative::factory()->create([
            'campaign_id' => $this->campaign->id,
            'is_variant' => true,
            'base_creative_id' => $this->baseCreative->id,
        ]);

        $optimizedData = [
            'headline' => 'Optimized Headline',
            'description' => 'Optimized Description',
            'call_to_action' => 'Shop Now',
            'image_specs' => [
                'aspect_ratio' => '1.91:1',
                'recommended_size' => '1200x628',
            ],
        ];

        $this->mock(DynamicContentService::class, function ($mock) use ($optimizedData) {
            $mock->shouldReceive('optimizeForPlatform')
                ->once()
                ->andReturn($optimizedData);
        });

        Livewire::test('campaigns.dynamic-content', ['campaign' => $this->campaign])
            ->call('optimizeForPlatform', $variant)
            ->assertSet('optimizedVersions.facebook', $optimizedData)
            ->assertSet('showOptimizationModal', true);

        $variant->refresh();
        $this->assertEquals($optimizedData, $variant->platform_data['facebook']);
    }

    public function test_can_test_variants()
    {
        $variant = AdCreative::factory()->create([
            'campaign_id' => $this->campaign->id,
            'is_variant' => true,
            'base_creative_id' => $this->baseCreative->id,
        ]);

        $testResults = [
            [
                'variant_id' => $variant->id,
                'segment' => ['demographics' => ['age' => '25-34']],
                'improvement' => [
                    'ctr' => 15.5,
                    'conversion_rate' => 22.3,
                    'engagement_rate' => 18.7,
                ],
                'confidence_level' => 0.95,
            ],
        ];

        $this->mock(DynamicContentService::class, function ($mock) use ($testResults) {
            $mock->shouldReceive('testVariations')
                ->once()
                ->andReturn($testResults);
        });

        Livewire::test('campaigns.dynamic-content', ['campaign' => $this->campaign])
            ->call('testVariants')
            ->assertEmitted('notify');
    }

    public function test_can_delete_variant()
    {
        $variant = AdCreative::factory()->create([
            'campaign_id' => $this->campaign->id,
            'is_variant' => true,
            'base_creative_id' => $this->baseCreative->id,
        ]);

        Livewire::test('campaigns.dynamic-content', ['campaign' => $this->campaign])
            ->call('deleteVariant', $variant->id)
            ->assertEmitted('notify');

        $this->assertDatabaseMissing('ad_creatives', ['id' => $variant->id]);
    }
}
