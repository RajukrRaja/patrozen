
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google_analytics' => ['measurement_id' => env('GOOGLE_ANALYTICS_MEASUREMENT_ID')],
    'google_ads' => [
        'conversion_id' => env('GOOGLE_ADS_CONVERSION_ID'),
        'conversion_label' => env('GOOGLE_ADS_CONVERSION_LABEL'),
    ],
    'search_console' => ['verification' => env('GOOGLE_SITE_VERIFICATION')],

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
        'timeout' => (int) env('AI_CHAT_TIMEOUT', 30),
        'connect_timeout' => (int) env('AI_CHAT_CONNECT_TIMEOUT', 5),
        'max_output_tokens' => (int) env('GEMINI_MAX_OUTPUT_TOKENS', 1024),
    ],

];
