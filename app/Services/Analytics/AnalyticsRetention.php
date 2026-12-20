<?php

namespace App\Services\Analytics;

use Illuminate\Support\Facades\DB;

class AnalyticsRetention
{
    public function prune(): int
    {
        $cutoff = now()->subDays(config('visitor-analytics.retention_days'));
        $deleted = 0;

        DB::table('analytics_sessions')
            ->where('last_seen_at', '<', $cutoff)
            ->select('id')
            ->chunkById(500, function ($rows) use ($cutoff, &$deleted) {
                $deleted += DB::table('analytics_sessions')
                    ->whereIn('id', $rows->pluck('id'))
                    ->where('last_seen_at', '<', $cutoff)
                    ->delete();
            });

        DB::table('analytics_visitors')
            ->where('last_seen_at', '<', $cutoff)
            ->select('id')
            ->chunkById(500, function ($rows) use ($cutoff) {
                DB::table('analytics_visitors')
                    ->whereIn('id', $rows->pluck('id'))
                    ->where('last_seen_at', '<', $cutoff)
                    ->delete();
            });

        return $deleted;
    }
}
