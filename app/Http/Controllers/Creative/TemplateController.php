<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Models\CreativeTemplate;
use App\Services\Creative\TemplateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TemplateController extends Controller
{
    public function __construct(
        protected TemplateService $templateService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $templates = CreativeTemplate::query()
            ->where('team_id', $request->user()->current_team_id)
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->platform, fn($q) => $q->where('platform', $request->platform))
            ->when($request->ad_format, fn($q) => $q->where('ad_format', $request->ad_format))
            ->with(['creator:id,name', 'versions' => fn($q) => $q->latest()])
            ->paginate();

        return response()->json($templates);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|string|in:image,video',
            'platform' => 'nullable|string',
            'ad_format' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'settings' => 'nullable|array',
            'variables' => 'nullable|array',
            'content' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $template = $this->templateService->createTemplate([
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Template created successfully',
                'template' => $template->load(['creator:id,name', 'versions']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(CreativeTemplate $template): JsonResponse
    {
        return response()->json(
            $template->load(['creator:id,name', 'versions.creator:id,name'])
        );
    }

    public function update(Request $request, CreativeTemplate $template): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'platform' => 'nullable|string',
            'ad_format' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'settings' => 'nullable|array',
            'variables' => 'nullable|array',
            'content' => 'array',
            'changes' => 'array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $template = $this->templateService->updateTemplate($template, [
                ...$request->all(),
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Template updated successfully',
                'template' => $template->load(['creator:id,name', 'versions']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy(CreativeTemplate $template): JsonResponse
    {
        $template->delete();

        return response()->json([
            'message' => 'Template deleted successfully'
        ]);
    }

    public function createInstance(Request $request, CreativeTemplate $template): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'variables' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $instance = $this->templateService->createInstance($template, [
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Instance created successfully',
                'instance' => $instance->load('creator:id,name'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function duplicate(Request $request, CreativeTemplate $template): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newTemplate = $this->templateService->duplicateTemplate($template, [
                ...$request->all(),
                'team_id' => $request->user()->current_team_id,
                'created_by' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Template duplicated successfully',
                'template' => $newTemplate->load(['creator:id,name', 'versions']),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
