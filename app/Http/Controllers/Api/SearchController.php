<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Search\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Search leads
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchLeads(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'nullable|string|max:255',
            'filters' => 'nullable|array',
            'filters.*' => 'string',
            'sort' => 'nullable|array',
            'sort.*' => 'in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        $results = $this->searchService->searchLeads(
            $request->input('query', ''),
            $request->input('filters', []),
            $request->input('sort', []),
            $request->input('per_page', 15),
            $request->input('page', 1)
        );

        return response()->json($results);
    }

    /**
     * Search campaigns
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchCampaigns(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'nullable|string|max:255',
            'filters' => 'nullable|array',
            'filters.*' => 'string',
            'sort' => 'nullable|array',
            'sort.*' => 'in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        $results = $this->searchService->searchCampaigns(
            $request->input('query', ''),
            $request->input('filters', []),
            $request->input('sort', []),
            $request->input('per_page', 15),
            $request->input('page', 1)
        );

        return response()->json($results);
    }
}
