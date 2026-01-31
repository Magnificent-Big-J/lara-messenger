# Rainwaves Lara Messenger

**Package:** `rainwaves/lara-messenger`  
A reusable, Teams-like messaging backend for Laravel 11+ applications.

Built following Rainwaves conventions (Domain-first architecture), this package provides **direct messages**, **group conversations**, **unread tracking**, and **real-time broadcasting**, designed to plug cleanly into SPA admin templates such as the **Materialize VueJS Laravel Admin Template**.

---

## Features

- Direct conversations (1-to-1)
- Group conversations (teams / channels)
- Message history with pagination
- Unread tracking (`last_read_at`)
- Secure, member-only access
- Domain-driven structure
- Service + Interface (SOLID)
- DTOs, Requests, Resources
- Laravel Policies
- Real-time broadcasting (`MessageSent`)
- Configurable routes, middleware & tables

---

## Requirements

- PHP 8.2+
- Laravel 11+
- Session authentication (`auth`) or Sanctum (`auth:sanctum`)
- Realtime (optional but recommended):
    - Laravel Reverb (recommended)
    - OR Pusher / Ably
    - Frontend: laravel-echo + pusher-js

---

## Installation

### Local / Monorepo Installation

Add the package as a path repository in your host app’s `composer.json`:

```json
{
  "repositories": [
    { "type": "path", "url": "packages/rainwaves/lara-messenger" }
  ],
  "require": {
    "rainwaves/lara-messenger": "*"
  }
}
```

Run:

```bash
composer update
```

---

## Publish Configuration & Migrations

```bash
php artisan vendor:publish --tag=messengerx-config
php artisan vendor:publish --tag=messengerx-migrations
php artisan migrate
```

---

## Configuration

File: `config/messengerx.php`

```php
return [
    'route_prefix' => env('MESSENGERX_PREFIX', 'api/v1/chat'),

    // Session auth by default
    // Change to ['auth:sanctum'] if using Sanctum SPA auth
    'middleware' => ['auth'],

    'user_model' => \App\Models\User::class,

    'tables' => [
        'conversations' => 'conversations',
        'conversation_members' => 'conversation_members',
        'messages' => 'messages',
    ],
];
```

---

## API Endpoints

All endpoints are prefixed with the configured route prefix.

- GET `/api/v1/chat/sidebar?q=`
- POST `/api/v1/chat/direct` `{ user_id }`
- POST `/api/v1/chat/groups` `{ name, user_ids: [] }`
- GET `/api/v1/chat/conversations/{id}/messages`
- POST `/api/v1/chat/conversations/{id}/messages`
- POST `/api/v1/chat/conversations/{id}/read`

---

## Realtime Broadcasting

### Channel

```
private-conversation.{conversationId}
```

### Event

```
MessageSent
```

Only conversation members may subscribe to the channel.

---

## Roadmap

- Attachments (Spatie Media Library)
- Typing indicators
- Presence (online/offline)
- Message reactions
- Threads / replies
- Search

---

## License

MIT © Rainwaves

## ❤️ Credits

Built by **Rainwaves**  
