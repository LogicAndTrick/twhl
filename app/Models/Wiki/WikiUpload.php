<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WikiUpload extends ModelWithExtraTypeInfo
{
    protected $table = 'wiki_uploads';
    protected $fillable = ['object_id', 'revision_id', 'extension'];

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiRevision, $this>
     */
    public function revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'revision_id');
    }

    public function isEmbeddable(): bool
    {
        return $this->extension == 'jpg'
            || $this->extension == 'jpeg'
            || $this->extension == 'png'
            || $this->extension == 'gif'
            || $this->extension == 'mp3'
            || $this->extension == 'mp4';
    }

    public function isImage(): bool
    {
        return $this->extension == 'jpg'
            || $this->extension == 'jpeg'
            || $this->extension == 'png'
            || $this->extension == 'gif';
    }

    public function isVideo(): bool
    {
        return $this->extension == 'mp4';
    }

    public function isAudio(): bool
    {
        return $this->extension == 'mp3';
    }

    public function getServerFileName(): string
    {
        return public_path($this->getRelativePath());
    }

    public function getEmbeddableFileName(): string
    {
        return act('wiki', 'embed', $this->revision?->getEmbedSlug() ?? '_unknown');
    }

    public function getResourceFileName(): string
    {
        return asset($this->getRelativePath());
    }

    public function getRelativePath(): string
    {
        $sub = $this->getRelativeDirectoryName();
        $fil = $this->getFileName();
        return "{$sub}/{$fil}";
    }

    public function getFileName(): string
    {
        return "{$this->id}.{$this->extension}";
    }

    public function getRelativeDirectoryName(): string
    {
        $sub = strval($this->id)[0];
        return "uploads/wiki/{$sub}";
    }

    /**
     * @return list<string>
     */
    public static function getAllowedExtensions(): array
    {
        $exts = ['jpg', 'jpeg', 'png', 'gif', 'mp3', 'mp4'];
        if (permission('WikiAdmin')) $exts = array_merge($exts, ['zip', 'rar', '7z', 'exe', 'msi']);
        return $exts;
    }

    /**
     * @return list<string>
     */
    public static function getAllowedMimeTypes(): array
    {
        $exts = ['image/jpeg', 'image/png', 'image/gif', 'audio/mpeg', 'audio/mp3', 'video/mp4', 'application/mp4'];
        if (permission('WikiAdmin')) $exts = array_merge($exts, ['application/zip', 'application/x-zip-compressed', 'application/x-rar-compressed', 'application/vnd.rar', 'application/x-7z-compressed', 'application/x-msdownload', 'application/x-dosexec', 'application/x-ole-storage']);
        return $exts;
    }

    public static function getMaxFileSizeMb(): int
    {
        return permission('WikiAdmin') ? 64 : 4;
    }
}
