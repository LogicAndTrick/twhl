<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WikiRevisionMeta extends ModelWithExtraTypeInfo
{
    const string CATEGORY = 'c';
    const string LINK = 'l';
    const string IMAGE_WIDTH = 'w';
    const string IMAGE_HEIGHT = 'h';
    const string FILE_SIZE = 's';
    const string UPLOAD_ID = 'u';

    //
    protected $table = 'wiki_revision_metas';
    protected $fillable = ['revision_id', 'key', 'value'];
    public $visible = ['id', 'revision_id', 'key', 'value'];
    public $timestamps = false;

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiRevision, $this>
     */
    public function wiki_revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'revision_id');
    }
}
