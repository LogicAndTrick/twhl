<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompetitionRestrictionGroup extends ModelWithExtraTypeInfo
{
    public $table = 'competition_restriction_groups';
    public $timestamps = false;
    public $fillable = ['title', 'is_multiple'];
    public $visible = ['id', 'title', 'is_multiple'];
    protected $casts = [
        'is_multiple' => 'boolean',
    ];

    public function restrictions(): HasMany
    {
        return $this->hasMany(\App\Models\Competitions\CompetitionRestriction::class, 'group_id');
    }
}
