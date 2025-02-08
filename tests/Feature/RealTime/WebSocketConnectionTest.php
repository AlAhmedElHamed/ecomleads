<?php

namespace Tests\Feature\RealTime;

use App\Events\DataUpdated;
use App\Services\RealTimeCacheService;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;
use Mockery;
use Illuminate\Support\Facades\Redis;

class WebSocketConnectionTest extends TestCase
{
    private RealTimeCacheService $cacheService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cacheService = app(RealTimeCacheService::class);
    }

    /** @test */
    public function it_handles_successful_real_time_updates()
    {
        Event::fake();

        $data = ['key' => 'value'];
        $this->cacheService->setRealTimeValue('test-channel', $data);

        Event::assertDispatched(DataUpdated::class, function ($event) use ($data) {
            return $event->data === $data;
        });
    }

    /** @test */
    public function it_handles_redis_connection_failure()
    {
        $redisMock = Mockery::mock('Redis');
        $redisMock->shouldReceive('publish')
            ->andThrow(new \RedisException('Connection failed'));

        Redis::shouldReceive('connection')
            ->andReturn($redisMock);

        try {
            $this->cacheService->setRealTimeValue('test-channel', ['key' => 'value']);
            $this->fail('Expected RedisException was not thrown');
        } catch (\RedisException $e) {
            $this->assertEquals('Connection failed', $e->getMessage());
        }
    }

    /** @test */
    public function it_handles_subscription_errors()
    {
        $redisMock = Mockery::mock('Redis');
        $redisMock->shouldReceive('subscribe')
            ->andThrow(new \RedisException('Subscription failed'));

        Redis::shouldReceive('connection')
            ->andReturn($redisMock);

        try {
            $this->cacheService->subscribeToChannel('test-channel', function () {});
            $this->fail('Expected RedisException was not thrown');
        } catch (\RedisException $e) {
            $this->assertEquals('Subscription failed', $e->getMessage());
        }
    }

    /** @test */
    public function it_handles_invalid_json_data()
    {
        Event::fake();

        // Try to set invalid JSON data
        $invalidData = "\xB1\x31";
        
        try {
            $this->cacheService->setRealTimeValue('test-channel', $invalidData);
            $this->fail('Expected JsonException was not thrown');
        } catch (\JsonException $e) {
            $this->assertStringContainsString('Malformed UTF-8 characters', $e->getMessage());
        }
    }

    /** @test */
    public function it_handles_reconnection_attempts()
    {
        $attempts = 0;
        $maxAttempts = 3;

        $redisMock = Mockery::mock('Redis');
        $redisMock->shouldReceive('publish')
            ->times($maxAttempts)
            ->andReturnUsing(function () use (&$attempts, $maxAttempts) {
                $attempts++;
                if ($attempts < $maxAttempts) {
                    throw new \RedisException('Connection failed');
                }
                return true;
            });

        Redis::shouldReceive('connection')
            ->andReturn($redisMock);

        $data = ['key' => 'value'];
        $this->cacheService->setRealTimeValue('test-channel', $data);

        $this->assertEquals($maxAttempts, $attempts);
    }

    /** @test */
    public function it_maintains_data_consistency_during_errors()
    {
        $originalData = ['key' => 'original'];
        $this->cacheService->setRealTimeValue('test-channel', $originalData);

        // Simulate a failed update
        try {
            Redis::shouldReceive('publish')
                ->andThrow(new \RedisException('Update failed'));

            $this->cacheService->setRealTimeValue('test-channel', ['key' => 'new']);
        } catch (\RedisException $e) {
            // Verify original data is still intact
            $this->assertEquals(
                $originalData,
                json_decode(Redis::get('test-channel'), true)
            );
        }
    }
}
