<?php

declare(strict_types=1);

namespace App\Services\Brand;

use App\Models\BrandAsset;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Facades\Image;

class AssetManagementService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const THUMBNAIL_SIZES = [
        'small' => ['width' => 150, 'height' => 150],
        'medium' => ['width' => 300, 'height' => 300],
        'large' => ['width' => 600, 'height' => 600]
    ];

    public function getTeamAssets(Team $team): Collection
    {
        return Cache::remember(
            "team:{$team->id}:assets",
            self::CACHE_TTL,
            fn () => BrandAsset::where('team_id', $team->id)
                ->with(['versions', 'tags'])
                ->orderBy('updated_at', 'desc')
                ->get()
        );
    }

    public function storeAsset(Team $team, array $data): BrandAsset
    {
        DB::beginTransaction();

        try {
            // Handle file upload
            $file = $data['file'];
            $path = $this->uploadFile($team, $file);

            // Create thumbnails for image files
            $thumbnails = [];
            if ($this->isImage($file)) {
                $thumbnails = $this->createThumbnails($team, $file);
            }

            // Create asset record
            $asset = BrandAsset::create([
                'team_id' => $team->id,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'type' => $file->getClientMimeType(),
                'path' => $path,
                'size' => $file->getSize(),
                'thumbnails' => $thumbnails,
                'metadata' => $this->extractMetadata($file),
                'settings' => $data['settings'] ?? [],
                'version' => 1
            ]);

            // Attach tags
            if (isset($data['tags'])) {
                $this->attachTags($asset, $data['tags']);
            }

            DB::commit();
            Cache::tags(["team:{$team->id}:assets"])->flush();

            return $asset;
        } catch (\Exception $e) {
            DB::rollBack();
            // Clean up any uploaded files
            if (isset($path)) {
                Storage::delete($path);
            }
            if (isset($thumbnails)) {
                foreach ($thumbnails as $thumbnail) {
                    Storage::delete($thumbnail);
                }
            }
            throw $e;
        }
    }

    public function getAssetDetails(BrandAsset $asset): array
    {
        return [
            'id' => $asset->id,
            'name' => $asset->name,
            'description' => $asset->description,
            'type' => $asset->type,
            'size' => $asset->size,
            'path' => $asset->path,
            'thumbnails' => $asset->thumbnails,
            'metadata' => $asset->metadata,
            'settings' => $asset->settings,
            'version' => $asset->version,
            'versions' => $asset->versions,
            'tags' => $asset->tags,
            'created_at' => $asset->created_at,
            'updated_at' => $asset->updated_at,
            'usage' => $this->getAssetUsage($asset)
        ];
    }

    public function updateAsset(BrandAsset $asset, array $data): BrandAsset
    {
        DB::beginTransaction();

        try {
            $updateData = [
                'name' => $data['name'] ?? $asset->name,
                'description' => $data['description'] ?? $asset->description,
                'settings' => array_merge($asset->settings, $data['settings'] ?? [])
            ];

            // Handle file update if provided
            if (isset($data['file'])) {
                $oldPath = $asset->path;
                $oldThumbnails = $asset->thumbnails;

                $updateData['path'] = $this->uploadFile($asset->team, $data['file']);
                $updateData['type'] = $data['file']->getClientMimeType();
                $updateData['size'] = $data['file']->getSize();
                $updateData['metadata'] = $this->extractMetadata($data['file']);
                $updateData['version'] = $asset->version + 1;

                if ($this->isImage($data['file'])) {
                    $updateData['thumbnails'] = $this->createThumbnails($asset->team, $data['file']);
                }

                // Create version record
                $this->createVersionRecord($asset);

                // Clean up old files
                Storage::delete($oldPath);
                foreach ($oldThumbnails as $thumbnail) {
                    Storage::delete($thumbnail);
                }
            }

            $asset->update($updateData);

            // Update tags if provided
            if (isset($data['tags'])) {
                $this->attachTags($asset, $data['tags']);
            }

            DB::commit();
            Cache::tags(["team:{$asset->team_id}:assets"])->flush();

            return $asset;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteAsset(BrandAsset $asset): void
    {
        DB::beginTransaction();

        try {
            // Delete file and thumbnails
            Storage::delete($asset->path);
            foreach ($asset->thumbnails as $thumbnail) {
                Storage::delete($thumbnail);
            }

            // Delete versions
            foreach ($asset->versions as $version) {
                Storage::delete($version->path);
                foreach ($version->thumbnails as $thumbnail) {
                    Storage::delete($thumbnail);
                }
            }

            // Delete database records
            $asset->versions()->delete();
            $asset->delete();

            DB::commit();
            Cache::tags(["team:{$asset->team_id}:assets"])->flush();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateSettings(Team $team, array $settings): array
    {
        $this->validateSettings($settings);

        $teamSettings = $team->settings;
        $teamSettings['brand_assets'] = $settings;
        
        $team->update(['settings' => $teamSettings]);
        
        Cache::forget("team:{$team->id}:asset_settings");

        return $settings;
    }

    public function createAssetVersion(BrandAsset $asset, array $data): array
    {
        DB::beginTransaction();

        try {
            // Create version record
            $version = $this->createVersionRecord($asset);

            // Update asset with new data
            $asset = $this->updateAsset($asset, $data);

            DB::commit();

            return [
                'version' => $version,
                'asset' => $asset
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getAssetVersions(BrandAsset $asset): Collection
    {
        return $asset->versions()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function restoreAssetVersion(BrandAsset $asset, string $versionId): BrandAsset
    {
        DB::beginTransaction();

        try {
            $version = $asset->versions()->findOrFail($versionId);

            // Create new version from current state
            $this->createVersionRecord($asset);

            // Restore version data
            $asset->update([
                'path' => $version->path,
                'thumbnails' => $version->thumbnails,
                'metadata' => $version->metadata,
                'version' => $asset->version + 1
            ]);

            DB::commit();
            Cache::tags(["team:{$asset->team_id}:assets"])->flush();

            return $asset;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function searchAssets(Team $team, string $query): Collection
    {
        return BrandAsset::where('team_id', $team->id)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhereHas('tags', function ($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%");
                    });
            })
            ->with(['versions', 'tags'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function getAssetUsage(BrandAsset $asset): array
    {
        return [
            'campaigns' => DB::table('campaign_assets')
                ->where('asset_id', $asset->id)
                ->count(),
            'social_posts' => DB::table('social_post_assets')
                ->where('asset_id', $asset->id)
                ->count(),
            'email_templates' => DB::table('email_template_assets')
                ->where('asset_id', $asset->id)
                ->count()
        ];
    }

    private function uploadFile(Team $team, UploadedFile $file): string
    {
        $settings = $this->getAssetSettings($team);
        
        // Validate file size
        if ($file->getSize() > $settings['max_file_size']) {
            throw new \Exception('File size exceeds maximum allowed size');
        }

        // Validate file type
        if (!in_array($file->getClientMimeType(), $settings['allowed_types'])) {
            throw new \Exception('File type not allowed');
        }

        // Generate unique filename
        $filename = sprintf(
            '%s_%s.%s',
            uniqid('asset_', true),
            hash('sha256', $file->getClientOriginalName()),
            $file->getClientOriginalExtension()
        );

        // Store file
        return $file->storeAs(
            "team_{$team->id}/assets",
            $filename,
            'assets'
        );
    }

    private function createThumbnails(Team $team, UploadedFile $file): array
    {
        $thumbnails = [];
        $image = Image::make($file);

        foreach (self::THUMBNAIL_SIZES as $size => $dimensions) {
            $thumbnail = $image->fit(
                $dimensions['width'],
                $dimensions['height']
            );

            $filename = sprintf(
                '%s_%s_%s.%s',
                uniqid('thumb_', true),
                $size,
                hash('sha256', $file->getClientOriginalName()),
                $file->getClientOriginalExtension()
            );

            $path = "team_{$team->id}/thumbnails/{$filename}";
            Storage::disk('assets')->put($path, $thumbnail->encode());

            $thumbnails[$size] = $path;
        }

        return $thumbnails;
    }

    private function extractMetadata(UploadedFile $file): array
    {
        $metadata = [
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize()
        ];

        if ($this->isImage($file)) {
            $image = Image::make($file);
            $metadata['dimensions'] = [
                'width' => $image->width(),
                'height' => $image->height()
            ];
            $metadata['format'] = $image->format();
        }

        return $metadata;
    }

    private function isImage(UploadedFile $file): bool
    {
        return str_starts_with($file->getClientMimeType(), 'image/');
    }

    private function attachTags(BrandAsset $asset, array $tags): void
    {
        $asset->tags()->sync($tags);
    }

    private function createVersionRecord(BrandAsset $asset): object
    {
        return DB::table('brand_asset_versions')->insert([
            'asset_id' => $asset->id,
            'version' => $asset->version,
            'path' => $asset->path,
            'thumbnails' => json_encode($asset->thumbnails),
            'metadata' => json_encode($asset->metadata),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    private function validateSettings(array $settings): void
    {
        $requiredKeys = [
            'max_file_size',
            'allowed_types',
            'storage_quota',
            'thumbnail_sizes',
            'version_retention'
        ];

        foreach ($requiredKeys as $key) {
            if (!isset($settings[$key])) {
                throw new \Exception("Missing required setting: {$key}");
            }
        }

        if (!is_numeric($settings['max_file_size']) || $settings['max_file_size'] < 1) {
            throw new \Exception('Invalid max file size');
        }

        if (!is_array($settings['allowed_types']) || empty($settings['allowed_types'])) {
            throw new \Exception('At least one allowed file type must be specified');
        }

        if (!is_numeric($settings['storage_quota']) || $settings['storage_quota'] < 1) {
            throw new \Exception('Invalid storage quota');
        }

        if (!is_numeric($settings['version_retention']) || $settings['version_retention'] < 1) {
            throw new \Exception('Invalid version retention period');
        }
    }

    private function getAssetSettings(Team $team): array
    {
        return Cache::remember("team:{$team->id}:asset_settings", self::CACHE_TTL, function () use ($team) {
            $settings = $team->settings;
            return $settings['brand_assets'] ?? $this->getDefaultAssetSettings();
        });
    }

    private function getDefaultAssetSettings(): array
    {
        return [
            'max_file_size' => 10 * 1024 * 1024, // 10MB
            'allowed_types' => [
                'image/jpeg',
                'image/png',
                'image/gif',
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ],
            'storage_quota' => 1024 * 1024 * 1024, // 1GB
            'thumbnail_sizes' => self::THUMBNAIL_SIZES,
            'version_retention' => 30 // days
        ];
    }
}
