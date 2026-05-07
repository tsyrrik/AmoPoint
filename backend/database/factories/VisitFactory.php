<?php

namespace Database\Factories;

use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Visit>
 */
class VisitFactory extends Factory
{
    protected $model = Visit::class;

    public function definition(): array
    {
        return [
            'ip'           => $this->faker->ipv4(),
            'city'         => $this->faker->city(),
            'country'      => $this->faker->countryCode(),
            'device'       => $this->faker->randomElement(['desktop', 'mobile', 'tablet']),
            'browser'      => 'Chrome 120',
            'os'           => 'macOS 14',
            'page_url'     => $this->faker->url(),
            'referrer'     => $this->faker->optional()->url(),
            'language'     => 'en-US',
            'screen'       => '1920x1080',
            'user_agent'   => $this->faker->userAgent(),
            'visitor_hash' => $this->faker->sha256(),
            'created_at'   => now()->subMinutes($this->faker->numberBetween(0, 1440)),
        ];
    }
}
