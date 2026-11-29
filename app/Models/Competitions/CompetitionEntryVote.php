<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionEntryVote extends ModelWithExtraTypeInfo
{

    public $table = 'competition_entry_votes';
    public $timestamps = false;
    public $fillable = ['entry_id', 'competition_id', 'user_id'];

    /**
     * @return BelongsTo<\App\Models\Competitions\CompetitionEntry, $this>
     */
    public function entry(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\CompetitionEntry::class, 'entry_id');
    }

    /**
     * @return BelongsTo<\App\Models\Competitions\Competition, $this>
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\Competition::class);
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }
}
