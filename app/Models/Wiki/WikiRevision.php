<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WikiRevision extends ModelWithExtraTypeInfo
{
    protected $table = 'wiki_revisions';
    protected $fillable = ['object_id', 'user_id', 'slug', 'title', 'content_text', 'content_html', 'content_plain', 'message'];
    public $visible = ['id', 'object_id', 'user_id', 'is_active', 'slug', 'title', 'content_text', 'content_html', 'content_plain', 'message', 'created_at', 'wiki_object', 'user', 'wiki_revision_metas', 'wiki_revision_books', 'wiki_revision_credits'];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public $appends = ['escaped_slug'];

    use SoftDeletes;

    public function wiki_object(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiObject::class, 'object_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function wiki_revision_metas(): HasMany
    {
        return $this->hasMany(\App\Models\Wiki\WikiRevisionMeta::class, 'revision_id');
    }

    public function wiki_revision_books(): HasMany
    {
        return $this->hasMany(\App\Models\Wiki\WikiRevisionBook::class, 'revision_id');
    }

    public function wiki_revision_credits(): HasMany
    {
        return $this->hasMany(\App\Models\Wiki\WikiRevisionCredit::class, 'revision_id');
    }

    public function hasCategories()
    {
        return $this->getMeta(WikiRevisionMeta::CATEGORY, true) !== null;
    }

    public function getCategories()
    {
        return $this->getMeta(WikiRevisionMeta::CATEGORY);
    }

    public function getUpload()
    {
        $id = $this->getMeta(WikiRevisionMeta::UPLOAD_ID, true);
        return $id ? WikiUpload::find($id) : null;
    }

    public function getFileSize()
    {
        return $this->getMeta(WikiRevisionMeta::FILE_SIZE, true);
    }

    public function getImageWidth()
    {
        return $this->getMeta(WikiRevisionMeta::IMAGE_WIDTH, true);
    }

    public function getImageHeight()
    {
        return $this->getMeta(WikiRevisionMeta::IMAGE_HEIGHT, true);
    }

    public function getEmbedSlug()
    {
        if (substr($this->slug, 0, 7) == 'upload:') return substr($this->slug, 7);
        else return $this->slug;
    }

    public function getEscapedSlugAttribute()
    {
        return rawurlencode($this->slug);
    }

    private function getMeta(string $type, bool $first = false)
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

    public function getNiceTitle(WikiObject|null $object = null)
    {
        if (!$object) $object = $this->wiki_object;
        $type_id = $object->type_id;
        if ($type_id == 2) return 'Upload: ' . $this->title;
        if ($type_id == 3) return 'Category: ' . explode(':', $this->title)[1];
        return $this->title;
    }

    public static function CreateSlug(string $text)
    {
        $text = str_ireplace(' ', '_', $text);
        $text = preg_replace('/[^-$_.+!*\'"(),:;<>^{}|~0-9a-z[\]]/si', '', $text);
        return $text;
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
