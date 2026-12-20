<?php

namespace App\Services\Analytics;

use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AnalyticsReport
{
    public function report(CarbonImmutable $from, CarbonImmutable $until): array
    {
        $key = 'visitor-analytics:report:'.$from->toDateString().':'.$until->toDateString();

        return Cache::remember($key, 20, function () use ($from, $until) {
            $base = $this->sessions($from, $until);
            $days = (int) $from->diffInDays($until);
            $previous = $this->sessions($from->subDays($days), $from);

            return [
                'range' => [
                    'from' => $from->toDateString(),
                    'to' => $until->subDay()->toDateString(),
                ],
                'summary' => $this->summary(clone $base),
                'previous' => $this->summary($previous),
                'trend' => $this->trend(clone $base, $from, $until),
                'channels' => $this->breakdown(clone $base, 'channel'),
                'sources' => $this->breakdown(clone $base, 'source'),
                'campaigns' => $this->breakdown((clone $base)->whereNotNull('campaign'), 'campaign'),
                'devices' => $this->breakdown(clone $base, 'device'),
                'browsers' => $this->breakdown(clone $base, 'browser'),
                'landings' => $this->breakdown(clone $base, 'landing_path'),
                'exits' => $this->breakdown(clone $base, 'exit_path'),
                'pages' => $this->events(clone $base, 'path', ['page_view']),
                'conversions' => $this->events(clone $base, 'type', ['phone_click', 'whatsapp_click', 'generate_lead']),
            ];
        });
    }

    private function sessions(CarbonImmutable $from, CarbonImmutable $until): Builder
    {
        return DB::table('analytics_sessions')
            ->where('started_at', '>=', $from)
            ->where('started_at', '<', $until)
            ->where('pageviews', '>', 0);
    }

    private function summary(Builder $query): array
    {
        $returningColumn = DB::connection()->getQueryGrammar()->wrap('returning');
        $row = $query->selectRaw('COUNT(*) AS sessions, COUNT(DISTINCT visitor_id) AS visitors,
            COALESCE(SUM(pageviews), 0) AS pageviews,
            COALESCE(SUM(leads), 0) AS leads,
            COALESCE(SUM(contact_clicks), 0) AS clicks,
            COALESCE(SUM(CASE WHEN '.$returningColumn.' = true THEN 1 ELSE 0 END), 0) AS returning_sessions,
            COALESCE(SUM(CASE WHEN pageviews > 1 OR engaged_seconds >= 10 OR leads > 0 OR contact_clicks > 0 THEN 1 ELSE 0 END), 0) AS engaged_sessions,
            COALESCE(SUM(CASE WHEN leads > 0 THEN 1 ELSE 0 END), 0) AS converted_sessions,
            COALESCE(SUM(CASE WHEN contact_clicks > 0 OR leads > 0 THEN 1 ELSE 0 END), 0) AS intent_sessions,
            COALESCE(AVG(engaged_seconds), 0) AS avg_seconds')->first();

        $result = array_map(fn ($value) => (int) round((float) $value), (array) $row);
        $result['conversion_rate'] = $result['sessions'] ? round(100 * $result['converted_sessions'] / $result['sessions'], 2) : 0;
        $result['engagement_rate'] = $result['sessions'] ? round(100 * $result['engaged_sessions'] / $result['sessions'], 2) : 0;

        return $result;
    }

    private function trend(Builder $query, CarbonImmutable $from, CarbonImmutable $until): array
    {
        $rows = $query->selectRaw('DATE(started_at) AS day, COUNT(*) AS sessions, SUM(pageviews) AS pageviews, SUM(leads) AS leads')
            ->groupByRaw('DATE(started_at)')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $result = [];

        for ($date = $from; $date->lt($until); $date = $date->addDay()) {
            $day = $date->toDateString();
            $row = $rows->get($day);
            $result[] = [
                'day' => $day,
                'sessions' => (int) ($row->sessions ?? 0),
                'pageviews' => (int) ($row->pageviews ?? 0),
                'leads' => (int) ($row->leads ?? 0),
            ];
        }

        return $result;
    }

    private function breakdown(Builder $query, string $column): array
    {
        return $query->select($column.' as label')
            ->selectRaw('COUNT(*) AS sessions, SUM(pageviews) AS pageviews, SUM(leads) AS leads')
            ->groupBy($column)
            ->orderByDesc('sessions')
            ->orderBy('label')
            ->limit(15)
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'sessions' => (int) $row->sessions,
                'pageviews' => (int) $row->pageviews,
                'leads' => (int) $row->leads,
            ])->all();
    }

    private function events(Builder $sessions, string $column, array $types): array
    {
        return DB::table('analytics_events')
            ->joinSub($sessions->select('id'), 'selected_sessions', 'analytics_events.session_id', '=', 'selected_sessions.id')
            ->whereIn('type', $types)
            ->select('analytics_events.'.$column.' as label')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('analytics_events.'.$column)
            ->orderByDesc('total')
            ->orderBy('label')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['label' => $row->label, 'total' => (int) $row->total])
            ->all();
    }

    public function live(): array
    {
        $now = now();
        $query = DB::table('analytics_sessions')
            ->where('last_seen_at', '>=', $now->copy()->subSeconds(config('visitor-analytics.live_seconds')))
            ->where('pageviews', '>', 0);

        return [
            'active' => (clone $query)->distinct()->count('visitor_id'),
            'pages' => (clone $query)->select('exit_path as label')
                ->selectRaw('COUNT(DISTINCT visitor_id) AS total')
                ->groupBy('exit_path')
                ->orderByDesc('total')
                ->limit(10)
                ->get()
                ->map(fn ($row) => ['label' => $row->label, 'total' => (int) $row->total])
                ->all(),
            'updated_at' => $now->toIso8601String(),
        ];
    }
}
