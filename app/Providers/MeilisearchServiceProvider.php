<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Meilisearch\Client;
use App\Models\Lead;
use App\Models\Campaign;

class MeilisearchServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Client::class, function ($app) {
            return new Client(
                config('meilisearch.host'),
                config('meilisearch.key')
            );
        });
    }

    public function boot()
    {
        $this->configureIndexes();
    }

    protected function configureIndexes()
    {
        try {
            $client = app(Client::class);
            $settings = config('meilisearch.index-settings');

            // Configure Lead index
            if (isset($settings['leads'])) {
                $index = $client->index('leads');
                $index->updateSettings($settings['leads']);
            }

            // Configure Campaign index
            if (isset($settings['campaigns'])) {
                $index = $client->index('campaigns');
                $index->updateSettings($settings['campaigns']);
            }
        } catch (\Exception $e) {
            report($e);
        }
    }
}
