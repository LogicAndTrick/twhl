<?php

namespace App\Models\Wiki;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WikiRevisionCredit extends ModelWithExtraTypeInfo
{
    const string CREDIT = 'c';
    const string ARCHIVE = 'a';
    const string FULL = 'f';

    protected $table = 'wiki_revision_credits';
    protected $fillable = ['type', 'revision_id', 'description', 'user_id', 'name', 'url', 'wayback_url'];
    public $visible = ['id', 'type', 'revision_id', 'description', 'user_id', 'name', 'url', 'wayback_url', 'user'];
    protected $nullable = [
        'name',
        'url',
        'user_id',
        'wayback_url',
    ];
    public $timestamps = false;

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiRevision, $this>
     */
    public function wiki_revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'revision_id');
    }
    
    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }
}
