<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WikiRevision extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    protected $table = 'wiki_revisions';
    protected $fillable = ['object_id', 'user_id', 'is_active', 'slug', 'title', 'content_text', 'content_html', 'content_plain', 'message'];
    public $visible = ['id', 'object_id', 'user_id', 'is_active', 'slug', 'title', 'content_text', 'content_html', 'content_plain', 'message', 'created_at', 'wiki_object', 'user', 'wiki_revision_metas', 'wiki_revision_books', 'wiki_revision_credits'];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public $appends = ['escaped_slug'];

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiObject, $this>
     */
    public function wiki_object(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiObject::class, 'object_id');
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    /**
     * @return HasMany<\App\Models\Wiki\WikiRevisionMeta, $this>
     */
    public function wiki_revision_metas(): HasMany
    {
        return $this->hasMany(\App\Models\Wiki\WikiRevisionMeta::class, 'revision_id');
    }

    /**
     * @return HasMany<\App\Models\Wiki\WikiRevisionBook, $this>
     */
    public function wiki_revision_books(): HasMany
    {
        return $this->hasMany(\App\Models\Wiki\WikiRevisionBook::class, 'revision_id');
    }

    /**
     * @return HasMany<\App\Models\Wiki\WikiRevisionCredit, $this>
     */
    public function wiki_revision_credits(): HasMany
    {
        return $this->hasMany(\App\Models\Wiki\WikiRevisionCredit::class, 'revision_id');
    }

    public function hasCategories(): bool
    {
        return $this->getMeta(WikiRevisionMeta::CATEGORY, true) !== null;
    }

    /**
     * @return list<string>
     */
    public function getCategories(): array
    {
        return $this->getMeta(WikiRevisionMeta::CATEGORY);
    }

    public function getUpload(): WikiUpload|null
    {
        $id = $this->getMeta(WikiRevisionMeta::UPLOAD_ID, true);
        return $id ? WikiUpload::find($id) : null;
    }

    public function getFileSize(): string|null
    {
        return $this->getMeta(WikiRevisionMeta::FILE_SIZE, true);
    }

    public function getImageWidth(): string|null
    {
        return $this->getMeta(WikiRevisionMeta::IMAGE_WIDTH, true);
    }

    public function getImageHeight(): string|null
    {
        return $this->getMeta(WikiRevisionMeta::IMAGE_HEIGHT, true);
    }

    public function getEmbedSlug(): string
    {
        if (substr($this->slug, 0, 7) == 'upload:') return substr($this->slug, 7);
        else return $this->slug;
    }

    public function getEscapedSlugAttribute(): string
    {
        return rawurlencode($this->slug);
    }

    /**
     * @param string $type
     * @param bool $first
     * @return ($first is true ? string|null : list<string>)
     */
    private function getMeta(string $type, bool $first = false): array|string|null
    {
        $r = [];
        foreach ($this->wiki_revision_metas as $meta) {
            if ($meta->key != $type) continue;
            if ($first) return $meta->value;
            else $r[] = $meta->value;
        }
        if ($first) return null;
        return $r;
    }

    public function getNiceTitle(WikiObject|null $object = null): string
    {
        if (!$object) $object = $this->wiki_object;
        if (!$object) return $this->title;
        $type_id = $object->type_id;
        if ($type_id == 2) return 'Upload: ' . $this->title;
        if ($type_id == 3) return 'Category: ' . explode(':', $this->title)[1];
        return $this->title;
    }

    public static function CreateSlug(string $text): string
    {
        $text = str_ireplace(' ', '_', $text);
        $text = preg_replace('/[^-$_.+!*\'"(),:;<>^{}|~0-9a-z[\]]/si', '', $text);
        return $text ?? '';
    }

    public static function disallowedTitleCharacters(): string
    {
        return '[]#|';
    }
    public static function titleContainsDisallowedCharacters(string $title): bool
    {
        return array_any(
            str_split(WikiRevision::disallowedTitleCharacters()),
            fn($char) => str_contains($title, $char)
        );
    }
}
