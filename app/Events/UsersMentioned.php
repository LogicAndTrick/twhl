<?php

namespace App\Events;

use App\Events\Event;
use App\Models\Accounts\User;
use App\Models\Accounts\UserNotification;
use App\Models\Forums\ForumPost;
use App\Models\Journal;
use App\Models\News;
use App\Models\Vault\VaultItem;
use App\Models\Comments\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Queue\SerializesModels;
use LogicAndTrick\WikiCodeParser\ParseResult;

class UsersMentioned extends Event
{
    use SerializesModels;

    public int $notifyingUserId;
    /** @var list<int> */
    public array $userIds;
    public string $articleType;
    public int $articleId;
    public int $postId;

    /**
     * @param int $notifyingUserId
     * @param list<int> $notifiedUserIds
     * @param string $articleType
     * @param int $articleId
     * @param int $postId
     */
    public function __construct(int $notifyingUserId, array $notifiedUserIds, string $articleType, int $articleId, int $postId)
    {
        $this->notifyingUserId = $notifyingUserId;
        $this->userIds = $notifiedUserIds;
        $this->articleType = $articleType;
        $this->articleId = $articleId;
        $this->postId = $postId;
    }

    /**
     * Fire an instance of this event if there are any mentions in the WikiCode parse result.
     * You need to save the model instance before calling this!
     */
    public static function fire(ParseResult $result, ForumPost|Journal|News|VaultItem|Comment $model): void
    {
        $mention = self::create($result, $model);
        if ($mention) event($mention);
    }

    /**
     * Create a new instance from a WikiCode parse result.
     * You need to save the model instance before calling this!
     */
    public static function create(
        ParseResult $result,
        ForumPost|Journal|News|VaultItem|Comment $model
    ): UsersMentioned|null {
        $articleType = null;
        $articleId = null;
        $postId = null;

        if ($model instanceof ForumPost) {
            $articleType = UserNotification::FORUM_THREAD;
            $articleId = $model->thread_id;
            $postId = $model->id;
        } elseif ($model instanceof Journal) {
            $articleType = UserNotification::JOURNAL;
            $articleId = $model->id;
            $postId = 0;
        } elseif ($model instanceof News) {
            $articleType = UserNotification::NEWS;
            $articleId = $model->id;
            $postId = 0;
        } elseif ($model instanceof VaultItem) {
            $articleType = UserNotification::VAULT_ITEM;
            $articleId = $model->id;
            $postId = 0;
        } elseif ($model instanceof Comment) {
            $articleType = UserNotification::GetTypeFromCommentType($model->article_type);
            $articleId = $model->article_id;
            $postId = $model->id;
        }

        if (!$articleType || !$articleId) return null;

        $usernames = [];
        foreach ($result->GetMetadata() as $md) {
            if ($md['key'] === 'Mention' && is_string($md['value'])) {
                $usernames[] = (string) $md['value'];
            }
        }
        if (count($usernames) === 0 || !Auth::check()) return null;

        $userIds = array_values(User::query()->toBase()->whereIn('name', $usernames)->pluck('id')->map(fn ($id) => (int) $id)->values()->all());
        if (count($userIds) === 0) return null;

        return new UsersMentioned((int) Auth::id(), $userIds, $articleType, $articleId, $postId);
    }
}
