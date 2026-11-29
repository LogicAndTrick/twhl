<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionEngine extends ModelWithExtraTypeInfo
{
    public $table = 'competition_engines';
    public $timestamps = false;
    public $fillable = ['engine_id', 'competition_id'];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\Competition::class);
    }

    public function engine(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Engine::class);
    }
}
