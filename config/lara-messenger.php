<?php


return [
    'route_prefix' => env('LARA_MESSENGER_PREFIX', 'api/v1/chat'),

    // session auth -> usually ['auth'] or ['auth:sanctum'] depending on your stack
    'middleware' => ['auth'],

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
];
