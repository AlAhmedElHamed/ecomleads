<?php

namespace App\Services\Creative;

use App\Models\Asset;
use App\Models\CreativeVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BulkCreationService
{
    public function __construct(
        protected AssetStorageService $assetStorage,
        protected DynamicContentService $dynamicContent
    ) {}

    public function createVariants(array $template, array $data, array $metadata = []): Collection
    {
        return DB::transaction(function () use ($template, $data, $metadata) {
            return collect($data)->map(function ($item) use ($template, $metadata) {
                return $this->createVariant($template, $item, $metadata);
            });
        });
    }

    public function createFromTemplate(array $template, array $variations): Collection
    {
        return DB::transaction(function () use ($template, $variations) {
            return collect($variations)->map(function ($variation) use ($template) {
                return $this->applyVariation($template, $variation);
            });
        });
    }

    public function bulkOptimize(Collection $assets, array $rules): Collection
    {
        return $assets->map(function ($asset) use ($rules) {
            return $this->optimizeAsset($asset, $rules);
        });
    }

    public function generatePreviews(Collection $variants, array $context = []): Collection
    {
        return $variants->map(function ($variant) use ($context) {
            return [
                'variant' => $variant,
                'preview' => $this->dynamicContent->previewContent($variant, $context),
            ];
        });
    }

    protected function createVariant(array $template, array $data, array $metadata): CreativeVariant
    {
        // Create asset first
        $asset = $this->createAsset($template, $data);

        // Create variant using the asset
        return CreativeVariant::create([
            'name' => $data['name'] ?? $template['name'],
            'description' => $data['description'] ?? $template['description'] ?? null,
            'variant_type' => $template['variant_type'],
            'content' => $this->mergeContent($template['content'], $data),
            'variables' => $template['variables'] ?? [],
            'conditions' => $template['conditions'] ?? [],
            'metadata' => array_merge($metadata, [
                'template_id' => $template['id'] ?? null,
                'variation_data' => $data,
            ]),
            'asset_id' => $asset->id,
            'team_id' => $data['team_id'],
            'created_by' => $data['created_by'],
        ]);
    }

    protected function createAsset(array $template, array $data): Asset
    {
        return $this->assetStorage->store($data['file'], [
            'name' => $data['name'] ?? $template['name'],
            'team_id' => $data['team_id'],
            'created_by' => $data['created_by'],
        ]);
    }

    protected function applyVariation(array $template, array $variation): CreativeVariant
    {
        $content = $this->mergeContent($template['content'], $variation['content'] ?? []);
        
        // Validate merged content
        if (!$this->dynamicContent->validateContent($content, $template['variables'] ?? [])) {
            throw new \Exception('Invalid content after applying variation');
        }

        return CreativeVariant::create([
            'name' => $variation['name'] ?? $template['name'],
            'description' => $variation['description'] ?? $template['description'] ?? null,
            'variant_type' => $template['variant_type'],
            'content' => $content,
            'variables' => $template['variables'] ?? [],
            'conditions' => array_merge(
                $template['conditions'] ?? [],
                $variation['conditions'] ?? []
            ),
            'metadata' => array_merge(
                $template['metadata'] ?? [],
                $variation['metadata'] ?? [],
                ['template_id' => $template['id'] ?? null]
            ),
            'asset_id' => $variation['asset_id'],
            'team_id' => $variation['team_id'],
            'created_by' => $variation['created_by'],
        ]);
    }

    protected function optimizeAsset(Asset $asset, array $rules): Asset
    {
        $optimizedFile = $this->applyOptimizationRules($asset, $rules);
        
        return $this->assetStorage->update($asset, $optimizedFile);
    }

    protected function mergeContent(array $templateContent, array $data): array
    {
        $merged = [];

        foreach ($templateContent as $key => $value) {
            if (is_array($value) && isset($data[$key]) && is_array($data[$key])) {
                $merged[$key] = $this->mergeContent($value, $data[$key]);
            } else {
                $merged[$key] = $data[$key] ?? $value;
            }
        }

        return $merged;
    }

    protected function applyOptimizationRules(Asset $asset, array $rules): string
    {
        $file = storage_path('app/' . $asset->path);
        $optimized = $file;

        foreach ($rules as $rule) {
            switch ($rule['type']) {
                case 'compress':
                    $optimized = $this->compressFile($optimized, $rule['options'] ?? []);
                    break;
                case 'resize':
                    $optimized = $this->resizeFile($optimized, $rule['options'] ?? []);
                    break;
                case 'convert':
                    $optimized = $this->convertFile($optimized, $rule['options'] ?? []);
                    break;
            }
        }

        return $optimized;
    }

    protected function compressFile(string $file, array $options): string
    {
        // Implement compression logic
        return $file;
    }

    protected function resizeFile(string $file, array $options): string
    {
        // Implement resize logic
        return $file;
    }

    protected function convertFile(string $file, array $options): string
    {
        // Implement conversion logic
        return $file;
    }
}
