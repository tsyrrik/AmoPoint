<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WeatherReportResource;
use App\Models\WeatherReport;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WeatherReportsController extends Controller
{
    private const DEFAULT_LIMIT = 100;
    private const MAX_LIMIT     = 1000;

    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = (int) $request->query('limit', self::DEFAULT_LIMIT);
        $limit = max(1, min($limit, self::MAX_LIMIT));

        $reports = WeatherReport::orderByDesc('fetched_at')
            ->limit($limit)
            ->get();

        return WeatherReportResource::collection($reports);
    }
}
