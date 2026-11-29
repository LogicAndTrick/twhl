<?php namespace App\Models\Comments;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommentArticle extends ModelWithExtraTypeInfo {

	protected $table = 'comment_articles';
    protected $casts = [
        'stat_comments' => 'integer',
    ];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }
}
