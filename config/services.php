<?php

declare(strict_types=1);

return [
    'trustedproxy' => [
        'proxies' => env('TRUSTED_PROXIES'),
        'headers' => \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR | \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST | \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT | \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO | \Illuminate\Http\Request::HEADER_X_FORWARDED_AWS_ELB,
    ],
    'hashing' => [
        'driver' => 'bcrypt',
        'bcrypt' => [
            'rounds' => env('BCRYPT_ROUNDS', 12),
            'verify' => true,
        ],
        'argon' => [
            'memory' => 65536,
            'threads' => 1,
            'time' => 4,
            'verify' => true,
        ],
    ],
    'broadcasting' => [
        'default' => env('BROADCAST_CONNECTION', 'log'),
        'connections' => [
            'reverb' => [
                'driver' => 'reverb',
                'key' => env('REVERB_APP_KEY'),
                'secret' => env('REVERB_APP_SECRET'),
                'app_id' => env('REVERB_APP_ID'),
                'options' => [
                    'host' => env('REVERB_HOST'),
                    'port' => env('REVERB_PORT', 443),
                    'scheme' => env('REVERB_SCHEME', 'https'),
                    'useTLS' => env('REVERB_SCHEME', 'https') === 'https',
                ],
                'client_options' => [
                ],
            ],
            'pusher' => [
                'driver' => 'pusher',
                'key' => env('PUSHER_APP_KEY'),
                'secret' => env('PUSHER_APP_SECRET'),
                'app_id' => env('PUSHER_APP_ID'),
                'options' => [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'host' => env('PUSHER_HOST') ?: 'api-'.env('PUSHER_APP_CLUSTER', 'mt1').'.pusher.com',
                    'port' => env('PUSHER_PORT', 443),
                    'scheme' => env('PUSHER_SCHEME', 'https'),
                    'encrypted' => true,
                    'useTLS' => env('PUSHER_SCHEME', 'https') === 'https',
                ],
                'client_options' => [
                ],
            ],
            'ably' => [
                'driver' => 'ably',
                'key' => env('ABLY_KEY'),
            ],
            'log' => [
                'driver' => 'log',
            ],
            'null' => [
                'driver' => 'null',
            ],
        ],
    ],
    'services' => [
        'postmark' => [
            'token' => env('POSTMARK_TOKEN'),
        ],
        'ses' => [
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        ],
        'resend' => [
            'key' => env('RESEND_KEY'),
        ],
        'slack' => [
            'notifications' => [
                'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
                'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
            ],
        ],
        'google' => [
            'maps' => [
                'api_key' => env('GOOGLE_MAPS_API_KEY'),
            ],
        ],
    ],
    'logging' => [
        'deprecations' => [
            'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
            'trace' => false,
        ],
    ],
];
