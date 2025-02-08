<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Models\CreativeVariant;
use App\Services\Creative\PlatformPreviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlatformPreviewController extends Controller
{
    public function __construct(
        protected PlatformPreviewService $previewService
    ) {}

    public function preview(Request $request, CreativeVariant $variant): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'platforms' => 'required|array',
            'platforms.*' => 'string|in:facebook,instagram,tiktok,linkedin',
            'context' => 'array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $previews = $this->previewService->generatePreviews(
                $variant,
                $request->platforms,
                $request->context ?? []
            );

            return response()->json([
                'previews' => $previews,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function validate(Request $request, CreativeVariant $variant): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'platform' => 'required|string|in:facebook,instagram,tiktok,linkedin',
            'placement' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $validation = $this->previewService->validateForPlatform(
                $variant,
                $request->platform,
                $request->placement
            );

            return response()->json($validation);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function adaptations(Request $request, CreativeVariant $variant): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'platform' => 'required|string|in:facebook,instagram,tiktok,linkedin',
            'placement' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $adaptations = $this->previewService->getRequiredAdaptations(
                $variant,
                $request->platform,
                $request->placement
            );

            return response()->json([
                'adaptations' => $adaptations,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
