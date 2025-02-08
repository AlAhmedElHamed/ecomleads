<?php

namespace App\Services\Search;

use Meilisearch\Client;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class MeilisearchService
{
    protected $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Search documents in an index
     *
     * @param string $indexName
     * @param string $query
     * @param array $options
     * @return array
     */
    public function search(string $indexName, string $query, array $options = []): array
    {
        try {
            $index = $this->client->index($indexName);
            return $index->search($query, $options);
        } catch (\Exception $e) {
            Log::error("Meilisearch search error: {$e->getMessage()}", [
                'index' => $indexName,
                'query' => $query,
                'options' => $options
            ]);
            return ['hits' => [], 'nbHits' => 0];
        }
    }

    /**
     * Add or update documents in an index
     *
     * @param string $indexName
     * @param array|Collection $documents
     * @return array
     */
    public function index(string $indexName, $documents): array
    {
        try {
            $documents = $documents instanceof Collection ? $documents->toArray() : $documents;
            $index = $this->client->index($indexName);
            return $index->addDocuments($documents);
        } catch (\Exception $e) {
            Log::error("Meilisearch indexing error: {$e->getMessage()}", [
                'index' => $indexName,
                'document_count' => is_array($documents) ? count($documents) : 1
            ]);
            return ['taskUid' => null];
        }
    }

    /**
     * Delete documents from an index
     *
     * @param string $indexName
     * @param array $documentIds
     * @return array
     */
    public function delete(string $indexName, array $documentIds): array
    {
        try {
            $index = $this->client->index($indexName);
            return $index->deleteDocuments($documentIds);
        } catch (\Exception $e) {
            Log::error("Meilisearch delete error: {$e->getMessage()}", [
                'index' => $indexName,
                'document_ids' => $documentIds
            ]);
            return ['taskUid' => null];
        }
    }

    /**
     * Get index stats
     *
     * @param string $indexName
     * @return array
     */
    public function getStats(string $indexName): array
    {
        try {
            $index = $this->client->index($indexName);
            return $index->stats();
        } catch (\Exception $e) {
            Log::error("Meilisearch stats error: {$e->getMessage()}", [
                'index' => $indexName
            ]);
            return [];
        }
    }

    /**
     * Get index settings
     *
     * @param string $indexName
     * @return array
     */
    public function getSettings(string $indexName): array
    {
        try {
            $index = $this->client->index($indexName);
            return $index->getSettings();
        } catch (\Exception $e) {
            Log::error("Meilisearch settings error: {$e->getMessage()}", [
                'index' => $indexName
            ]);
            return [];
        }
    }

    /**
     * Update index settings
     *
     * @param string $indexName
     * @param array $settings
     * @return array
     */
    public function updateSettings(string $indexName, array $settings): array
    {
        try {
            $index = $this->client->index($indexName);
            return $index->updateSettings($settings);
        } catch (\Exception $e) {
            Log::error("Meilisearch update settings error: {$e->getMessage()}", [
                'index' => $indexName,
                'settings' => $settings
            ]);
            return ['taskUid' => null];
        }
    }

    /**
     * Check if Meilisearch is healthy
     *
     * @return bool
     */
    public function isHealthy(): bool
    {
        try {
            $health = $this->client->health();
            return $health['status'] === 'available';
        } catch (\Exception $e) {
            Log::error("Meilisearch health check error: {$e->getMessage()}");
            return false;
        }
    }
}
