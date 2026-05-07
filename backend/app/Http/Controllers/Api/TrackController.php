<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Services\Geo\GeoProviderInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Jenssegers\Agent\Agent;

class TrackController extends Controller
{
    public function __construct(private readonly GeoProviderInterface $geo)
    {
    }

    public function store(Request $request): Response
    {
        $data = $request->validate([
            'page_url'   => ['required', 'url', 'max:2048'],
            'referrer'   => ['nullable', 'string', 'max:2048'],
            'user_agent' => ['nullable', 'string', 'max:1024'],
            'language'   => ['nullable', 'string', 'max:16'],
            'screen'     => ['nullable', 'string', 'max:16'],
        ]);

        $ip        = $request->ip() ?? '0.0.0.0';
        $userAgent = $data['user_agent'] ?? $request->userAgent() ?? '';

        $agent = new Agent();
        $agent->setUserAgent($userAgent);

        $device = match (true) {
            $agent->isTablet()  => 'tablet',
            $agent->isMobile()  => 'mobile',
            $agent->isDesktop() => 'desktop',
            default             => 'unknown',
        };

        $geo = $this->geo->lookup($ip) ?? ['city' => null, 'country' => null];

        Visit::create([
            'ip'           => $ip,
            'city'         => $geo['city'],
            'country'      => $geo['country'],
            'device'       => $device,
            'browser'      => $agent->browser() ?: null,
            'os'           => $agent->platform() ?: null,
            'page_url'     => $data['page_url'],
            'referrer'     => $data['referrer'] ?? null,
            'language'     => $data['language'] ?? null,
            'screen'       => $data['screen']   ?? null,
            'user_agent'   => $userAgent,
            'visitor_hash' => hash('sha256', $ip.'|'.$userAgent.'|'.config('visits.salt')),
            'created_at'   => now(),
        ]);

        return response()->noContent();
    }
}
