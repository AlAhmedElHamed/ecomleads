<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BrandAsset;
use App\Models\Team;
use App\Services\Brand\AssetManagementService;
use App\Http\Requests\Brand\StoreBrandAssetRequest;
use App\Http\Requests\Brand\UpdateBrandAssetRequest;
use App\Http\Requests\Brand\UpdateAssetSettingsRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BrandAssetController extends Controller
{
    private AssetManagementService $assetService;

    public function __construct(AssetManagementService $assetService)
    {
        $this->assetService = $assetService;
        $this->middleware(['auth', 'verified', 'team']);
    }

    public function index(): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $assets = $this->assetService->getTeamAssets($team);

            return response()->json([
                'message' => 'Assets retrieved successfully',
                'assets' => $assets
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve assets',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreBrandAssetRequest $request): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $asset = $this->assetService->storeAsset($team, $request->validated());

            return response()->json([
                'message' => 'Asset stored successfully',
                'asset' => $asset
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to store asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(BrandAsset $asset): JsonResponse
    {
        try {
            $this->authorize('view', $asset);
            
            $assetDetails = $this->assetService->getAssetDetails($asset);

            return response()->json([
                'message' => 'Asset details retrieved successfully',
                'asset' => $assetDetails
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve asset details',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateBrandAssetRequest $request, BrandAsset $asset): JsonResponse
    {
        try {
            $this->authorize('update', $asset);
            
            $updatedAsset = $this->assetService->updateAsset($asset, $request->validated());

            return response()->json([
                'message' => 'Asset updated successfully',
                'asset' => $updatedAsset
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(BrandAsset $asset): JsonResponse
    {
        try {
            $this->authorize('delete', $asset);
            
            $this->assetService->deleteAsset($asset);

            return response()->json([
                'message' => 'Asset deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete asset',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateSettings(UpdateAssetSettingsRequest $request): JsonResponse
    {
        try {
            $team = Auth::user()->currentTeam;
            $settings = $this->assetService->updateSettings($team, $request->validated());

            return response()->json([
                'message' => 'Asset settings updated successfully',
                'settings' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update asset settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createVersion(StoreBrandAssetRequest $request, BrandAsset $asset): JsonResponse
    {
        try {
            $this->authorize('createVersion', $asset);
            
            $version = $this->assetService->createAssetVersion($asset, $request->validated());

            return response()->json([
                'message' => 'Asset version created successfully',
                'version' => $version
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create asset version',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getVersions(BrandAsset $asset): JsonResponse
    {
        try {
            $this->authorize('view', $asset);
            
            $versions = $this->assetService->getAssetVersions($asset);

            return response()->json([
                'message' => 'Asset versions retrieved successfully',
                'versions' => $versions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve asset versions',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function restore(BrandAsset $asset, string $versionId): JsonResponse
    {
        try {
            $this->authorize('restore', $asset);
            
            $restoredAsset = $this->assetService->restoreAssetVersion($asset, $versionId);

            return response()->json([
                'message' => 'Asset version restored successfully',
                'asset' => $restoredAsset
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to restore asset version',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function search(Team $team, string $query): JsonResponse
    {
        try {
            $this->authorize('viewAny', [BrandAsset::class, $team]);
            
            $results = $this->assetService->searchAssets($team, $query);

            return response()->json([
                'message' => 'Search completed successfully',
                'results' => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to search assets',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsage(BrandAsset $asset): JsonResponse
    {
        try {
            $this->authorize('view', $asset);
            
            $usage = $this->assetService->getAssetUsage($asset);

            return response()->json([
                'message' => 'Asset usage retrieved successfully',
                'usage' => $usage
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve asset usage',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
