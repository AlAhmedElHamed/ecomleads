<?php

namespace App\Http\Controllers\Creative;

use App\Http\Controllers\Controller;
use App\Services\Creative\VideoEditorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VideoEditorController extends Controller
{
    public function __construct(
        protected VideoEditorService $videoEditorService
    ) {}

    public function create(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'source' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/webm',
            'duration' => 'numeric|min:1|max:300',
            'dimensions' => 'array',
            'dimensions.width' => 'required_with:dimensions|integer|min:100|max:1920',
            'dimensions.height' => 'required_with:dimensions|integer|min:100|max:1920',
            'watermark' => 'array',
            'watermark.path' => 'required_with:watermark|string',
            'watermark.position' => 'string|in:top-left,top-right,bottom-left,bottom-right',
            'watermark.x' => 'integer',
            'watermark.y' => 'integer',
            'bitrate' => 'integer|min:500|max:8000'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $filename = $this->videoEditorService->createVideo($request->all());
            return response()->json([
                'success' => true,
                'filename' => $filename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $filename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function trim(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start' => 'required|numeric|min:0',
            'duration' => 'required|numeric|min:1|max:300'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->videoEditorService->trim($filename, $request->start, $request->duration);
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function resize(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'width' => 'required|integer|min:100|max:1920',
            'height' => 'required|integer|min:100|max:1920'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->videoEditorService->resize($filename, $request->width, $request->height);
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addWatermark(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'watermark_path' => 'required|string',
            'position' => 'string|in:top-left,top-right,bottom-left,bottom-right',
            'x' => 'integer',
            'y' => 'integer'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->videoEditorService->addWatermark(
                $filename,
                $request->watermark_path,
                $request->except('watermark_path')
            );
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addText(Request $request, string $filename): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string',
            'size' => 'integer|min:8|max:72',
            'color' => 'string',
            'x' => 'integer',
            'y' => 'integer',
            'font' => 'string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->videoEditorService->addText(
                $filename,
                $request->text,
                $request->except('text')
            );
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function concat(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'filenames' => 'required|array|min:2',
            'filenames.*' => 'string'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $newFilename = $this->videoEditorService->concat($request->filenames);
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $newFilename)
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
            $newFilename = $this->videoEditorService->resizeForPlatform(
                $filename,
                $request->platform,
                $request->adFormat
            );
            return response()->json([
                'success' => true,
                'filename' => $newFilename,
                'url' => Storage::disk('public')->url('creatives/videos/' . $newFilename)
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
