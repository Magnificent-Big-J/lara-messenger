<?php

namespace Rainwaves\LaraMessenger\Domain\Chat\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['conversation_id', 'user_id', 'type', 'body'];

    public function getTable(): string
    {
        return config('messengerx.tables.messages');
    }
}
