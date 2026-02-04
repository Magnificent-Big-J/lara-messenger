<?php

namespace Rainwaves\LaraMessenger;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Rainwaves\LaraMessenger\Domain\Chat\Contracts\ChatServiceContract;
use Rainwaves\LaraMessenger\Domain\Chat\Models\Conversation;
use Rainwaves\LaraMessenger\Domain\Chat\Policies\ConversationPolicy;
use Rainwaves\LaraMessenger\Domain\Chat\Services\ChatService;

class LaraMessengerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/Config/messengerx.php', 'messengerx');

        $this->app->bind(ChatServiceContract::class, ChatService::class);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/Config/messengerx.php' => config_path('messengerx.php'),
        ], 'messengerx-config');

        $this->publishes([
            __DIR__ . '/Database/migrations' => database_path('migrations'),
        ], 'messengerx-migrations');

        $this->loadMigrationsFrom(__DIR__ . '/Database/migrations');
        $this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
        $this->loadRoutesFrom(__DIR__ . '/Routes/channels.php');

        // Register policy mapping
        Gate::policy(Conversation::class, ConversationPolicy::class);
    }
}
