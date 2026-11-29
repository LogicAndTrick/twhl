<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WikiRevisionMeta extends ModelWithExtraTypeInfo
{
    const CATEGORY = 'c';
    const LINK = 'l';
    const IMAGE_WIDTH = 'w';
    const IMAGE_HEIGHT = 'h';
    const FILE_SIZE = 's';
    const UPLOAD_ID = 'u';

    //
    protected $table = 'wiki_revision_metas';
    protected $fillable = ['revision_id', 'key', 'value'];
    public $visible = ['id', 'revision_id', 'key', 'value'];
    public $timestamps = false;

    public function wiki_revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'revision_id');
    }
}
