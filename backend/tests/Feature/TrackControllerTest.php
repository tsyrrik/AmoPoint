<?php

namespace Tests\Feature;

use App\Models\Visit;
use App\Services\Geo\GeoProviderInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class TrackControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_stores_visit_with_enriched_fields(): void
    {
        $this->mock(GeoProviderInterface::class, function ($mock) {
            $mock->shouldReceive('lookup')
                ->andReturn(['city' => 'Berlin', 'country' => 'DE']);
        });

        $payload = [
            'page_url'   => 'https://example.com/post',
            'referrer'   => 'https://google.com/',
            'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
            'language'   => 'ru-RU',
            'screen'     => '1920x1080',
        ];

        $response = $this->postJson('/api/track', $payload);

        $response->assertNoContent();
        $this->assertDatabaseCount('visits', 1);

        $visit = Visit::first();
        $this->assertSame('Berlin', $visit->city);
        $this->assertSame('DE', $visit->country);
        $this->assertSame('desktop', $visit->device);
        $this->assertSame('https://example.com/post', $visit->page_url);
        $this->assertSame('ru-RU', $visit->language);
        $this->assertNotEmpty($visit->visitor_hash);
        $this->assertSame(64, strlen($visit->visitor_hash));
    }

    public function test_works_when_geo_returns_null(): void
    {
        $this->mock(GeoProviderInterface::class, function ($mock) {
            $mock->shouldReceive('lookup')->andReturn(null);
        });

        $response = $this->postJson('/api/track', [
            'page_url'   => 'https://example.com/',
            'user_agent' => 'curl/8.0',
        ]);

        $response->assertNoContent();
        $this->assertDatabaseCount('visits', 1);

        $visit = Visit::first();
        $this->assertNull($visit->city);
        $this->assertNull($visit->country);
    }

    public function test_requires_page_url(): void
    {
        $response = $this->postJson('/api/track', [
            'user_agent' => 'curl/8.0',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['page_url']);
    }

    public function test_same_visitor_within_hour_has_same_hash(): void
    {
        $this->mock(GeoProviderInterface::class, function ($mock) {
            $mock->shouldReceive('lookup')->andReturn(null);
        });

        $payload = [
            'page_url'   => 'https://example.com/',
            'user_agent' => 'Mozilla/5.0 Chrome',
        ];

        $this->postJson('/api/track', $payload)->assertNoContent();
        $this->postJson('/api/track', $payload)->assertNoContent();

        $hashes = Visit::pluck('visitor_hash')->unique();
        $this->assertCount(1, $hashes);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
