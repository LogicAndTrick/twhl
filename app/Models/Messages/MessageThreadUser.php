<?php

namespace App\Models\Messages;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageThreadUser extends ModelWithExtraTypeInfo
{
    protected $table = 'message_thread_users';
    protected $fillable = ['user_id', 'thread_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Messages\MessageThread::class);
    }
}
