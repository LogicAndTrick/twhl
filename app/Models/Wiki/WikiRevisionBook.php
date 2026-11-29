<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WikiRevisionBook extends ModelWithExtraTypeInfo
{
    protected $table = 'wiki_revision_books';
    protected $fillable = ['revision_id', 'book_name', 'chapter_name', 'chapter_number', 'page_number'];
    public $visible = ['id', 'revision_id', 'book_name', 'chapter_name', 'chapter_number', 'page_number', 'wiki_revision'];
    protected $casts = [
        'chapter_number' => 'integer',
        'page_number' => 'integer',
    ];
    public $timestamps = false;

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiRevision, $this>
     */
    public function wiki_revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'revision_id');
    }
}
