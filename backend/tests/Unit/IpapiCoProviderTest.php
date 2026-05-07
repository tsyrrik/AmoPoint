<?php

namespace Tests\Unit;

use App\Services\Geo\IpapiCoProvider;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IpapiCoProviderTest extends TestCase
{
    public function test_returns_city_and_country_for_public_ip(): void
    {
        Http::fake([
            'https://ipapi.co/8.8.8.8/json/*' => Http::response([
                'city'         => 'Mountain View',
                'country_code' => 'US',
            ]),
        ]);

        $provider = new IpapiCoProvider(timeout: 5);
        $result   = $provider->lookup('8.8.8.8');

        $this->assertSame(['city' => 'Mountain View', 'country' => 'US'], $result);
    }

    public function test_returns_null_for_private_ip_without_calling_api(): void
    {
        Http::fake();

        $provider = new IpapiCoProvider(timeout: 5);

        $this->assertNull($provider->lookup('192.168.1.1'));
        $this->assertNull($provider->lookup('10.0.0.5'));
        $this->assertNull($provider->lookup('127.0.0.1'));

        Http::assertNothingSent();
    }

    public function test_returns_null_on_http_error(): void
    {
        Http::fake([
            'https://ipapi.co/*' => Http::response(null, 500),
        ]);

        $provider = new IpapiCoProvider(timeout: 5);

        $this->assertNull($provider->lookup('8.8.8.8'));
    }

    public function test_returns_null_when_ipapi_says_reserved(): void
    {
        Http::fake([
            'https://ipapi.co/*' => Http::response(['reserved' => true]),
        ]);

        $provider = new IpapiCoProvider(timeout: 5);

        $this->assertNull($provider->lookup('0.0.0.0'));
    }
}
