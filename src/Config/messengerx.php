<?php


return [
    'route_prefix' => env('MESSENGERX_PREFIX', 'api/v1/chat'),

    // Use the API group so Sanctum can treat SPA cookie sessions as stateful.
    // This ensures EnsureFrontendRequestsAreStateful + session middleware run.
    'middleware' => ['api', 'auth:sanctum'],

    'user_model' => \App\Models\User::class,

    'tables' => [
        'conversations' => 'conversations',
        'conversation_members' => 'conversation_members',
        'messages' => 'messages',
    ],

    // Optional: enable later if you want to integrate media attachments
    'attachments' => [
        'enabled' => false,
    ],

    // Presence / status tracking
    'presence' => [
        'cache_prefix' => 'messengerx:presence:',
        'ttl_minutes' => 60 * 24 * 7, // keep status for 7 days
        'default_status' => 'online',
        'allowed_statuses' => ['online', 'away', 'busy', 'offline'],
    ],
];
