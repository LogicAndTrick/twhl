<?php

namespace App\Models\Messages;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Message extends ModelWithExtraTypeInfo
{
    protected $table = 'messages';
    protected $fillable = ['user_id', 'thread_id', 'content_text', 'content_html'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Messages\MessageThread::class);
    }

    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Accounts\User::class, 'message_users', 'message_id', 'user_id');
    }
}
