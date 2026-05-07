<?php

namespace App\Services\Geo;

class NullProvider implements GeoProviderInterface
{
    public function lookup(string $ip): ?array
    {
        return null;
    }
}
