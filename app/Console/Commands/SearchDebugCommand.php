<?php

namespace App\Console\Commands;

use App\Services\Search\SearchService;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class SearchDebugCommand extends Command
{
    protected $signature = 'search:debug {type : Type of search (leads/campaigns)} {query? : Search query} {--filters=* : Filters in format field:value} {--sort=* : Sort fields in format field:direction}';
    protected $description = 'Debug search functionality for leads or campaigns';

    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        parent::__construct();
        $this->searchService = $searchService;
    }

    public function handle()
    {
        $type = $this->argument('type');
        $query = $this->argument('query') ?? '';
        
        // Parse filters
        $filters = [];
        foreach ($this->option('filters') as $filter) {
            [$field, $value] = explode(':', $filter);
            $filters[$field] = $value;
        }

        // Parse sort
        $sort = [];
        foreach ($this->option('sort') as $sortOption) {
            [$field, $direction] = explode(':', $sortOption);
            $sort[$field] = $direction;
        }

        // Perform search based on type
        $results = match ($type) {
            'leads' => $this->searchService->searchLeads($query, $filters, $sort),
            'campaigns' => $this->searchService->searchCampaigns($query, $filters, $sort),
            default => throw new \InvalidArgumentException("Invalid search type: $type"),
        };

        // Output results
        $this->info("Search Results for '$type':");
        $this->info("Query: '$query'");
        $this->info('Filters: ' . json_encode($filters));
        $this->info('Sort: ' . json_encode($sort));
        $this->info('Total Results: ' . $results->total());
        
        $items = Collection::make($results->items())->map(fn($item) => [
            'id' => $item['id'] ?? 'N/A',
            'name' => $item['name'] ?? 'N/A',
            'created_at' => $item['created_at'] ?? 'N/A',
        ])->toArray();

        if (empty($items)) {
            $this->info('No results found.');
            return;
        }

        $this->table(['ID', 'Name', 'Created At'], $items);
    }
}
