<?php

return [
    'github' => [
        'app_id' => env('GITHUB_APP_ID'),
        'private_key' => env('GITHUB_PRIVATE_KEY'),
        'webhook_secret' => env('GITHUB_WEBHOOK_SECRET'),
        'organization' => env('GITHUB_ORGANIZATION', 'aicompany'),
    ],
    'cursor' => [
        'api_key' => env('CURSOR_API_KEY'),
        'api_url' => env('CURSOR_API_URL', 'https://api.cursor.com'),
    ],
    'hostinger' => [
        'api_token' => env('HOSTINGER_API_TOKEN'),
        'ssh_host' => env('HOSTINGER_SSH_HOST'),
        'ssh_user' => env('HOSTINGER_SSH_USER', 'root'),
    ],
];
