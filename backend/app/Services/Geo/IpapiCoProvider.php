<?php

namespace App\Services\Geo;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IpapiCoProvider implements GeoProviderInterface
{
    public function __construct(private readonly int $timeout = 5)
    {
    }

    public function lookup(string $ip): ?array
    {
        if ($this->isPrivate($ip)) {
            return null;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->get("https://ipapi.co/{$ip}/json/");
        } catch (\Throwable $e) {
            Log::warning('Geo lookup threw', ['ip' => $ip, 'message' => $e->getMessage()]);
            return null;
        }

        if (! $response->ok()) {
            Log::warning('Geo lookup non-OK', ['ip' => $ip, 'status' => $response->status()]);
            return null;
        }

        $data = $response->json();
        if (! is_array($data) || ! empty($data['error']) || ! empty($data['reserved'])) {
            return null;
        }

        $city    = $data['city']         ?? null;
        $country = $data['country_code'] ?? null;

        if (! $city && ! $country) {
            return null;
        }

        return ['city' => $city, 'country' => $country];
    }

    private function isPrivate(string $ip): bool
    {
        return ! filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );
    }
}
