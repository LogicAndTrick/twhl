<?php

namespace App\Models\Accounts;

use App\Models\ModelWithExtraTypeInfo;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSubscription extends ModelWithExtraTypeInfo
{
    const string WIKI_OBJECT = 'wo';
    const string WIKI_REVISION = 'wr';
    const string FORUM_THREAD = 'ft';
    const string VAULT_CATEGORY = 'vc';
    const string VAULT_ITEM = 'vi';
    const string NEWS = 'ns';
    const string JOURNAL = 'jn';
    const string POLL = 'po';

    public static function getSubscription(User|null $user, string $article_type, int $article_id, bool $clear = false): UserSubscription|null
    {
        if (!$user || !$user->id) return null;

        $ty = $article_type;
        $sub = UserSubscription::whereUserId($user->id)
            ->whereArticleType($ty)
            ->whereArticleId($article_id)
            ->first();
        if ($sub && $clear) {
            DB::statement('CALL clear_user_notifications(?, ?, ?);', [$user->id, $ty, $article_id]);
        }
        return $sub;
    }

    protected $table = 'user_subscriptions';
    protected $fillable = ['user_id', 'article_type', 'article_id', 'send_email', 'send_push_notification', 'is_own_article'];
    public $visible = [];
    protected $casts = [
        'is_own_article' => 'boolean',
        'send_email' => 'boolean',
        'send_push_notification' => 'boolean',
    ];
    public $timestamps = false;
    protected $appends = ['type_description', 'link'];

    public function getTypeDescriptionAttribute(): string
    {
        switch ($this->article_type) {
            case UserSubscription::WIKI_OBJECT:
                return 'Wiki Comments';
            case UserSubscription::WIKI_REVISION:
                return 'Wiki Revisions';
            case UserSubscription::FORUM_THREAD:
                return 'Forum Thread';
            case UserSubscription::VAULT_CATEGORY:
                return 'Vault Category';
            case UserSubscription::VAULT_ITEM:
                return 'Vault Item';
            case UserSubscription::NEWS:
                return 'News Article';
            case UserSubscription::JOURNAL:
                return 'Journal';
            case UserSubscription::POLL:
                return 'Poll';
            default:
                return 'Unknown';
        }
    }

    public function getLinkAttribute(): string
    {
        $id = $this->article_id;
        switch ($this->article_type) {
            case UserSubscription::WIKI_OBJECT:
            case UserSubscription::WIKI_REVISION:
                return act('wiki', 'view', $id);
            case UserSubscription::FORUM_THREAD:
                return act('thread', 'view', $id) . '?page=last';
            case UserSubscription::VAULT_CATEGORY:
                return act('vault', 'index') . '?cats=' . $id;
            case UserSubscription::VAULT_ITEM:
                return act('vault', 'view', $id);
            case UserSubscription::NEWS:
                return act('news', 'view', $id);
            case UserSubscription::JOURNAL:
                return act('journal', 'view', $id);
            case UserSubscription::POLL:
                return act('poll', 'view', $id);
            default:
                return 'Unknown';
        }
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    /**
     * @return BelongsTo<\App\Models\Wiki\WikiRevision, $this>
     */
    public function wiki_revision(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Wiki\WikiRevision::class, 'article_id', 'id');
    }

    /**
     * @return BelongsTo<\App\Models\Forums\ForumThread, $this>
     */
    public function forum_thread(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Forums\ForumThread::class, 'article_id', 'id');
    }
}
