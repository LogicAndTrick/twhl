<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WikiObject extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    protected $table = 'wiki_objects';
    protected $fillable = ['type_id', 'permission_id'];
    public $visible = ['id', 'type_id', 'current_revision_id', 'permission_id', 'stat_comments', 'flag_locked', 'created_at', 'updated_at', 'current_revision', 'permission'];
    protected $casts = [
        'flag_locked' => 'boolean',
        'stat_comments' => 'integer',
    ];
    protected $nullable = [
        "permission_id",
    ];

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiRevision, $this>
     */
    public function current_revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'current_revision_id');
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\Permission, $this>
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Permission::class, 'permission_id');
    }

    public function commentsIsLocked(): bool
    {
        return $this->flag_locked;
    }

    public function commentsCanAddMeta(string $meta): bool
    {
        return true;
    }

    public function canEdit(): bool
    {
        if (!$this->permission_id) return true;
        return permission('WikiCreate') && $this->permission && permission($this->permission->name);
    }

    public function canDelete(): bool
    {
        return permission('WikiAdmin');
    }

    public function isProtected(): bool
    {
        return !!$this->permission_id;
    }
}
