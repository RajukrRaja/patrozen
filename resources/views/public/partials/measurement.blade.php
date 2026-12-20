@if(config('services.search_console.verification'))
<meta name="google-site-verification" content="{{ config('services.search_console.verification') }}">
@endif
<link rel="stylesheet" href="{{ asset('css/visitor-consent.css') }}?v=1">
<script defer src="{{ asset('js/visitor-analytics.js') }}?v=1"
    data-bootstrap="{{ route('visitor-analytics.bootstrap', [], false) }}"
    data-consent="{{ route('visitor-analytics.consent', [], false) }}"
    data-event="{{ route('visitor-analytics.event', [], false) }}"
    data-analytics="{{ $googleAnalyticsId }}"
    data-ads="{{ $googleAdsId }}"
    data-privacy="{{ route('cookies', [], false) }}"></script>
<script defer src="{{ asset('js/enquiry-source.js') }}?v=2"></script>
