<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WeatherReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'latitude'     => (float) $this->latitude,
            'longitude'    => (float) $this->longitude,
            'city'         => $this->city,
            'temperature'  => (float) $this->temperature,
            'wind_speed'   => (float) $this->wind_speed,
            'weather_code' => (int) $this->weather_code,
            'fetched_at'   => $this->fetched_at?->toIso8601String(),
        ];
    }
}
