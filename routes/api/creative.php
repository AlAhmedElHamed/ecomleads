<?php

use App\Http\Controllers\Creative\ImageEditorController;
use App\Http\Controllers\Creative\VideoEditorController;
use App\Http\Controllers\Creative\TemplateController;
use App\Http\Controllers\Creative\AssetController;
use App\Http\Controllers\Creative\BrandGuidelineController;
use App\Http\Controllers\Creative\AssetLocalizationController;
use App\Http\Controllers\Creative\CreativeOptimizationController;
use App\Http\Controllers\Creative\PlatformPreviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('creative')->group(function () {
    Route::prefix('images')->group(function () {
        Route::post('/', [ImageEditorController::class, 'create']);
        Route::post('/{filename}/edit', [ImageEditorController::class, 'edit']);
        Route::post('/{filename}/filter', [ImageEditorController::class, 'applyFilter']);
        Route::post('/{filename}/resize-platform', [ImageEditorController::class, 'resizeForPlatform']);
    });

    Route::prefix('videos')->group(function () {
        Route::post('/', [VideoEditorController::class, 'create']);
        Route::post('/{filename}/trim', [VideoEditorController::class, 'trim']);
        Route::post('/{filename}/resize', [VideoEditorController::class, 'resize']);
        Route::post('/{filename}/watermark', [VideoEditorController::class, 'addWatermark']);
        Route::post('/{filename}/text', [VideoEditorController::class, 'addText']);
        Route::post('/concat', [VideoEditorController::class, 'concat']);
        Route::post('/{filename}/resize-platform', [VideoEditorController::class, 'resizeForPlatform']);
    });

    Route::prefix('templates')->group(function () {
        Route::get('/', [TemplateController::class, 'index']);
        Route::post('/', [TemplateController::class, 'store']);
        Route::get('/{template}', [TemplateController::class, 'show']);
        Route::put('/{template}', [TemplateController::class, 'update']);
        Route::delete('/{template}', [TemplateController::class, 'destroy']);
        Route::post('/{template}/instance', [TemplateController::class, 'createInstance']);
        Route::post('/{template}/duplicate', [TemplateController::class, 'duplicate']);
    });

    Route::prefix('assets')->group(function () {
        Route::get('/', [AssetController::class, 'index']);
        Route::post('/', [AssetController::class, 'store']);
        Route::get('/{asset}', [AssetController::class, 'show']);
        Route::delete('/{asset}', [AssetController::class, 'destroy']);
        Route::post('/{asset}/move', [AssetController::class, 'move']);
        
        Route::get('/folders', [AssetController::class, 'folders']);
        Route::post('/folders', [AssetController::class, 'createFolder']);
        Route::post('/folders/{folder}/move', [AssetController::class, 'moveFolder']);
        Route::delete('/folders/{folder}', [AssetController::class, 'deleteFolder']);

        // Asset localization routes
        Route::get('/{asset}/localizations', [AssetLocalizationController::class, 'index']);
        Route::post('/{asset}/localizations', [AssetLocalizationController::class, 'store']);
        Route::get('/{asset}/localizations/{localization}', [AssetLocalizationController::class, 'show']);
        Route::put('/{asset}/localizations/{localization}', [AssetLocalizationController::class, 'update']);
        Route::delete('/{asset}/localizations/{localization}', [AssetLocalizationController::class, 'destroy']);
    });

    Route::prefix('brand-guidelines')->group(function () {
        Route::get('/', [BrandGuidelineController::class, 'index']);
        Route::post('/', [BrandGuidelineController::class, 'store']);
        Route::get('/{guideline}', [BrandGuidelineController::class, 'show']);
        Route::put('/{guideline}', [BrandGuidelineController::class, 'update']);
        Route::delete('/{guideline}', [BrandGuidelineController::class, 'destroy']);
        
        Route::post('/{guideline}/assets', [BrandGuidelineController::class, 'addAsset']);
        Route::put('/assets/{brandAsset}', [BrandGuidelineController::class, 'updateAsset']);
        Route::delete('/assets/{brandAsset}', [BrandGuidelineController::class, 'removeAsset']);
    });

    Route::prefix('optimizations')->group(function () {
        Route::get('/', [CreativeOptimizationController::class, 'index']);
        Route::post('/', [CreativeOptimizationController::class, 'store']);
        Route::get('/{optimization}', [CreativeOptimizationController::class, 'show']);
        Route::put('/{optimization}', [CreativeOptimizationController::class, 'update']);
        Route::delete('/{optimization}', [CreativeOptimizationController::class, 'destroy']);

        Route::post('/{optimization}/variants', [CreativeOptimizationController::class, 'addVariant']);
        Route::put('/{optimization}/variants/{variant}', [CreativeOptimizationController::class, 'updateVariant']);
        Route::delete('/{optimization}/variants/{variant}', [CreativeOptimizationController::class, 'deleteVariant']);
        Route::post('/{optimization}/variants/{variant}/metrics', [CreativeOptimizationController::class, 'recordMetric']);
        Route::post('/{optimization}/complete', [CreativeOptimizationController::class, 'complete']);
    });

    Route::prefix('previews')->group(function () {
        Route::post('/variants/{variant}', [PlatformPreviewController::class, 'preview']);
        Route::post('/variants/{variant}/validate', [PlatformPreviewController::class, 'validate']);
        Route::post('/variants/{variant}/adaptations', [PlatformPreviewController::class, 'adaptations']);
    });
});
