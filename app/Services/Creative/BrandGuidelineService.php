<?php

namespace App\Services\Creative;

use App\Models\Asset;
use App\Models\BrandAsset;
use App\Models\BrandGuideline;
use Illuminate\Support\Facades\DB;

class BrandGuidelineService
{
    public function __construct(
        protected AssetStorageService $assetStorage
    ) {}

    public function create(array $data): BrandGuideline
    {
        return DB::transaction(function () use ($data) {
            // If this is set as default, unset any other default guidelines
            if (!empty($data['is_default'])) {
                BrandGuideline::where('team_id', $data['team_id'])
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }

            return BrandGuideline::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'colors' => $data['colors'] ?? [],
                'typography' => $data['typography'] ?? [],
                'logo_usage' => $data['logo_usage'] ?? [],
                'voice_tone' => $data['voice_tone'] ?? [],
                'imagery_style' => $data['imagery_style'] ?? [],
                'spacing_rules' => $data['spacing_rules'] ?? [],
                'team_id' => $data['team_id'],
                'created_by' => $data['created_by'],
                'is_default' => $data['is_default'] ?? false,
            ]);
        });
    }

    public function update(BrandGuideline $guideline, array $data): BrandGuideline
    {
        return DB::transaction(function () use ($guideline, $data) {
            // If this is set as default, unset any other default guidelines
            if (!empty($data['is_default']) && !$guideline->is_default) {
                BrandGuideline::where('team_id', $guideline->team_id)
                    ->where('is_default', true)
                    ->update(['is_default' => false]);
            }

            $guideline->update([
                'name' => $data['name'] ?? $guideline->name,
                'description' => $data['description'] ?? $guideline->description,
                'colors' => $data['colors'] ?? $guideline->colors,
                'typography' => $data['typography'] ?? $guideline->typography,
                'logo_usage' => $data['logo_usage'] ?? $guideline->logo_usage,
                'voice_tone' => $data['voice_tone'] ?? $guideline->voice_tone,
                'imagery_style' => $data['imagery_style'] ?? $guideline->imagery_style,
                'spacing_rules' => $data['spacing_rules'] ?? $guideline->spacing_rules,
                'is_default' => $data['is_default'] ?? $guideline->is_default,
            ]);

            return $guideline;
        });
    }

    public function addAsset(BrandGuideline $guideline, array $data): BrandAsset
    {
        return DB::transaction(function () use ($guideline, $data) {
            // Create or get the asset
            $asset = isset($data['file']) 
                ? $this->assetStorage->store($data['file'], [
                    'name' => $data['name'] ?? $data['file']->getClientOriginalName(),
                    'team_id' => $guideline->team_id,
                    'created_by' => $data['created_by'],
                ])
                : Asset::findOrFail($data['asset_id']);

            return BrandAsset::create([
                'name' => $data['name'] ?? $asset->name,
                'description' => $data['description'] ?? null,
                'type' => $data['type'],
                'category' => $data['category'],
                'usage_guidelines' => $data['usage_guidelines'] ?? [],
                'asset_id' => $asset->id,
                'brand_guideline_id' => $guideline->id,
                'team_id' => $guideline->team_id,
                'created_by' => $data['created_by'],
            ]);
        });
    }

    public function updateAsset(BrandAsset $brandAsset, array $data): BrandAsset
    {
        return DB::transaction(function () use ($brandAsset, $data) {
            // If a new file is provided, update the asset
            if (isset($data['file'])) {
                $this->assetStorage->delete($brandAsset->asset);
                $asset = $this->assetStorage->store($data['file'], [
                    'name' => $data['name'] ?? $data['file']->getClientOriginalName(),
                    'team_id' => $brandAsset->team_id,
                    'created_by' => $data['created_by'],
                ]);
                $data['asset_id'] = $asset->id;
            }

            $brandAsset->update([
                'name' => $data['name'] ?? $brandAsset->name,
                'description' => $data['description'] ?? $brandAsset->description,
                'type' => $data['type'] ?? $brandAsset->type,
                'category' => $data['category'] ?? $brandAsset->category,
                'usage_guidelines' => $data['usage_guidelines'] ?? $brandAsset->usage_guidelines,
                'asset_id' => $data['asset_id'] ?? $brandAsset->asset_id,
            ]);

            return $brandAsset;
        });
    }

    public function removeAsset(BrandAsset $brandAsset): bool
    {
        return DB::transaction(function () use ($brandAsset) {
            $this->assetStorage->delete($brandAsset->asset);
            return $brandAsset->delete();
        });
    }

    public function delete(BrandGuideline $guideline): bool
    {
        if ($guideline->is_default) {
            throw new \RuntimeException('Cannot delete the default brand guideline');
        }

        return DB::transaction(function () use ($guideline) {
            // Delete all associated brand assets
            foreach ($guideline->assets as $brandAsset) {
                $this->removeAsset($brandAsset);
            }

            return $guideline->delete();
        });
    }

    public function validateColors(array $colors): bool
    {
        foreach ($colors as $color) {
            if (!isset($color['name'], $color['value'])) {
                return false;
            }

            // Validate hex color format
            if (!preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color['value'])) {
                return false;
            }
        }

        return true;
    }

    public function validateTypography(array $typography): bool
    {
        $requiredKeys = ['primary_font', 'secondary_font', 'heading_sizes', 'body_sizes'];
        
        foreach ($requiredKeys as $key) {
            if (!isset($typography[$key])) {
                return false;
            }
        }

        // Validate font sizes
        foreach (['heading_sizes', 'body_sizes'] as $sizeKey) {
            if (!is_array($typography[$sizeKey])) {
                return false;
            }

            foreach ($typography[$sizeKey] as $size) {
                if (!isset($size['name'], $size['value'], $size['unit'])) {
                    return false;
                }
            }
        }

        return true;
    }
}
