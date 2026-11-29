<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionEntryScreenshot extends ModelWithExtraTypeInfo
{
    public $table = 'competition_entry_screenshots';
    public $timestamps = false;
    public $fillable = ['entry_id', 'image_thumb', 'image_full'];

    /**
     * @return BelongsTo<\App\Models\Competitions\CompetitionEntry, $this>
     */
    public function entry(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\CompetitionEntry::class, 'entry_id');
    }
}
