<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitionRestriction extends ModelWithExtraTypeInfo
{
    public $table = 'competition_restrictions';
    public $timestamps = false;
    public $fillable = ['group_id', 'content_text', 'content_html'];
    public $visible = ['id', 'group_id', 'content_text', 'content_html', 'group'];

    /**
     * @return BelongsTo<\App\Models\Competitions\CompetitionRestrictionGroup, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\CompetitionRestrictionGroup::class, 'group_id');
    }
}
