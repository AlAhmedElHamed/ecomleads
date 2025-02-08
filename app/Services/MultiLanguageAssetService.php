<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Language;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MultiLanguageAssetService
{
    private const CACHE_TTL = 3600; // 1 hour
    private const SUPPORTED_FILE_TYPES = [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'],
        'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'],
        'video' => ['mp4', 'webm', 'mov'],
        'audio' => ['mp3', 'wav', 'ogg'],
    ];

    public function createAsset(array $data, array $translations = []): Asset
    {
        $asset = Asset::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'category' => $data['category'] ?? null,
            'tags' => $data['tags'] ?? [],
            'metadata' => $data['metadata'] ?? [],
            'default_language' => $data['default_language'],
            'status' => $data['status'] ?? 'active',
        ]);

        foreach ($translations as $language => $translation) {
            $this->addTranslation($asset, $language, $translation);
        }

        $this->clearAssetCache($asset);
        return $asset;
    }

    public function updateAsset(Asset $asset, array $data, array $translations = []): Asset
    {
        $asset->update([
            'name' => $data['name'] ?? $asset->name,
            'type' => $data['type'] ?? $asset->type,
            'category' => $data['category'] ?? $asset->category,
            'tags' => $data['tags'] ?? $asset->tags,
            'metadata' => array_merge($asset->metadata ?? [], $data['metadata'] ?? []),
            'default_language' => $data['default_language'] ?? $asset->default_language,
            'status' => $data['status'] ?? $asset->status,
        ]);

        foreach ($translations as $language => $translation) {
            $this->updateTranslation($asset, $language, $translation);
        }

        $this->clearAssetCache($asset);
        return $asset;
    }

    public function addTranslation(Asset $asset, string $language, array $data): void
    {
        $path = $this->storeFile($data['file'], $asset->type, $language);

        $asset->translations()->updateOrCreate(
            ['language' => $language],
            [
                'file_path' => $path,
                'title' => $data['title'] ?? null,
                'description' => $data['description'] ?? null,
                'metadata' => $data['metadata'] ?? [],
                'status' => $data['status'] ?? 'active',
            ]
        );

        $this->clearAssetCache($asset);
    }

    public function updateTranslation(Asset $asset, string $language, array $data): void
    {
        $translation = $asset->translations()->where('language', $language)->first();

        if (!$translation) {
            $this->addTranslation($asset, $language, $data);
            return;
        }

        $updateData = [];

        if (isset($data['file'])) {
            // Delete old file
            Storage::delete($translation->file_path);
            // Store new file
            $updateData['file_path'] = $this->storeFile($data['file'], $asset->type, $language);
        }

        if (isset($data['title'])) {
            $updateData['title'] = $data['title'];
        }

        if (isset($data['description'])) {
            $updateData['description'] = $data['description'];
        }

        if (isset($data['metadata'])) {
            $updateData['metadata'] = array_merge($translation->metadata ?? [], $data['metadata']);
        }

        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
        }

        $translation->update($updateData);
        $this->clearAssetCache($asset);
    }

    public function getAssetTranslation(Asset $asset, string $language): ?array
    {
        $cacheKey = "asset_translation:{$asset->id}:{$language}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($asset, $language) {
            $translation = $asset->translations()->where('language', $language)->first();

            if (!$translation) {
                // Fallback to default language
                $translation = $asset->translations()
                    ->where('language', $asset->default_language)
                    ->first();
            }

            if (!$translation) {
                return null;
            }

            return [
                'file_url' => Storage::url($translation->file_path),
                'title' => $translation->title,
                'description' => $translation->description,
                'metadata' => $translation->metadata,
                'language' => $translation->language,
                'is_fallback' => $translation->language !== $language,
            ];
        });
    }

    public function deleteAssetTranslation(Asset $asset, string $language): void
    {
        $translation = $asset->translations()->where('language', $language)->first();

        if ($translation) {
            Storage::delete($translation->file_path);
            $translation->delete();
        }

        $this->clearAssetCache($asset);
    }

    public function searchAssets(array $criteria = []): Collection
    {
        $query = Asset::query();

        if (isset($criteria['type'])) {
            $query->where('type', $criteria['type']);
        }

        if (isset($criteria['category'])) {
            $query->where('category', $criteria['category']);
        }

        if (isset($criteria['tags'])) {
            $query->whereJsonContains('tags', $criteria['tags']);
        }

        if (isset($criteria['language'])) {
            $query->whereHas('translations', function ($q) use ($criteria) {
                $q->where('language', $criteria['language']);
            });
        }

        if (isset($criteria['status'])) {
            $query->where('status', $criteria['status']);
        }

        if (isset($criteria['search'])) {
            $search = $criteria['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('translations', function ($sq) use ($search) {
                        $sq->where('title', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
            });
        }

        return $query->with('translations')->get();
    }

    public function validateFileType(string $extension, string $type): bool
    {
        return in_array(strtolower($extension), self::SUPPORTED_FILE_TYPES[$type] ?? []);
    }

    public function getAssetStats(): array
    {
        return Cache::remember('asset_stats', self::CACHE_TTL, function () {
            return [
                'total_assets' => Asset::count(),
                'by_type' => Asset::groupBy('type')->selectRaw('type, count(*) as count')->pluck('count', 'type'),
                'by_language' => Asset::join('asset_translations', 'assets.id', '=', 'asset_translations.asset_id')
                    ->groupBy('language')
                    ->selectRaw('language, count(*) as count')
                    ->pluck('count', 'language'),
                'by_status' => Asset::groupBy('status')->selectRaw('status, count(*) as count')->pluck('count', 'status'),
            ];
        });
    }

    private function storeFile($file, string $type, string $language): string
    {
        $extension = $file->getClientOriginalExtension();
        
        if (!$this->validateFileType($extension, $type)) {
            throw new \InvalidArgumentException("Invalid file type for {$type}");
        }

        $path = "assets/{$type}/{$language}";
        $filename = Str::random(40) . '.' . $extension;
        
        return $file->storeAs($path, $filename, 'public');
    }

    private function clearAssetCache(Asset $asset): void
    {
        Cache::forget("asset_translation:{$asset->id}");
        Cache::forget('asset_stats');
    }
}
