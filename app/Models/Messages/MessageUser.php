<?php

namespace App\Models\Messages;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageUser extends ModelWithExtraTypeInfo
{
    protected $table = 'message_users';
    protected $fillable = ['user_id', 'thread_id', 'message_id', 'is_unread'];
    protected $casts = [
        'is_unread' => 'boolean',
    ];
    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Messages\Message::class);
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Messages\MessageThread::class);
    }
}
