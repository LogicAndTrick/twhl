<?php

namespace App\Models\Vault;

use App\Models\Comments\CommentMeta;
use App\Models\ModelWithExtraTypeInfo;
use App\Models\Reactions\Reaction;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class VaultItem extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    public $table = 'vault_items';
    public $fillable = [
        'user_id',
        'engine_id',
        'game_id',
        'category_id',
        'type_id',
        'license_id',
        'name',
        'content_text',
        'content_html',
        'is_hosted_externally',
        'file_location',
        'file_size',
        'link_broken',
        'flag_notify',
        'flag_ratings',
        'stat_views',
        'stat_downloads',
        'stat_ratings',
        'stat_comments',
        'stat_average_rating',
        'version'
    ];
    public $visible = [
        'id',
        'user_id',
        'engine_id',
        'game_id',
        'category_id',
        'type_id',
        'license_id',
        'name',
        'content_text',
        'content_html',
        'is_hosted_externally',
        'file_location',
        'file_size',
        'link_broken',
        'flag_ratings',
        'stat_views',
        'stat_downloads',
        'stat_ratings',
        'stat_comments',
        'stat_average_rating',
        'created_at',
        'updated_at',
        'vault_screenshots',
        'user',
        'engine',
        'game',
        'license',
        'vault_category',
        'vault_type',
        'vault_includes',
        'vault_item_reviews',
        'motms'
    ];
    protected $casts = [
        'file_size' => 'integer',
        'flag_ratings' => 'boolean',
        'is_hosted_externally' => 'boolean',
        'link_broken' => 'boolean',
        'stat_average_rating' => 'decimal:2',
        'stat_comments' => 'integer',
        'stat_downloads' => 'integer',
        'stat_ratings' => 'integer',
        'stat_views' => 'integer',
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
     * @return BelongsTo<\App\Models\Engine, $this>
     */
    public function engine(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Engine::class);
    }

    /**
     * @return BelongsTo<\App\Models\Game, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Game::class);
    }

    /**
     * @return BelongsTo<\App\Models\License, $this>
     */
    public function license(): BelongsTo
    {
        return $this->belongsTo(\App\Models\License::class);
    }

    /**
     * @return BelongsTo<\App\Models\Vault\VaultCategory, $this>
     */
    public function vault_category(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vault\VaultCategory::class, 'category_id');
    }

    /**
     * @return BelongsTo<\App\Models\Vault\VaultType, $this>
     */
    public function vault_type(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vault\VaultType::class, 'type_id');
    }

    /**
     * @return HasMany<\App\Models\Vault\VaultItemInclude, $this>
     */
    public function vault_item_includes(): HasMany
    {
        return $this->hasMany(\App\Models\Vault\VaultItemInclude::class, 'item_id');
    }

    /**
     * @return BelongsToMany<\App\Models\Vault\VaultInclude, $this>
     */
    public function vault_includes(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Vault\VaultInclude::class, 'vault_item_includes', 'item_id', 'include_id');
    }

    /**
     * @return HasMany<\App\Models\Vault\VaultScreenshot, $this>
     */
    public function vault_screenshots(): HasMany
    {
        return $this->hasMany(\App\Models\Vault\VaultScreenshot::class, 'item_id');
    }

    /**
     * @return HasMany<\App\Models\Vault\VaultItemReview, $this>
     */
    public function vault_item_reviews(): HasMany
    {
        return $this->hasMany(\App\Models\Vault\VaultItemReview::class, 'item_id');
    }

    /**
     * @return HasMany<\App\Models\Vault\Motm, $this>
     */
    public function motms(): HasMany
    {
        return $this->hasMany(\App\Models\Vault\Motm::class, 'item_id');
    }

    /**
     * @return HasMany<\App\Models\Reactions\Reaction, $this>
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(\App\Models\Reactions\Reaction::class, 'entity_id')->withAttributes(['entity_type' => Reaction::VAULT_ITEM]);
    }

    public function hasPrimaryScreenshot(): bool
    {
        return $this->getPrimaryScreenshot() != null;
    }

    public function getPrimaryScreenshot(): VaultScreenshot|null
    {
        $pri = Arr::first($this->vault_screenshots, function ($x, $i) {
            return $x->is_primary > 0;
        });
        if (!$pri && $this->vault_screenshots->count() > 0) $pri = $this->vault_screenshots[0];
        return $pri;
    }

    public function getThumbnailAsset(): string
    {
        $ps = $this->getPrimaryScreenshot();
        return $ps == null
            ? 'images/no-screenshot-320.png'
            : 'uploads/vault/' . $this->getPrimaryScreenshot()->image_small;
    }

    public function getMediumAsset(): string
    {
        $ps = $this->getPrimaryScreenshot();
        return $ps == null
            ? 'images/no-screenshot-640.png'
            : 'uploads/vault/' . $this->getPrimaryScreenshot()->image_medium;
    }

    public function getDownloadUrl(): string
    {
        if ($this->is_hosted_externally) return $this->file_location;
        else return Storage::cloud()->url('uploads/vault/items/' . $this->file_location) . '?v=' . $this->version;
    }

    public function getServerFilePath(): string
    {
        if ($this->is_hosted_externally) return '';
        else return public_path('uploads/vault/items/' . $this->file_location);
    }

    /**
     * @return list<string>
     */
    public function getRatingStars(): array
    {
        $score = $this->stat_average_rating;
        $rounded = ceil($score * 2) / 2; // Round up to closest 0.5

        $full = floor($rounded);
        $half = $rounded - $full > 0;
        $empty = 5 - ceil($rounded);

        $stars = [];

        for ($i = 0; $i < $full; $i++) $stars[] = 'full';
        if ($half) $stars[] = 'half';
        for ($i = 0; $i < $empty; $i++) $stars[] = 'empty';

        return $stars;
    }

    public function reviewsAllowed(): bool
    {
        if (!$this->flag_ratings) return false; // Can't review if you can't rate
        if ($this->category_id != 2) return false; // Only completed stuff can be reviewed
        if ($this->type_id != 1 && $this->type_id != 4) return false; // Only maps and mods can be reviewed
        return true;
    }

    public function hasReviews(): bool
    {
        return $this->vault_item_reviews->count() > 0;
    }

    /**
     * Returns true if this item is editable by the current user.
     * @return bool
     */
    public function isEditable(): bool
    {
        $user = Auth::user();
        return $user && (Auth::id() == $this->user_id || permission('VaultAdmin'));
    }

    /**
     * Returns true if this item can be reviewed
     * @return bool
     */
    public function canReview(): bool
    {
        if (!$this->reviewsAllowed()) return false;
        $user = Auth::user();
        return $user && (Auth::id() != $this->user_id && permission('VaultCreate'));
    }

    public function commentsIsLocked(): bool
    {
        return false;
    }

    public function commentsCanAddMeta(string $meta): bool
    {
        if (!Auth::check() || Auth::id() == $this->user_id) return false;

        switch ($meta) {
            case CommentMeta::RATING:
                return $this->flag_ratings;
        }
        return true;
    }
}
