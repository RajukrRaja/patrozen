<?php

return [
    'enabled' => (bool) env('VISITOR_ANALYTICS_ENABLED', true),
    'retention_days' => max(7, min(365, (int) env('VISITOR_ANALYTICS_RETENTION_DAYS', 90))),
    'consent_days' => 180,
    'session_minutes' => 30,
    'live_seconds' => 90,
    'ga4_property_id' => env('GA4_PROPERTY_ID'),
    'ga4_credentials_path' => env('GA4_CREDENTIALS_PATH'),
];
