# Visitor analytics

Open /admin/analytics as an active administrator. The public pages offer optional measurement through Privacy choices. No historical traffic is fabricated or backfilled.

## Deployment

Run the standard Laravel migration and config-cache steps after deploying the commit.

```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan analytics:prune
```

Ensure the application's scheduler executes every minute. The retention command runs daily at 03:15 in the application's configured timezone. Existing session data is automatically removed once the last activity is beyond VISITOR_ANALYTICS_RETENTION_DAYS (default 90). Keep the Laravel cache store shared between workers and use Redis or a database cache in production.

## Google Analytics

Set GOOGLE_ANALYTICS_MEASUREMENT_ID to the web stream measurement ID (G-...). First-party analytics works independently without Google. The existing Google Ads configuration is respected only when the visitor chooses analytics and ads.

For the separate Google Analytics Data API report:

1. Enable Google Analytics Data API in Google Cloud.
2. Create a dedicated service account with read-only Viewer access to the GA4 property.
3. Place its JSON credentials in an owner-readable file outside the web root and repository. Never commit or expose its private key.
4. Set GA4_PROPERTY_ID to the numeric GA4 property ID and GA4_CREDENTIALS_PATH to the absolute credentials path. Clear or rebuild the Laravel config cache.
5. Open Visitor analytics and select Load GA4. Set generate_lead as a key event in GA4 if appropriate.

Review GA4 Enhanced Measurement settings: disable automatic collection features that could independently capture query parameters, form interactions or other sensitive URL data; the integration explicitly supplies sanitized page locations. Google Ads and Analytics have their own retention/deletion controls. Verify the tag with Google Tag Assistant before enabling it on production.

## Metric definitions

- Unique visitors: distinct consented browser identifiers among sessions started in the selected range, not a count of distinct people.
- Sessions: a new session starts after 30 minutes of inactivity. Live visitors had a recorded event or heartbeat within 90 seconds; updates use 15-second polling.
- Reporting uses session-start cohorts in the application timezone. Page and event totals include activity attached to those sessions, even if it extends past midnight. The current day is incomplete until midnight. Prior-period comparisons use equally long preceding calendar periods.
- Engaged time: approximate active time between browser events, capped at 30 seconds per interval. Engaged sessions have at least two page views, ten engaged seconds or contact intent.
- Conversion: a newly created website lead linked to an active consented session. Phone and WhatsApp clicks represent intent, not successful contacts. A lead is counted once using the existing CRM duplicate suppression.
- Source: first recorded external referrer or UTM campaign at session start. Direct includes unknown attribution.
- Bot filtering is heuristic and cannot guarantee the identity or humanity of every visit. Authenticated users and known automated browsers are excluded.
- Historical data is cached for up to 20 seconds; GA4 reports for five minutes. The two systems use different identity, session and timezone rules.

## Privacy and operations

Optional tracking starts only after permission. DNT and Global Privacy Control block new collection. Rejecting optional measurement deletes first-party data associated with the browser identifier. No IP address, full referrer URL, raw user agent or enquiry form contents are stored in the analytics tables. Use non-personal campaign labels and public page slugs. Production server logs, Google-hosted analytics and independently submitted CRM records are governed separately.

Tracking failures do not prevent lead submission. A browser may block JavaScript, cookies or external measurement, so analytics represents measurable consented sessions only. The dashboard uses indexed tables, short-lived report caching, batched retention and throttled public ingestion. For very high event volumes, load-test database lock contention and consider upstream bot protection and asynchronous aggregation.

## Tests

```bash
php artisan test --filter=VisitorAnalyticsTest
node --check public/js/visitor-analytics.js
node --check public/js/visitor-dashboard.js
```
