<?php

namespace App\Services\Analytics;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VisitorTracker
{
    public const VISITOR_COOKIE = 'pz_analytics_id';
    public const CONSENT_COOKIE = 'pz_analytics_consent';

    public function __construct(private TrafficClassifier $classifier)
    {
    }

    public function allowed(Request $request): bool
    {
        return config('visitor-analytics.enabled')
            && !$request->user()
            && !$this->classifier->isBot($request)
            && $request->header('DNT') !== '1'
            && $request->header('Sec-GPC') !== '1';
    }

    public function identity(Request $request): ?string
    {
        $id = $request->cookie(self::VISITOR_COOKIE);

        if (!in_array($request->cookie(self::CONSENT_COOKIE), ['granted', 'granted_ads'], true) || !is_string($id) || !Str::isUuid($id)) {
            return null;
        }

        return hash('sha256', $id);
    }

    public function record(Request $request, array $data): bool
    {
        $identity = $this->identity($request);

        if (!$identity || !$this->allowed($request)) {
            return false;
        }

        $path = $this->classifier->path($data['path']);

        if ($path === null) {
            return false;
        }

        return DB::transaction(function () use ($identity, $request, $data, $path) {
            $now = now();
            $visitor = DB::table('analytics_visitors')->where('identity', $identity)->lockForUpdate()->first();
            $returning = $visitor !== null;

            if ($data['type'] !== 'heartbeat' && DB::table('analytics_events')->where('event_key', $data['event_key'])->exists()) {
                return false;
            }

            if (!$visitor && $data['type'] !== 'page_view') {
                return false;
            }

            if (!$visitor) {
                DB::table('analytics_visitors')->insertOrIgnore([
                    'identity' => $identity,
                    'first_seen_at' => $now,
                    'last_seen_at' => $now,
                ]);

                $visitor = DB::table('analytics_visitors')->where('identity', $identity)->lockForUpdate()->first();
            }

            if (!$visitor) {
                return false;
            }

            $session = DB::table('analytics_sessions')
                ->where('visitor_id', $visitor->id)
                ->where('last_seen_at', '>=', $now->copy()->subMinutes(config('visitor-analytics.session_minutes')))
                ->orderByDesc('last_seen_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (!$session && $data['type'] !== 'page_view') {
                return false;
            }

            if (!$session) {
                $sessionId = DB::table('analytics_sessions')->insertGetId([
                    'visitor_id' => $visitor->id,
                    'started_at' => $now,
                    'last_seen_at' => $now,
                    'landing_path' => $path,
                    'exit_path' => $path,
                    'returning' => $returning,
                    ...$this->classifier->attribution($data, $request),
                    ...$this->classifier->device($request),
                ]);

                $session = DB::table('analytics_sessions')->where('id', $sessionId)->first();
            }

            if ($data['type'] !== 'heartbeat') {
                $inserted = DB::table('analytics_events')->insertOrIgnore([
                    'session_id' => $session->id,
                    'event_key' => $data['event_key'],
                    'type' => $data['type'],
                    'path' => $path,
                    'occurred_at' => $now,
                ]);

                if (!$inserted) {
                    return false;
                }
            }

            $elapsed = max(0, min(30, $now->timestamp - strtotime($session->last_seen_at)));
            $updates = [
                'last_seen_at' => $now,
                'exit_path' => $path,
                'engaged_seconds' => min(4294967295, $session->engaged_seconds + $elapsed),
            ];

            if ($data['type'] === 'page_view') {
                $updates['pageviews'] = $session->pageviews + 1;
            }

            if (in_array($data['type'], ['whatsapp_click', 'phone_click'], true)) {
                $updates['contact_clicks'] = $session->contact_clicks + 1;
            }

            if ($data['type'] === 'generate_lead') {
                $updates['leads'] = $session->leads + 1;
            }

            DB::table('analytics_sessions')->where('id', $session->id)->update($updates);
            DB::table('analytics_visitors')->where('id', $visitor->id)->update(['last_seen_at' => $now]);

            return true;
        }, 3);
    }

    public function lead(Request $request): void
    {
        $referer = parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
        $path = $this->classifier->path(is_string($referer) ? $referer : '/contact') ?? '/contact';

        $this->record($request, [
            'type' => 'generate_lead',
            'path' => $path,
            'event_key' => (string) Str::uuid(),
        ]);
    }

    public function erase(Request $request): void
    {
        $identity = $this->identity($request);

        if ($identity) {
            DB::table('analytics_visitors')->where('identity', $identity)->delete();
        }
    }
}
