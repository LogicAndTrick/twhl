<?php

namespace App\Models\Vault;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaultItemReview extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    public $table = 'vault_item_reviews';
    public $fillable = [
        'item_id',
        'user_id',
        'comment_id',
        'content_text',
        'content_html',
        'score_architecture',
        'score_texturing',
        'score_ambience',
        'score_lighting',
        'score_gameplay',
        'stat_comments',
        'flag_locked'
    ];
    protected $casts = [
        'score_ambience' => 'decimal:2',
        'score_architecture' => 'decimal:2',
        'score_gameplay' => 'decimal:2',
        'score_lighting' => 'decimal:2',
        'score_texturing' => 'decimal:2',
        'stat_comments' => 'integer',
    ];
    protected $nullable = [
        'comment_id',
    ];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    /**
     * @return BelongsTo<\App\Models\Vault\VaultItem, $this>
     */
    public function vault_item(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vault\VaultItem::class, 'item_id');
    }

    /**
     * @return BelongsTo<\App\Models\Comments\Comment, $this>
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Comments\Comment::class);
    }

    public function getRating(): float
    {
        return (
            $this->score_architecture +
            $this->score_texturing +
            $this->score_ambience +
            $this->score_lighting +
            $this->score_gameplay
        ) / 5;
    }

    public function getStarRating(): int
    {
        $r = (int) ceil($this->getRating() / 2);
        return $r ? $r : 1;
    }

    /**
     * Returns true if this review is editable by the current user.
     * @return bool
     */
    public function isEditable(): bool
    {
        $user = Auth::user();
        return $user && (Auth::id() == $this->user_id || permission('VaultAdmin'));
    }
}
