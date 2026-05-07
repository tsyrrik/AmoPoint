<?php

namespace App\Providers;

use App\Services\Geo\GeoProviderInterface;
use App\Services\Geo\IpapiCoProvider;
use App\Services\Geo\NullProvider;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GeoProviderInterface::class, function ($app) {
            $driver = config('geo.driver');
            return match ($driver) {
                'null'  => new NullProvider(),
                'ipapi' => new IpapiCoProvider(timeout: (int) config('geo.timeout', 5)),
                default => throw new \InvalidArgumentException("Unknown geo driver: {$driver}"),
            };
        });
    }

    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
