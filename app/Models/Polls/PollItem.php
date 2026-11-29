<?php

namespace App\Models\Polls;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PollItem extends ModelWithExtraTypeInfo
{
    protected $table = 'poll_items';
    protected $fillable = ['poll_id', 'text', 'stat_votes'];
    protected $casts = [
        'stat_votes' => 'integer',
    ];
    protected $formats = [
        'stat_votes' => 'uint32',
    ];
    public $timestamps = false;

    /**
     * @return BelongsTo<\App\Models\Polls\Poll, $this>
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Polls\Poll::class);
    }

    /**
     * @return HasMany<\App\Models\Polls\PollItemVote, $this>
     */
    public function votes(): HasMany
    {
        return $this->hasMany(\App\Models\Polls\PollItemVote::class, 'item_id');
    }
}
