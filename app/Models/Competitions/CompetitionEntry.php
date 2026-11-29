<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompetitionEntry extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    public $table = 'competition_entries';
    public $fillable = ['competition_id', 'user_id', 'title', 'content_html', 'content_text', 'is_hosted_externally', 'file_location'];
    public $visible = ['id', 'competition_id', 'user_id', 'title'];
    protected $casts = [
        'is_hosted_externally' => 'boolean',
    ];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Competitions\Competition::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function result(): HasOne
    {
        return $this->hasOne(\App\Models\Competitions\CompetitionResult::class, 'entry_id');
    }

    public function screenshots(): HasMany
    {
        return $this->hasMany(\App\Models\Competitions\CompetitionEntryScreenshot::class, 'entry_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(\App\Models\Competitions\CompetitionEntryVote::class, 'entry_id');
    }

    public function getLinkUrl(): string
    {
        return $this->is_hosted_externally ? $this->file_location : asset('uploads/competition/entries/' . $this->file_location);
    }
}
