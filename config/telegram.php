<?php

return [
    'default' => 'mybot',

    'bots' => [
        'mybot' => [
            'token' => env('TELEGRAM_BOT_TOKEN', ''),
            'username' => env('TELEGRAM_BOT_USERNAME', 'handshake_bets_bot'),
            'certificate_path' => env('TELEGRAM_CERTIFICATE_PATH', ''),
            'webhook_url' => env('APP_URL', '') . '/telegram/webhook',
            'async_requests' => false,
            'http_client_handler' => null,
            'base_bot_url' => null,
            'resolve_command_dependencies' => true,
            'commands' => [],
        ],
    ],
];
