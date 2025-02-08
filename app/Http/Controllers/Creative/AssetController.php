<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetFolder;
use App\Services\Creative\AssetStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function __construct(
        protected AssetStorageService $assetStorage
    ) {}

    public function index(Request $request): JsonResponse
    {
        $assets = Asset::query()
            ->where('team_id', $request->user()->current_team_id)
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->folder_id, fn($q) => $q->where('folder_id', $request->folder_id))
            ->with(['creator:id,name', 'folder'])
            ->paginate();

        return response()->json($assets);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:102400', // 100MB max
            'name' => 'string|max:255',
            'folder_id' => [
                'nullable',
                Rule::exists('asset_folders', 'id')->where(function ($query) use ($request) {
                    $query->where('team_id', $request->user()->current_team_id);
                }),
            ],
            'assetable_type' => 'nullable|string',
            'assetable_id' => 'required_with:assetable_type|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $asset = $this->assetStorage->store($request->file('file'), [
                'name' => $request->name,
                'folder_id' => $request->folder_id,
                'assetable_type' => $request->assetable_type,
                'assetable_id' => $request->assetable_id,
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Asset uploaded successfully',
                'asset' => $asset->load(['creator:id,name', 'folder']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(Asset $asset): JsonResponse
    {
        return response()->json(
            $asset->load(['creator:id,name', 'folder'])
        );
    }

    public function destroy(Asset $asset): JsonResponse
    {
        try {
            $this->assetStorage->delete($asset);
            return response()->json(['message' => 'Asset deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function move(Request $request, Asset $asset): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'folder_id' => [
                'nullable',
                Rule::exists('asset_folders', 'id')->where(function ($query) use ($request) {
                    $query->where('team_id', $request->user()->current_team_id);
                }),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $folder = $request->folder_id ? AssetFolder::find($request->folder_id) : null;
            $asset = $this->assetStorage->moveAsset($asset, $folder);

            return response()->json([
                'message' => 'Asset moved successfully',
                'asset' => $asset->load(['creator:id,name', 'folder']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function folders(Request $request): JsonResponse
    {
        $folders = AssetFolder::query()
            ->where('team_id', $request->user()->current_team_id)
            ->when($request->parent_id, fn($q) => $q->where('parent_id', $request->parent_id))
            ->with(['creator:id,name', 'parent', 'children'])
            ->withCount('assets')
            ->paginate();

        return response()->json($folders);
    }

    public function createFolder(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => [
                'nullable',
                Rule::exists('asset_folders', 'id')->where(function ($query) use ($request) {
                    $query->where('team_id', $request->user()->current_team_id);
                }),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $folder = $this->assetStorage->createFolder([
                'name' => $request->name,
                'description' => $request->description,
                'parent_id' => $request->parent_id,
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Folder created successfully',
                'folder' => $folder->load(['creator:id,name', 'parent']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function moveFolder(Request $request, AssetFolder $folder): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'parent_id' => [
                'nullable',
                Rule::exists('asset_folders', 'id')->where(function ($query) use ($request) {
                    $query->where('team_id', $request->user()->current_team_id);
                }),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $parent = $request->parent_id ? AssetFolder::find($request->parent_id) : null;
            $folder = $this->assetStorage->moveFolder($folder, $parent);

            return response()->json([
                'message' => 'Folder moved successfully',
                'folder' => $folder->load(['creator:id,name', 'parent']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteFolder(Request $request, AssetFolder $folder): JsonResponse
    {
        $force = $request->boolean('force', false);

        try {
            $this->assetStorage->deleteFolder($folder, $force);
            return response()->json(['message' => 'Folder deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
