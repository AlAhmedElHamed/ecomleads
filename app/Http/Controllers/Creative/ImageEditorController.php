<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Services\Creative\ImageEditorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ImageEditorController extends Controller
{
    public function __construct(
        protected ImageEditorService $imageEditorService
    ) {}

    public function create(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'width' => 'integer|min:50|max:4096',
            'height' => 'integer|min:50|max:4096',
            'background' => 'string|regex:/^#[a-fA-F0-9]{6}$/',
            'elements' => 'array',
            'elements.*.type' => 'required|string|in:text,image,shape',
            'format' => 'string|in:jpg,png,gif,webp',
            'quality' => 'integer|min:1|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $filename = $this->imageEditorService->createImage($request->all());
            return response()->json([
                'success' => true,
                'filename' => $filename,
                'url' => Storage::disk('public')->url('creatives/images/' . $filename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function edit(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'operations' => 'required|array',
            'operations.*.type' => 'required|string|in:resize,crop,rotate,flip,adjust,filter',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->imageEditorService->editImage($filename, $request->operations);
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/images/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function applyFilter(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'filter' => 'required|string',
            'params' => 'array'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->imageEditorService->applyFilter(
                $filename,
                $request->filter,
                $request->params ?? []
            );
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/images/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function resizeForPlatform(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'platform' => 'required|string|in:facebook,instagram,linkedin,twitter',
            'adFormat' => 'required|string|in:feed,story'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->imageEditorService->resizeForPlatform(
                $filename,
                $request->platform,
                $request->adFormat
            );
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/images/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
