<?php

namespace App\Services\Geo;

interface GeoProviderInterface
{
    /**
     * @return array{city: ?string, country: ?string}|null
     */
    public function lookup(string $ip): ?array;
}
