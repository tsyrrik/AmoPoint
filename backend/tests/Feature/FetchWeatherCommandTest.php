<?php

namespace Tests\Feature;

use App\Models\WeatherReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FetchWeatherCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_fetches_open_meteo_and_stores_a_record(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'time'           => '2026-05-07T12:00',
                    'temperature_2m' => 15.3,
                    'wind_speed_10m' => 5.4,
                    'weather_code'   => 3,
                ],
            ]),
        ]);

        $this->artisan('app:fetch-weather')->assertSuccessful();

        $this->assertDatabaseCount('weather_reports', 1);

        $report = WeatherReport::first();
        $this->assertSame('Moscow', $report->city);
        $this->assertEqualsWithDelta(15.3, (float) $report->temperature, 0.01);
        $this->assertEqualsWithDelta(5.4, (float) $report->wind_speed, 0.01);
        $this->assertSame(3, $report->weather_code);
    }

    public function test_does_not_fail_on_http_error(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response(null, 500),
        ]);

        $this->artisan('app:fetch-weather')->assertSuccessful();

        $this->assertDatabaseCount('weather_reports', 0);
    }

    public function test_does_not_fail_when_current_field_is_missing(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response(['hourly' => []]),
        ]);

        $this->artisan('app:fetch-weather')->assertSuccessful();

        $this->assertDatabaseCount('weather_reports', 0);
    }

    public function test_does_not_fail_on_partial_current_payload(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'time'           => '2026-05-07T12:00',
                    'temperature_2m' => 15.3,
                ],
            ]),
        ]);

        $this->artisan('app:fetch-weather')->assertSuccessful();

        $this->assertDatabaseCount('weather_reports', 0);
    }
}
