<?php

namespace Database\Factories;

use App\Models\WeatherReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WeatherReport>
 */
class WeatherReportFactory extends Factory
{
    protected $model = WeatherReport::class;

    public function definition(): array
    {
        return [
            'latitude'     => 55.7558,
            'longitude'    => 37.6176,
            'city'         => 'Moscow',
            'temperature'  => $this->faker->randomFloat(2, -30, 35),
            'wind_speed'   => $this->faker->randomFloat(2, 0, 30),
            'weather_code' => $this->faker->numberBetween(0, 99),
            'fetched_at'   => now()->subMinutes($this->faker->numberBetween(0, 1440)),
        ];
    }
}
