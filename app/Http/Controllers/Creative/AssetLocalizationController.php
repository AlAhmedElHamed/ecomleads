<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetLocalization;
use App\Services\Creative\AssetLocalizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssetLocalizationController extends Controller
{
    public function __construct(
        protected AssetLocalizationService $localizationService
    ) {}

    public function index(Request $request, Asset $asset): JsonResponse
    {
        $localizations = AssetLocalization::query()
            ->where('asset_id', $asset->id)
            ->with(['localizedAsset', 'creator:id,name'])
            ->when($request->language, fn($q) => $q->where('language', $request->language))
            ->when($request->locale, fn($q) => $q->where('locale', $request->locale))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->paginate();

        return response()->json($localizations);
    }

    public function store(Request $request, Asset $asset): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'language' => 'required|string|size:2',
            'locale' => 'required|string|size:2',
            'status' => 'string|in:active,draft,archived',
            'file' => 'required_without:localized_asset_id|file|max:102400',
            'localized_asset_id' => 'required_without:file|exists:assets,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $localization = $this->localizationService->localize($asset, [
                ...$request->all(),
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Asset localization created successfully',
                'localization' => $localization->load(['localizedAsset', 'creator:id,name']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(Asset $asset, AssetLocalization $localization): JsonResponse
    {
        if ($localization->asset_id !== $asset->id) {
            return response()->json(['error' => 'Localization does not belong to this asset'], 404);
        }

        return response()->json(
            $localization->load(['localizedAsset', 'creator:id,name'])
        );
    }

    public function update(Request $request, Asset $asset, AssetLocalization $localization): JsonResponse
    {
        if ($localization->asset_id !== $asset->id) {
            return response()->json(['error' => 'Localization does not belong to this asset'], 404);
        }

        $validator = Validator::make($request->all(), [
            'language' => 'string|size:2',
            'locale' => 'string|size:2',
            'status' => 'string|in:active,draft,archived',
            'file' => 'file|max:102400',
            'localized_asset_id' => 'exists:assets,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $localization = $this->localizationService->update($localization, [
                ...$request->all(),
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Asset localization updated successfully',
                'localization' => $localization->load(['localizedAsset', 'creator:id,name']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(Asset $asset, AssetLocalization $localization): JsonResponse
    {
        if ($localization->asset_id !== $asset->id) {
            return response()->json(['error' => 'Localization does not belong to this asset'], 404);
        }

        try {
            $this->localizationService->delete($localization);
            return response()->json(['message' => 'Asset localization deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
