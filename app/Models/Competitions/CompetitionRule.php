<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionRule extends ModelWithExtraTypeInfo
{
    public $table = 'competition_rules';
    public $timestamps = false;
    public $fillable = ['competition_id', 'restriction_id'];

    /**
     * @return BelongsTo<\App\Models\Competitions\Competition, $this>
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\Competition::class);
    }

    /**
     * @return BelongsTo<\App\Models\Competitions\CompetitionRestriction, $this>
     */
    public function restriction(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\CompetitionRestriction::class, 'restriction_id');
    }
}
