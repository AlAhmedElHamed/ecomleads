<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Integration\StoreIntegrationRequest;
use App\Http\Requests\Integration\UpdateIntegrationRequest;
use App\Models\Integration;
use App\Services\Integration\IntegrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class IntegrationController extends Controller
{
    private IntegrationService $integrationService;

    public function __construct(IntegrationService $integrationService)
    {
        $this->integrationService = $integrationService;
    }

    public function index(): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $integrations = $this->integrationService->getIntegrations($team);

        return response()->json([
            'integrations' => $integrations,
            'total' => $integrations->count()
        ]);
    }

    public function store(StoreIntegrationRequest $request): JsonResponse
    {
        $team = Auth::user()->currentTeam;
        $integration = $this->integrationService->createIntegration($team, $request->validated());

        return response()->json($integration, 201);
    }

    public function show(Integration $integration): JsonResponse
    {
        $this->authorize('view', $integration);
        
        return response()->json([
            'integration' => $integration,
            'status' => $this->integrationService->getIntegrationStatus($integration)
        ]);
    }

    public function update(UpdateIntegrationRequest $request, Integration $integration): JsonResponse
    {
        $this->authorize('update', $integration);
        
        $integration = $this->integrationService->updateIntegration($integration, $request->validated());

        return response()->json([
            'message' => 'Integration updated successfully',
            'integration' => $integration
        ]);
    }

    public function destroy(Integration $integration): JsonResponse
    {
        $this->authorize('delete', $integration);
        
        $this->integrationService->deleteIntegration($integration);

        return response()->json(null, 204);
    }

    public function validate(Integration $integration): JsonResponse
    {
        $this->authorize('update', $integration);
        
        $isValid = $this->integrationService->validateIntegration($integration);

        return response()->json([
            'valid' => $isValid,
            'status' => $this->integrationService->getIntegrationStatus($integration)
        ]);
    }

    public function sync(Integration $integration): JsonResponse
    {
        $this->authorize('update', $integration);
        
        $success = $this->integrationService->syncIntegration($integration);

        return response()->json([
            'success' => $success,
            'status' => $this->integrationService->getIntegrationStatus($integration)
        ]);
    }

    public function refreshToken(Integration $integration): JsonResponse
    {
        $this->authorize('update', $integration);
        
        $success = $this->integrationService->refreshOAuthToken($integration);

        return response()->json([
            'success' => $success,
            'status' => $this->integrationService->getIntegrationStatus($integration)
        ]);
    }
}
