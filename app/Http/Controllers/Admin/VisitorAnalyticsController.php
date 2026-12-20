<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Analytics\AnalyticsReport;
use App\Services\Analytics\GoogleAnalyticsReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class VisitorAnalyticsController extends Controller
{
    private function range(Request $request): array
    {
        $data = $request->validate([
            'days' => ['nullable', 'integer', 'in:1,7,30,90'],
        ]);

        $days = (int) ($data['days'] ?? 30);
        $until = CarbonImmutable::today()->addDay();

        return [$until->subDays($days), $until];
    }

    public function index(Request $request, AnalyticsReport $analytics, GoogleAnalyticsReport $google)
    {
        [$from, $until] = $this->range($request);

        return response()->view('admin.analytics.index', [
            'report' => $analytics->report($from, $until),
            'live' => $analytics->live(),
            'gaConfigured' => $google->configured(),
            'trackingEnabled' => config('visitor-analytics.enabled'),
            'retentionDays' => config('visitor-analytics.retention_days'),
            'days' => (int) $from->diffInDays($until),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function summary(Request $request, AnalyticsReport $analytics)
    {
        [$from, $until] = $this->range($request);

        return response()->json($analytics->report($from, $until))
            ->header('Cache-Control', 'private, no-store');
    }

    public function live(AnalyticsReport $analytics)
    {
        return response()->json($analytics->live())
            ->header('Cache-Control', 'private, no-store');
    }

    public function google(Request $request, GoogleAnalyticsReport $google)
    {
        [$from, $until] = $this->range($request);

        return response()->json($google->report($from, $until))
            ->header('Cache-Control', 'private, no-store');
    }

    public function export(Request $request, AnalyticsReport $analytics)
    {
        [$from, $until] = $this->range($request);
        $report = $analytics->report($from, $until);

        return response()->streamDownload(function () use ($report) {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Date', 'Sessions', 'Pageviews', 'Leads'], ',', '"', '');
            foreach ($report['trend'] as $row) {
                fputcsv($stream, [$row['day'], $row['sessions'], $row['pageviews'], $row['leads']], ',', '"', '');
            }
            fclose($stream);
        }, 'visitor-analytics-'.$from->toDateString().'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
