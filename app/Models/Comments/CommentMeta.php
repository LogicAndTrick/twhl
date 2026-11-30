<?php

namespace App\Models\Comments;

use App\Models\ModelWithExtraTypeInfo;

class CommentMeta extends ModelWithExtraTypeInfo
{
    const string RATING = 'r';
    const string TEMPLATE = 't';
    const string TEMPLATE_ARTICLE_TYPE = 'a';
    const string TEMPLATE_ARTICLE_ID = 'i';

    protected $table = 'comment_metas';
    protected $fillable = ['comment_id', 'key', 'value'];
    public $visible = ['comment_id', 'key', 'value'];
    public $timestamps = false;

    /**
     * Get the meta keys for a given article type.
     *
     * @param string $article_type
     * @return list<string>
     */
    public static function GetMetaFor(string $article_type): array
    {
        switch ($article_type) {
            case Comment::VAULT:
                return [CommentMeta::RATING];
            default:
                return [];
        }
    }
}
