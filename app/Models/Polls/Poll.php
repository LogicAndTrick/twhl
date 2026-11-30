<?php

namespace App\Models\Polls;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poll extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    protected $table = 'polls';
    protected $fillable = ['title', 'content_text', 'content_html', 'close_date'];
    protected $casts = [
        'close_date' => 'datetime',
        'flag_locked' => 'boolean',
        'stat_comments' => 'integer',
    ];

    /**
     * @return HasMany<\App\Models\Polls\PollItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(\App\Models\Polls\PollItem::class, 'poll_id');
    }

    /**
     * @return HasMany<\App\Models\Polls\PollItemVote, $this>
     */
    public function votes(): HasMany
    {
        return $this->hasMany(\App\Models\Polls\PollItemVote::class, 'poll_id');
    }

    public function isOpen(): bool
    {
        return !$this->isClosed();
    }

    public function isClosed(): bool
    {
        return $this->close_date->diffInSeconds(null, false) > 0;
    }

    public function commentsIsLocked(): bool
    {
        return $this->flag_locked;
    }

    public function commentsCanAddMeta(string $meta): bool
    {
        return true;
    }
}
