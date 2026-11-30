<?php

namespace App\Models;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    protected $table = 'news';
    protected $fillable = ['user_id', 'title', 'content_text', 'content_html', 'stat_comments', 'flag_locked'];
    protected $casts = [
        'flag_locked' => 'boolean',
    ];
    protected $with = ['reactions'];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    /**
     * @return HasMany<\App\Models\Reactions\Reaction, $this>
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(\App\Models\Reactions\Reaction::class, 'entity_id')->withAttributes(['entity_type' => \App\Models\Reactions\Reaction::NEWS]);
    }

    public function commentsIsLocked(): bool
    {
        return $this->flag_locked;
    }

    public function commentsCanAddMeta(string $meta): bool
    {
        return true;
    }
}
