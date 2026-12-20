@if(config('services.search_console.verification'))
<meta name="google-site-verification" content="{{ config('services.search_console.verification') }}">
@endif
@if($googleTagId !== '')
<script>window.addEventListener('load',function(){var tag=document.createElement('script');tag.async=true;tag.src='https://www.googletagmanager.com/gtag/js?id={{ urlencode($googleTagId) }}';document.head.appendChild(tag)},{once:true});</script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
window.gtag=gtag; gtag('js',new Date());
const analyticsId=@json($googleAnalyticsId), adsId=@json($googleAdsId);
if(analyticsId)gtag('config',analyticsId);
if(adsId && adsId!==analyticsId)gtag('config',adsId);
</script>
@endif
<script defer src="{{ asset('js/enquiry-source.js') }}?v=1" data-analytics="{{ $googleAnalyticsId }}"></script>
