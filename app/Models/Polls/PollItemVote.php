<?php

namespace App\Models\Polls;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PollItemVote extends ModelWithExtraTypeInfo
{
    protected $table = 'poll_item_votes';
    protected $fillable = ['poll_id', 'item_id', 'user_id'];
    public $timestamps = false;

    /**
     * @return BelongsTo<\App\Models\Polls\Poll, $this>
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Polls\Poll::class);
    }

    /**
     * @return BelongsTo<\App\Models\Polls\PollItem, $this>
     */
    public function poll_item(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Polls\PollItem::class, 'item_id');
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }
}
