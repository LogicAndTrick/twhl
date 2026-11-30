<?php

namespace App\Models\Accounts;

use App\Models\Comments\Comment;
use App\Models\ModelWithExtraTypeInfo;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends ModelWithExtraTypeInfo
{
    const string WIKI_OBJECT = 'wo';
    const string WIKI_REVISION = 'wr';
    const string FORUM_THREAD = 'ft';
    const string VAULT_CATEGORY = 'vc';
    const string VAULT_ITEM = 'vi';
    const string NEWS = 'ns';
    const string JOURNAL = 'jn';
    const string POLL = 'po';

    protected $table = 'user_notifications';
    protected $fillable = ['user_id', 'article_type', 'article_id', 'is_unread', 'is_processed', 'stat_hits'];
    public $visible = [];
    protected $casts = [
        'is_processed' => 'boolean',
        'is_unread' => 'boolean',
        'stat_hits' => 'integer',
    ];
    protected $formats = [
        'stat_hits' => 'uint32',
    ];
    protected $appends = ['type_description', 'link'];

    public function getTypeDescriptionAttribute(): string
    {
        switch ($this->article_type) {
            case UserSubscription::WIKI_OBJECT:
                return 'Wiki Comments';
            case UserSubscription::WIKI_REVISION:
                return 'Wiki Page';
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
        $link = '';
        $bookmark = '';

        $id = $this->article_id;
        $post_id = $this->post_id;

        switch ($this->article_type) {
            case UserSubscription::WIKI_OBJECT:
            case UserSubscription::WIKI_REVISION:
                $link = act('wiki', 'view', $id);
                break;
            case UserSubscription::FORUM_THREAD:
                $link = act('thread', 'view', $id) . '?page=last';
                break;
            case UserSubscription::VAULT_CATEGORY:
                $link = act('vault', 'index') . '?cats=' . $id;
                break;
            case UserSubscription::VAULT_ITEM:
                $link = act('vault', 'view', $id);
                break;
            case UserSubscription::NEWS:
                $link = act('news', 'view', $id);
                break;
            case UserSubscription::JOURNAL:
                $link = act('journal', 'view', $id);
                break;
            case UserSubscription::POLL:
                $link = act('poll', 'view', $id);
                break;
        }

        if ($post_id <= 0) return $link;

        switch ($this->article_type) {
            case UserSubscription::WIKI_OBJECT:
            case UserSubscription::VAULT_ITEM:
            case UserSubscription::NEWS:
            case UserSubscription::JOURNAL:
            case UserSubscription::POLL:
                $bookmark = "#comment-$post_id";
                break;
            case UserSubscription::FORUM_THREAD:
                $link = act('thread', 'locate-post', $post_id);
                break;
        }

        return $link . $bookmark;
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

    public static function GetTypeFromCommentType(string $comment_type): string|null
    {
        switch ($comment_type) {
            case Comment::NEWS:
                return UserNotification::NEWS;
            case Comment::JOURNAL:
                return UserNotification::JOURNAL;
            case Comment::VAULT:
                return UserNotification::VAULT_ITEM;
            case Comment::POLL:
                return UserNotification::POLL;
            case Comment::WIKI:
                return UserNotification::WIKI_OBJECT;
            default:
                return null;
        }
    }

    /**
     * Add a notification to all subscribers
     *
     * @param int $notifying_user_id The user who created the post. They will not be notified.
     * @param string $article_type The article type
     * @param int $article_id The article id
     * @param int $post_id The post id
     */
    public static function AddNotification(int $notifying_user_id, string $article_type, int $article_id, int $post_id): void
    {
        $type = $article_type;
        $id = $article_id;
        $user_id = $notifying_user_id;

        DB::statement('
            UPDATE user_notifications
            SET stat_hits = stat_hits + 1
            WHERE user_id != ?
            AND article_id = ?
            AND article_type = ?
            AND is_unread = 1
        ', [$user_id, $id, $type]);

        DB::statement('
            INSERT INTO user_notifications (user_id, article_type, article_id, post_id, stat_hits, is_unread, is_processed, created_at, updated_at)
            SELECT US.user_id, US.article_type, US.article_id, ?, 1, 1, 0, UTC_TIMESTAMP(), UTC_TIMESTAMP()
            FROM user_subscriptions US
            WHERE US.article_type = ? AND US.article_id = ? AND US.user_id != ?
            AND (
                SELECT COUNT(*)
                FROM user_notifications UN
                WHERE UN.user_id = US.user_id
                AND UN.article_id = US.article_id
                AND UN.article_type = US.article_type
                AND UN.is_unread = 1
            ) = 0
        ', [$post_id, $type, $id, $user_id]);
    }

    /**
     * Add notifications for a list of mentioned users
     *
     * @param int[] $user_ids The users who were mentioned
     * @param string $article_type The article type
     * @param int $article_id The article id
     * @param int|null $post_id The post id
     */
    public static function AddMentionNotifications(array $user_ids, string $article_type, int $article_id, int|null $post_id): void
    {
        $type = $article_type;
        $id = $article_id;
        $post = $post_id;

        $user_ids = array_unique($user_ids);
        if (count($user_ids) === 0) return;

        // limit number of notifications in a single post
        $user_ids = array_slice($user_ids, 0, 25);

        /** @var \Illuminate\Database\Eloquent\Collection<int, UserNotification> $existing */
        $existing = UserNotification::query()
            ->where('article_id', $id)
            ->where('article_type', $type)
            ->where('is_unread', 1)
            ->whereIn('user_id', $user_ids)
            ->get();
        $insert = [];

        foreach ($user_ids as $uid) {
            $ex = $existing->firstWhere('user_id', $uid);
            if ($ex) {
                $ex->increment('stat_hits');
            } else {
                $insert[] = [
                    'user_id' => $uid,
                    'article_type' => $type,
                    'article_id' => $id,
                    'post_id' => $post,
                    'stat_hits' => 1,
                    'is_unread' => 1,
                    'is_processed' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        if (count($insert) > 0) {
            DB::table('user_notifications')->insert($insert);
        }
    }
}
