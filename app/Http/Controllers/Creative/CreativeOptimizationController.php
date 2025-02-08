<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Models\CreativeOptimization;
use App\Models\CreativeVariant;
use App\Services\Creative\CreativeOptimizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CreativeOptimizationController extends Controller
{
    public function __construct(
        protected CreativeOptimizationService $optimizationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $optimizations = CreativeOptimization::query()
            ->where('team_id', $request->user()->current_team_id)
            ->with(['variants.metrics', 'results'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->type, fn($q) => $q->where('optimization_type', $request->type))
            ->paginate();

        return response()->json($optimizations);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'optimization_type' => 'required|string|in:ab_test,multivariate,dynamic',
            'target_metrics' => 'required|array',
            'target_metrics.*' => 'string|in:ctr,cpc,conversion_rate,engagement',
            'rules' => 'array',
            'schedule' => 'array',
            'schedule.start_date' => 'required|date',
            'schedule.end_date' => 'required|date|after:schedule.start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $optimization = $this->optimizationService->create([
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Creative optimization created successfully',
                'optimization' => $optimization->load(['variants.metrics', 'results']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(CreativeOptimization $optimization): JsonResponse
    {
        return response()->json(
            $optimization->load(['variants.metrics', 'results'])
        );
    }

    public function update(Request $request, CreativeOptimization $optimization): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'status' => 'string|in:draft,active,paused,completed',
            'optimization_type' => 'string|in:ab_test,multivariate,dynamic',
            'target_metrics' => 'array',
            'target_metrics.*' => 'string|in:ctr,cpc,conversion_rate,engagement',
            'rules' => 'array',
            'schedule' => 'array',
            'schedule.start_date' => 'date',
            'schedule.end_date' => 'date|after:schedule.start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $optimization = $this->optimizationService->update($optimization, $request->all());

            return response()->json([
                'message' => 'Creative optimization updated successfully',
                'optimization' => $optimization->load(['variants.metrics', 'results']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(CreativeOptimization $optimization): JsonResponse
    {
        try {
            $this->optimizationService->delete($optimization);
            return response()->json(['message' => 'Creative optimization deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addVariant(Request $request, CreativeOptimization $optimization): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'variant_type' => 'required|string|in:image,video,text,dynamic',
            'content' => 'required|array',
            'variables' => 'array',
            'conditions' => 'array',
            'asset_id' => 'required|exists:assets,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $variant = $this->optimizationService->addVariant($optimization, [
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Variant added successfully',
                'variant' => $variant->load('metrics'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVariant(Request $request, CreativeOptimization $optimization, CreativeVariant $variant): JsonResponse
    {
        if ($variant->creative_optimization_id !== $optimization->id) {
            return response()->json(['error' => 'Variant does not belong to this optimization'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'status' => 'string|in:draft,active,paused,completed',
            'variant_type' => 'string|in:image,video,text,dynamic',
            'content' => 'array',
            'variables' => 'array',
            'conditions' => 'array',
            'asset_id' => 'exists:assets,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $variant = $this->optimizationService->updateVariant($variant, $request->all());

            return response()->json([
                'message' => 'Variant updated successfully',
                'variant' => $variant->load('metrics'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteVariant(CreativeOptimization $optimization, CreativeVariant $variant): JsonResponse
    {
        if ($variant->creative_optimization_id !== $optimization->id) {
            return response()->json(['error' => 'Variant does not belong to this optimization'], 404);
        }

        try {
            $this->optimizationService->deleteVariant($variant);
            return response()->json(['message' => 'Variant deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function recordMetric(Request $request, CreativeOptimization $optimization, CreativeVariant $variant): JsonResponse
    {
        if ($variant->creative_optimization_id !== $optimization->id) {
            return response()->json(['error' => 'Variant does not belong to this optimization'], 404);
        }

        $validator = Validator::make($request->all(), [
            'metric_type' => 'required|string|in:impressions,clicks,conversions,spend',
            'value' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'source' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $metric = $this->optimizationService->recordMetric($variant, [
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Metric recorded successfully',
                'metric' => $metric,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function complete(Request $request, CreativeOptimization $optimization): JsonResponse
    {
        try {
            $insights = $this->optimizationService->generateInsights($optimization);
            
            $result = $this->optimizationService->completeOptimization($optimization, [
                ...$insights,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Optimization completed successfully',
                'result' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
