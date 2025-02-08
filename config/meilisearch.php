<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Meilisearch Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can configure your Meilisearch settings. Meilisearch is an open-source,
    | lightning-fast, and typo-tolerant search engine that we use for full-text search.
    |
    */

    'host' => env('MEILISEARCH_HOST', 'http://127.0.0.1:7700'),
    'key' => env('MEILISEARCH_KEY', null),

    /*
    |--------------------------------------------------------------------------
    | Index Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the index settings for each model that should be
    | searchable via Meilisearch.
    |
    */
    'index-settings' => [
        'leads' => [
            'displayedAttributes' => [
                'id',
                'name',
                'email',
                'phone',
                'company',
                'status',
                'source',
                'created_at',
                'updated_at',
            ],
            'searchableAttributes' => [
                'name',
                'email',
                'phone',
                'company',
                'status',
                'source',
            ],
            'filterableAttributes' => [
                'status',
                'source',
                'created_at',
                'updated_at',
            ],
            'sortableAttributes' => [
                'name',
                'created_at',
                'updated_at',
            ],
            'typoTolerance' => [
                'enabled' => true,
                'minWordSizeForTypos' => [
                    'oneTypo' => 4,
                    'twoTypos' => 8,
                ],
            ],
        ],
        'campaigns' => [
            'displayedAttributes' => [
                'id',
                'name',
                'description',
                'status',
                'type',
                'start_date',
                'end_date',
                'created_at',
                'updated_at',
            ],
            'searchableAttributes' => [
                'name',
                'description',
                'type',
                'status',
            ],
            'filterableAttributes' => [
                'status',
                'type',
                'start_date',
                'end_date',
            ],
            'sortableAttributes' => [
                'name',
                'start_date',
                'end_date',
                'created_at',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Meilisearch Client Options
    |--------------------------------------------------------------------------
    |
    | Here you may configure additional settings for the Meilisearch client.
    |
    */
    'timeout' => 2.0,
    'connect_timeout' => 2.0,
    'retry_on_timeout' => true,
    'retry_times' => 3,
];
