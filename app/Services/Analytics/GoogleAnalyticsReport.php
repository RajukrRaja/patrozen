<?php

namespace App\Services\Analytics;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;
use Throwable;

class GoogleAnalyticsReport
{
    public function configured(): bool
    {
        return preg_match('/^\d+$/D', (string) config('visitor-analytics.ga4_property_id')) === 1
            && is_string(config('visitor-analytics.ga4_credentials_path'))
            && is_readable(config('visitor-analytics.ga4_credentials_path'));
    }

    public function report(CarbonImmutable $from, CarbonImmutable $until): array
    {
        if (!$this->configured()) {
            return ['status' => 'not_configured'];
        }

        $property = (string) config('visitor-analytics.ga4_property_id');
        $key = 'visitor-analytics:ga4:'.$property.':'.$from->toDateString().':'.$until->toDateString();

        try {
            return Cache::remember($key, 300, function () use ($property, $from, $until) {
                $response = Http::withToken($this->token())
                    ->acceptJson()
                    ->connectTimeout(3)
                    ->timeout(10)
                    ->post('https://analyticsdata.googleapis.com/v1beta/properties/'.$property.':runReport', [
                        'dateRanges' => [[
                            'startDate' => $from->toDateString(),
                            'endDate' => $until->subDay()->toDateString(),
                        ]],
                        'metrics' => array_map(fn ($name) => ['name' => $name], [
                            'activeUsers', 'sessions', 'screenPageViews', 'keyEvents',
                        ]),
                    ])->throw()->json();

                $values = $response['rows'][0]['metricValues'] ?? [];

                return [
                    'status' => 'connected',
                    'active_users' => (int) ($values[0]['value'] ?? 0),
                    'sessions' => (int) ($values[1]['value'] ?? 0),
                    'pageviews' => (int) ($values[2]['value'] ?? 0),
                    'key_events' => (float) ($values[3]['value'] ?? 0),
                ];
            });
        } catch (Throwable) {
            return ['status' => 'unavailable'];
        }
    }

    private function token(): string
    {
        $credentials = json_decode(
            file_get_contents(config('visitor-analytics.ga4_credentials_path')),
            true,
            32,
            JSON_THROW_ON_ERROR
        );

        if (($credentials['type'] ?? null) !== 'service_account' || empty($credentials['client_email']) || empty($credentials['private_key'])) {
            throw new RuntimeException('Invalid analytics credentials.');
        }

        $key = 'visitor-analytics:ga4-token:'.hash('sha256', $credentials['client_email'].'|'.$credentials['private_key']);

        $encrypted = Cache::remember($key, 3000, function () use ($credentials) {
            $issued = time();
            $header = $this->encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
            $claims = $this->encode(json_encode([
                'iss' => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $issued,
                'exp' => $issued + 3600,
            ], JSON_THROW_ON_ERROR));
            $unsigned = $header.'.'.$claims;

            if (!openssl_sign($unsigned, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Unable to sign analytics credentials.');
            }

            $response = Http::asForm()->connectTimeout(3)->timeout(10)
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $unsigned.'.'.$this->encode($signature),
                ])->throw()->json();

            if (empty($response['access_token']) || !is_string($response['access_token'])) {
                throw new RuntimeException('Analytics token unavailable.');
            }

            return Crypt::encryptString($response['access_token']);
        });

        return Crypt::decryptString($encrypted);
    }

    private function encode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
