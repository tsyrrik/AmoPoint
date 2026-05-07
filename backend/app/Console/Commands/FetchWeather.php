<?php

namespace App\Console\Commands;

use App\Models\WeatherReport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchWeather extends Command
{
    protected $signature = 'app:fetch-weather';

    protected $description = 'Тянет текущую погоду из Open-Meteo и сохраняет в weather_reports';

    public function handle(): int
    {
        $config = config('weather');

        $response = Http::timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
            'latitude'  => $config['latitude'],
            'longitude' => $config['longitude'],
            'current'   => 'temperature_2m,wind_speed_10m,weather_code',
        ]);

        if (! $response->ok()) {
            Log::warning('Open-Meteo request failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            $this->warn("Open-Meteo вернул {$response->status()}");
            return self::SUCCESS;
        }

        $current = $response->json('current');
        if (! is_array($current) || empty($current)) {
            Log::warning('Open-Meteo response missing "current"', ['body' => $response->body()]);
            $this->warn('Ответ Open-Meteo без поля "current"');
            return self::SUCCESS;
        }

        $required = ['temperature_2m', 'wind_speed_10m', 'weather_code'];
        $missing = array_filter($required, fn ($k) => ! isset($current[$k]));
        if ($missing) {
            Log::warning('Open-Meteo response missing required keys', [
                'missing' => array_values($missing),
                'body'    => $response->body(),
            ]);
            $this->warn('В ответе нет ключей: '.implode(', ', $missing));
            return self::SUCCESS;
        }

        WeatherReport::create([
            'latitude'     => $config['latitude'],
            'longitude'    => $config['longitude'],
            'city'         => $config['city'],
            'temperature'  => $current['temperature_2m'] ?? null,
            'wind_speed'   => $current['wind_speed_10m'] ?? null,
            'weather_code' => $current['weather_code'] ?? null,
            'fetched_at'   => $current['time'] ?? now(),
        ]);

        $this->info(sprintf(
            'Сохранили: %.1f°C, ветер %.1f м/с, код %d',
            (float) ($current['temperature_2m'] ?? 0),
            (float) ($current['wind_speed_10m'] ?? 0),
            (int) ($current['weather_code'] ?? 0),
        ));

        return self::SUCCESS;
    }
}
