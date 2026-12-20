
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

    /*
    |--------------------------------------------------------------------------
    | Patrozen AI Chat Service
    |--------------------------------------------------------------------------
    */

    'ai_chat' => [
        'url' => env(
            'AI_CHAT_API_URL',
            'https://vaionex19.com/api/chat'
        ),

        'timeout' => (int) env('AI_CHAT_TIMEOUT', 30),

        'connect_timeout' => (int) env('AI_CHAT_CONNECT_TIMEOUT', 5),
    ],

];
