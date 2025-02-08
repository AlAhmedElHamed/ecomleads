<?php

namespace App\Services\Creative;

use App\Models\Asset;
use App\Models\AssetFolder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssetStorageService
{
    public function __construct(
        protected string $defaultDisk = 'assets'
    ) {}

    public function store(UploadedFile $file, array $data): Asset
    {
        $path = $this->generatePath($file, $data);
        $file->storeAs(dirname($path), basename($path), $this->defaultDisk);

        return Asset::create([
            'name' => $data['name'] ?? $file->getClientOriginalName(),
            'type' => $this->determineType($file),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
            'disk' => $this->defaultDisk,
            'metadata' => $this->extractMetadata($file),
            'assetable_type' => $data['assetable_type'] ?? null,
            'assetable_id' => $data['assetable_id'] ?? null,
            'team_id' => $data['team_id'],
            'created_by' => $data['created_by'],
            'folder_id' => $data['folder_id'] ?? null,
        ]);
    }

    public function createFolder(array $data): AssetFolder
    {
        return AssetFolder::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'team_id' => $data['team_id'],
            'created_by' => $data['created_by'],
        ]);
    }

    public function moveAsset(Asset $asset, ?AssetFolder $folder = null): Asset
    {
        $oldPath = $asset->path;
        $newPath = $this->generatePath(null, [
            'name' => $asset->name,
            'folder_id' => $folder?->id,
            'team_id' => $asset->team_id,
        ]);

        if ($oldPath !== $newPath) {
            Storage::disk($asset->disk)->move($oldPath, $newPath);
            $asset->update([
                'path' => $newPath,
                'folder_id' => $folder?->id,
            ]);
        }

        return $asset;
    }

    public function moveFolder(AssetFolder $folder, ?AssetFolder $parent = null): AssetFolder
    {
        $folder->update(['parent_id' => $parent?->id]);
        
        // Move all assets in the folder to maintain path consistency
        foreach ($folder->assets as $asset) {
            $this->moveAsset($asset, $folder);
        }

        // Recursively move all subfolders
        foreach ($folder->children as $child) {
            $this->moveFolder($child, $folder);
        }

        return $folder;
    }

    public function delete(Asset $asset): bool
    {
        Storage::disk($asset->disk)->delete($asset->path);
        return $asset->delete();
    }

    public function deleteFolder(AssetFolder $folder, bool $force = false): bool
    {
        if (!$force && ($folder->assets()->count() > 0 || $folder->children()->count() > 0)) {
            throw new \RuntimeException('Folder is not empty');
        }

        // Delete all assets in the folder
        foreach ($folder->assets as $asset) {
            $this->delete($asset);
        }

        // Recursively delete all subfolders
        foreach ($folder->children as $child) {
            $this->deleteFolder($child, true);
        }

        return $folder->delete();
    }

    protected function generatePath(?UploadedFile $file = null, array $data = []): string
    {
        $parts = ['teams', $data['team_id']];

        if (!empty($data['folder_id'])) {
            $folder = AssetFolder::find($data['folder_id']);
            if ($folder) {
                $parts[] = $folder->path;
            }
        }

        $filename = $data['name'] ?? ($file ? $file->getClientOriginalName() : null);
        if ($filename) {
            $extension = $file ? $file->getClientOriginalExtension() : pathinfo($filename, PATHINFO_EXTENSION);
            $basename = Str::slug(pathinfo($filename, PATHINFO_FILENAME));
            $parts[] = $basename . '_' . Str::random(8) . '.' . $extension;
        }

        return implode('/', $parts);
    }

    protected function determineType(UploadedFile $file): string
    {
        $mime = $file->getMimeType();
        
        if (str_starts_with($mime, 'image/')) {
            return 'image';
        }
        
        if (str_starts_with($mime, 'video/')) {
            return 'video';
        }
        
        if (str_starts_with($mime, 'audio/')) {
            return 'audio';
        }
        
        return 'other';
    }

    protected function extractMetadata(UploadedFile $file): array
    {
        $metadata = [
            'original_name' => $file->getClientOriginalName(),
            'extension' => $file->getClientOriginalExtension(),
        ];

        if (str_starts_with($file->getMimeType(), 'image/')) {
            if ($dimensions = getimagesize($file->path())) {
                $metadata['width'] = $dimensions[0];
                $metadata['height'] = $dimensions[1];
            }
        }

        return $metadata;
    }
}
