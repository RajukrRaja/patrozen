<?php

namespace App\Http\Controllers;

use App\Services\Analytics\VisitorTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VisitorAnalyticsController extends Controller
{
    public function bootstrap(Request $request, VisitorTracker $tracker)
    {
        $allowed = $tracker->allowed($request);

        return response()->json([
            'csrf' => csrf_token(),
            'allowed' => $allowed,
            'consent' => $allowed ? $request->cookie(VisitorTracker::CONSENT_COOKIE, 'unknown') : 'denied',
        ])->header('Cache-Control', 'private, no-store');
    }

    public function consent(Request $request, VisitorTracker $tracker)
    {
        $data = $request->validate([
            'choice' => ['required', Rule::in(['granted', 'granted_ads', 'denied', 'erase'])],
        ]);

        $granted = in_array($data['choice'], ['granted', 'granted_ads'], true) && $tracker->allowed($request);
        $minutes = config('visitor-analytics.consent_days') * 1440;

        if (!$granted) {
            $tracker->erase($request);
        }

        if ($granted) {
            if (!$tracker->identity($request)) {
                Cookie::queue(VisitorTracker::VISITOR_COOKIE, (string) Str::uuid(), $minutes, '/', null, $request->isSecure(), true, false, 'lax');
            }
        } else {
            Cookie::queue(Cookie::forget(VisitorTracker::VISITOR_COOKIE, '/'));
        }

        Cookie::queue(VisitorTracker::CONSENT_COOKIE, $granted ? $data['choice'] : 'denied', $minutes, '/', null, $request->isSecure(), true, false, 'lax');

        return response()->json(['consent' => $granted ? $data['choice'] : 'denied'])
            ->header('Cache-Control', 'private, no-store');
    }

    public function event(Request $request, VisitorTracker $tracker)
    {
        if (!$tracker->allowed($request) || !$tracker->identity($request)) {
            return response()->noContent()->header('Cache-Control', 'no-store');
        }

        $data = $request->validate([
            'type' => ['required', Rule::in(['page_view', 'heartbeat', 'phone_click', 'whatsapp_click'])],
            'path' => ['required', 'string', 'max:240'],
            'event_key' => ['required', 'uuid'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:80'],
            'utm_campaign' => ['nullable', 'string', 'max:100'],
            'referrer_host' => ['nullable', 'string', 'max:100'],
        ]);

        $tracker->record($request, $data);

        return response()->noContent()->header('Cache-Control', 'no-store');
    }
}
