<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionRule extends ModelWithExtraTypeInfo
{
    public $table = 'competition_rules';
    public $timestamps = false;
    public $fillable = ['competition_id', 'restriction_id'];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\Competition::class);
    }

    public function restriction(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\CompetitionRestriction::class, 'restriction_id');
    }
}
