<?php

namespace App\Services\Analytics;

use Illuminate\Http\Request;

class TrafficClassifier
{
    public function isBot(Request $request): bool
    {
        $agent = (string) $request->userAgent();

        return $agent === '' || (bool) preg_match(
            '/bot\b|crawl|spider|slurp|headless|preview|facebookexternalhit|curl\/|wget\/|python-requests|httpclient|lighthouse|uptime|monitor|postman|selenium|playwright|phantomjs/i',
            $agent
        );
    }

    public function path(string $value): ?string
    {
        if (strlen($value) > 240) {
            return null;
        }

        if ($value === '/') {
            return '/';
        }

        $value = rtrim($value, '/');

        if (preg_match('~^/(services|service-categories|industries|blog|project-guides)(/[a-z0-9_-]{1,100}){0,3}$~iD', $value)) {
            return strtolower($value);
        }

        return in_array($value, [
            '/about', '/contact', '/pricing', '/faq', '/careers',
            '/portfolio', '/testimonials', '/how-we-work', '/team',
            '/case-studies', '/website-development-company-in-noida',
            '/privacy-policy', '/cookie-policy', '/terms-and-conditions',
            '/refund-policy', '/delivery-policy', '/payment-policy', '/sitemap',
        ], true) ? $value : null;
    }

    private function label(mixed $value, int $limit): ?string
    {
        if (!is_string($value) || strlen($value) > $limit) {
            return null;
        }

        $label = strtolower(trim($value));

        return preg_match('/^[a-z0-9][a-z0-9 _.\-]*$/D', $label) ? $label : null;
    }

    public function attribution(array $data, Request $request): array
    {
        $source = $this->label($data['utm_source'] ?? null, 100);
        $medium = $this->label($data['utm_medium'] ?? null, 80);
        $campaign = $this->label($data['utm_campaign'] ?? null, 100);
        $host = strtolower((string) ($data['referrer_host'] ?? ''));
        $own = strtolower($request->getHost());

        if (!preg_match('/^[a-z0-9.-]{1,100}$/D', $host) || $host === $own || $host === 'www.'.$own || 'www.'.$host === $own) {
            $host = '';
        }

        $search = (bool) preg_match('/(^|\.)(google\.[a-z.]+|bing\.com|yahoo\.com|duckduckgo\.com|baidu\.com|yandex\.[a-z.]+)$/D', $host);
        $social = (bool) preg_match('/(^|\.)(facebook\.com|instagram\.com|linkedin\.com|reddit\.com|tiktok\.com|youtube\.com|x\.com|twitter\.com|t\.co|wa\.me)$/D', $host);

        $channel = match (true) {
            in_array($medium, ['cpc', 'ppc', 'paid', 'paid_search', 'paid_social', 'display', 'cpm'], true) => 'Paid',
            in_array($medium, ['email', 'newsletter'], true) => 'Email',
            in_array($medium, ['organic', 'seo'], true) => 'Organic search',
            in_array($medium, ['social', 'social-media', 'organic_social'], true) => 'Social',
            $source !== null => 'Campaign',
            $search => 'Organic search',
            $social => 'Social',
            $host !== '' => 'Referral',
            default => 'Direct',
        };

        return [
            'channel' => $channel,
            'source' => $source ?? ($host ?: '(direct)'),
            'medium' => $medium,
            'campaign' => $campaign,
        ];
    }

    public function device(Request $request): array
    {
        $agent = (string) $request->userAgent();

        $device = match (true) {
            (bool) preg_match('/ipad|tablet|android(?!.*mobile)/i', $agent) => 'Tablet',
            (bool) preg_match('/mobile|iphone|ipod|android/i', $agent) => 'Mobile',
            default => 'Desktop',
        };

        $browser = match (true) {
            (bool) preg_match('/edg[eai]?\//i', $agent) => 'Edge',
            (bool) preg_match('/opr\/|opera/i', $agent) => 'Opera',
            (bool) preg_match('/firefox\/|fxios/i', $agent) => 'Firefox',
            (bool) preg_match('/chrome\/|crios/i', $agent) => 'Chrome',
            (bool) preg_match('/safari\//i', $agent) => 'Safari',
            default => 'Other',
        };

        return compact('device', 'browser');
    }
}
