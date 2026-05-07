<?php

namespace Tests\Feature;

use App\Models\WeatherReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeatherReportsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_records_as_top_level_json_array(): void
    {
        WeatherReport::factory()->count(3)->create();

        $response = $this->getJson('/api/weather-reports');

        $response->assertOk();
        $response->assertJsonCount(3);
        $response->assertJsonStructure([
            ['id', 'latitude', 'longitude', 'city', 'temperature', 'wind_speed', 'weather_code', 'fetched_at'],
        ]);
    }

    public function test_orders_by_fetched_at_desc(): void
    {
        $old = WeatherReport::factory()->create(['fetched_at' => now()->subHour()]);
        $new = WeatherReport::factory()->create(['fetched_at' => now()]);

        $response = $this->getJson('/api/weather-reports');

        $response->assertOk();
        $this->assertSame($new->id, $response->json('0.id'));
        $this->assertSame($old->id, $response->json('1.id'));
    }

    public function test_respects_limit_query_param(): void
    {
        WeatherReport::factory()->count(10)->create();

        $response = $this->getJson('/api/weather-reports?limit=4');

        $response->assertOk();
        $response->assertJsonCount(4);
    }

    public function test_clamps_limit_to_safe_bounds(): void
    {
        WeatherReport::factory()->count(3)->create();

        $this->getJson('/api/weather-reports?limit=0')->assertOk()->assertJsonCount(1);
        $this->getJson('/api/weather-reports?limit=99999')->assertOk()->assertJsonCount(3);
    }
}
