<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.stats', [
            'byHour' => $this->byHourLast24h(),
            'byCity' => $this->byCityTopN(10),
        ]);
    }

    /**
     * @return array<int, array{label: string, count: int}>
     */
    private function byHourLast24h(): array
    {
        $end   = CarbonImmutable::now()->startOfHour();
        $start = $end->subHours(23);

        $rows = Visit::query()
            ->selectRaw("date_trunc('hour', created_at) AS hour, COUNT(DISTINCT visitor_hash) AS uniq")
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end->addHour())
            ->groupBy('hour')
            ->pluck('uniq', 'hour')
            ->mapWithKeys(fn ($v, $k) => [
                CarbonImmutable::parse($k)->format('Y-m-d H:00') => (int) $v,
            ]);

        $buckets = [];
        for ($i = 0; $i < 24; $i++) {
            $hour      = $start->addHours($i);
            $key       = $hour->format('Y-m-d H:00');
            $buckets[] = [
                'label' => $hour->format('H:00'),
                'count' => $rows[$key] ?? 0,
            ];
        }

        return $buckets;
    }

    /**
     * @return array<int, array{city: string, count: int}>
     */
    private function byCityTopN(int $n): array
    {
        return Visit::query()
            ->selectRaw('city, COUNT(*) AS n')
            ->whereNotNull('city')
            ->groupBy('city')
            ->orderByDesc('n')
            ->limit($n)
            ->get()
            ->map(fn ($row) => ['city' => $row->city, 'count' => (int) $row->n])
            ->all();
    }
}
