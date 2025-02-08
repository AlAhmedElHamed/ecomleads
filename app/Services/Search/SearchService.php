<?php

namespace App\Services\Search;

use App\Models\Lead;
use App\Models\Campaign;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SearchService
{
    /**
     * Search leads with filters and sorting
     *
     * @param string $query
     * @param array $filters
     * @param array $sort
     * @param int $perPage
     * @param int $page
     * @return LengthAwarePaginator
     */
    public function searchLeads(
        string $query = '',
        array $filters = [],
        array $sort = [],
        int $perPage = 15,
        int $page = 1
    ): LengthAwarePaginator {
        $searchParams = $this->buildSearchParams($filters, $sort);
        
        return Lead::search($query, function ($meilisearch, $query, $options) use ($searchParams) {
            return $meilisearch->search($query, array_merge($options, $searchParams));
        })->paginate($perPage, 'page', $page);
    }

    /**
     * Search campaigns with filters and sorting
     *
     * @param string $query
     * @param array $filters
     * @param array $sort
     * @param int $perPage
     * @param int $page
     * @return LengthAwarePaginator
     */
    public function searchCampaigns(
        string $query = '',
        array $filters = [],
        array $sort = [],
        int $perPage = 15,
        int $page = 1
    ): LengthAwarePaginator {
        $searchParams = $this->buildSearchParams($filters, $sort);
        
        return Campaign::search($query, function ($meilisearch, $query, $options) use ($searchParams) {
            return $meilisearch->search($query, array_merge($options, $searchParams));
        })->paginate($perPage, 'page', $page);
    }

    /**
     * Build search parameters for Meilisearch
     *
     * @param array $filters
     * @param array $sort
     * @return array
     */
    protected function buildSearchParams(array $filters = [], array $sort = []): array
    {
        $params = [];

        // Add filters
        if (!empty($filters)) {
            $params['filter'] = $this->buildFilterString($filters);
        }

        // Add sorting
        if (!empty($sort)) {
            $params['sort'] = $this->buildSortArray($sort);
        }

        return $params;
    }

    /**
     * Build filter string for Meilisearch
     *
     * @param array $filters
     * @return array
     */
    protected function buildFilterString(array $filters): array
    {
        $filterStrings = [];

        foreach ($filters as $field => $value) {
            if (is_array($value)) {
                $filterStrings[] = "$field IN ['" . implode("','", $value) . "']";
            } else {
                $filterStrings[] = "$field = '$value'";
            }
        }

        return $filterStrings;
    }

    /**
     * Build sort array for Meilisearch
     *
     * @param array $sort
     * @return array
     */
    protected function buildSortArray(array $sort): array
    {
        $sortArray = [];

        foreach ($sort as $field => $direction) {
            $sortArray[] = $field . ':' . strtolower($direction);
        }

        return $sortArray;
    }
}
