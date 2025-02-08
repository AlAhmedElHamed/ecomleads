<?php

namespace App\Services\Creative;

use App\Models\Asset;
use App\Models\AssetLocalization;
use App\Models\AssetVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class AssetLocalizationService
{
    public function __construct(
        protected AssetStorageService $assetStorage
    ) {}

    public function localize(Asset $asset, array $data): AssetLocalization
    {
        return DB::transaction(function () use ($asset, $data) {
            // Create localized asset
            $localizedAsset = isset($data['file']) 
                ? $this->assetStorage->store($data['file'], [
                    'name' => $this->generateLocalizedName($asset, $data['language'], $data['locale']),
                    'team_id' => $asset->team_id,
                    'created_by' => $data['created_by'],
                ])
                : Asset::findOrFail($data['localized_asset_id']);

            $localization = AssetLocalization::create([
                'asset_id' => $asset->id,
                'localized_asset_id' => $localizedAsset->id,
                'language' => $data['language'],
                'locale' => $data['locale'],
                'status' => $data['status'] ?? 'active',
                'metadata' => $this->buildMetadata($asset, $localizedAsset, $data),
                'team_id' => $asset->team_id,
                'created_by' => $data['created_by'],
            ]);

            // Create initial version
            $this->createVersion($localization, $localizedAsset->path, [
                'created_by' => $data['created_by'],
                'changes' => ['type' => 'initial_version'],
            ]);

            return $localization;
        });
    }

    public function update(AssetLocalization $localization, array $data): AssetLocalization
    {
        return DB::transaction(function () use ($localization, $data) {
            $oldPath = $localization->localizedAsset->path;
            $changes = [];

            if (isset($data['file'])) {
                // Create new localized asset
                $localizedAsset = $this->assetStorage->store($data['file'], [
                    'name' => $this->generateLocalizedName(
                        $localization->asset,
                        $data['language'] ?? $localization->language,
                        $data['locale'] ?? $localization->locale
                    ),
                    'team_id' => $localization->team_id,
                    'created_by' => $data['created_by'],
                ]);
                
                $data['localized_asset_id'] = $localizedAsset->id;
                $changes['file'] = 'updated';
            }

            // Track language/locale changes
            if (isset($data['language']) && $data['language'] !== $localization->language) {
                $changes['language'] = [
                    'from' => $localization->language,
                    'to' => $data['language'],
                ];
            }
            if (isset($data['locale']) && $data['locale'] !== $localization->locale) {
                $changes['locale'] = [
                    'from' => $localization->locale,
                    'to' => $data['locale'],
                ];
            }

            // Update metadata if language or locale changes
            if (isset($data['language']) || isset($data['locale'])) {
                $data['metadata'] = $this->buildMetadata(
                    $localization->asset,
                    $localization->localizedAsset,
                    [
                        'language' => $data['language'] ?? $localization->language,
                        'locale' => $data['locale'] ?? $localization->locale,
                    ]
                );
            }

            $localization->update([
                'language' => $data['language'] ?? $localization->language,
                'locale' => $data['locale'] ?? $localization->locale,
                'status' => $data['status'] ?? $localization->status,
                'localized_asset_id' => $data['localized_asset_id'] ?? $localization->localized_asset_id,
                'metadata' => $data['metadata'] ?? $localization->metadata,
            ]);

            // Create new version if there are changes
            if (!empty($changes)) {
                $this->createVersion($localization, $data['file'] ? $localizedAsset->path : $oldPath, [
                    'created_by' => $data['created_by'],
                    'changes' => $changes,
                ]);
            }

            return $localization;
        });
    }

    public function delete(AssetLocalization $localization): bool
    {
        return DB::transaction(function () use ($localization) {
            // Delete all versions
            $localization->versions()->delete();
            
            // Delete the localized asset file
            $this->assetStorage->delete($localization->localizedAsset);
            
            // Delete the localization record
            return $localization->delete();
        });
    }

    protected function createVersion(AssetLocalization $localization, string $filePath, array $data): AssetVersion
    {
        $latestVersion = $localization->versions()
            ->orderByDesc('version_number')
            ->first();

        return AssetVersion::create([
            'asset_id' => $localization->asset_id,
            'localization_id' => $localization->id,
            'version_number' => $latestVersion ? $latestVersion->version_number + 1 : 1,
            'file_path' => $filePath,
            'metadata' => $localization->metadata,
            'created_by' => $data['created_by'],
            'status' => 'active',
            'changes' => $data['changes'],
        ]);
    }

    protected function generateLocalizedName(Asset $originalAsset, string $language, string $locale): string
    {
        $extension = pathinfo($originalAsset->name, PATHINFO_EXTENSION);
        $baseName = pathinfo($originalAsset->name, PATHINFO_FILENAME);
        
        return sprintf(
            '%s_%s-%s.%s',
            $baseName,
            $language,
            $locale,
            $extension
        );
    }

    protected function buildMetadata(Asset $originalAsset, Asset $localizedAsset, array $data): array
    {
        return array_merge(
            $originalAsset->metadata ?? [],
            [
                'original_asset_id' => $originalAsset->id,
                'language' => $data['language'],
                'locale' => $data['locale'],
                'localized_at' => now()->toIso8601String(),
            ],
            $data['metadata'] ?? []
        );
    }
}
