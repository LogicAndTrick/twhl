<?php

namespace App\Models\Messages;

use App\Models\ModelWithExtraTypeInfo;
use Auth;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MessageThread extends ModelWithExtraTypeInfo
{
    protected $table = 'message_threads';
    protected $fillable = ['user_id', 'subject', 'last_message_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Accounts\User::class, 'message_thread_users', 'thread_id', 'user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(\App\Models\Messages\Message::class, 'thread_id');
    }

    public function last_message(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Messages\Message::class, 'last_message_id');
    }

    public function canView(): bool
    {
        return Auth::user() && (permission('Admin') || $this->participants->contains(Auth::user()->id));
    }
}
