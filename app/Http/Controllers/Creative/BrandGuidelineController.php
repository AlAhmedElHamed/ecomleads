<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Models\BrandAsset;
use App\Models\BrandGuideline;
use App\Services\Creative\BrandGuidelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BrandGuidelineController extends Controller
{
    public function __construct(
        protected BrandGuidelineService $brandGuidelineService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $guidelines = BrandGuideline::query()
            ->where('team_id', $request->user()->current_team_id)
            ->with(['creator:id,name', 'assets.asset'])
            ->get();

        return response()->json($guidelines);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'colors' => 'array',
            'colors.*.name' => 'required|string',
            'colors.*.value' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'typography' => 'array',
            'typography.primary_font' => 'required|string',
            'typography.secondary_font' => 'required|string',
            'typography.heading_sizes' => 'required|array',
            'typography.body_sizes' => 'required|array',
            'logo_usage' => 'array',
            'voice_tone' => 'array',
            'imagery_style' => 'array',
            'spacing_rules' => 'array',
            'is_default' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $guideline = $this->brandGuidelineService->create([
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Brand guideline created successfully',
                'guideline' => $guideline->load(['creator:id,name', 'assets.asset']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(BrandGuideline $guideline): JsonResponse
    {
        return response()->json(
            $guideline->load(['creator:id,name', 'assets.asset'])
        );
    }

    public function update(Request $request, BrandGuideline $guideline): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'colors' => 'array',
            'colors.*.name' => 'required|string',
            'colors.*.value' => ['required', 'string', 'regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/'],
            'typography' => 'array',
            'typography.primary_font' => 'required_with:typography|string',
            'typography.secondary_font' => 'required_with:typography|string',
            'typography.heading_sizes' => 'required_with:typography|array',
            'typography.body_sizes' => 'required_with:typography|array',
            'logo_usage' => 'array',
            'voice_tone' => 'array',
            'imagery_style' => 'array',
            'spacing_rules' => 'array',
            'is_default' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $guideline = $this->brandGuidelineService->update($guideline, $request->all());

            return response()->json([
                'message' => 'Brand guideline updated successfully',
                'guideline' => $guideline->load(['creator:id,name', 'assets.asset']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(BrandGuideline $guideline): JsonResponse
    {
        try {
            $this->brandGuidelineService->delete($guideline);
            return response()->json(['message' => 'Brand guideline deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addAsset(Request $request, BrandGuideline $guideline): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:logo,icon,pattern,font,color_palette,image',
            'category' => 'required|string|in:primary,secondary,alternative',
            'usage_guidelines' => 'array',
            'file' => 'required_without:asset_id|file|max:10240',
            'asset_id' => 'required_without:file|exists:assets,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $brandAsset = $this->brandGuidelineService->addAsset($guideline, [
                ...$request->all(),
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Brand asset added successfully',
                'brand_asset' => $brandAsset->load(['asset', 'creator:id,name']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateAsset(Request $request, BrandAsset $brandAsset): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'type' => 'string|in:logo,icon,pattern,font,color_palette,image',
            'category' => 'string|in:primary,secondary,alternative',
            'usage_guidelines' => 'array',
            'file' => 'file|max:10240',
            'asset_id' => 'exists:assets,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $brandAsset = $this->brandGuidelineService->updateAsset($brandAsset, [
                ...$request->all(),
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Brand asset updated successfully',
                'brand_asset' => $brandAsset->load(['asset', 'creator:id,name']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function removeAsset(BrandAsset $brandAsset): JsonResponse
    {
        try {
            $this->brandGuidelineService->removeAsset($brandAsset);
            return response()->json(['message' => 'Brand asset removed successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
