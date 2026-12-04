<?php

namespace App\Models\Comments;

use App\Models\Accounts\User;
use App\Models\Accounts\UserNotification;
use App\Models\Accounts\UserSubscription;
use App\Models\Journal;
use App\Models\ModelWithExtraTypeInfo;
use App\Models\News;
use App\Models\Polls\Poll;
use App\Models\Vault\VaultItem;
use App\Models\Vault\VaultItemReview;
use App\Models\Wiki\WikiObject;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Comment extends ModelWithExtraTypeInfo
{
    const string NEWS = 'n';
    const string JOURNAL = 'j';
    const string VAULT = 'v';
    const string REVIEW = 'r';
    const string POLL = 'p';
    const string WIKI = 'w';

    public static function getSubscription(User|null $user, string $article_type, int $article_id, bool $clear = false): UserSubscription|null
    {
        if (!$user || !$user->id) return null;

        $ty = UserNotification::GetTypeFromCommentType($article_type);
        $sub = UserSubscription::whereUserId($user->id)
            ->whereArticleType($ty)
            ->whereArticleId($article_id)
            ->first();
        if ($clear) { // always clear, because notifications come through from @mentions even if not subscribed.
            DB::statement('CALL clear_user_notifications(?, ?, ?);', [$user->id, $ty, $article_id]);
        }
        return $sub;
    }

    use SoftDeletes;

    protected $table = 'comments';
    protected $fillable = ['article_type', 'article_id', 'user_id', 'content_text', 'content_html'];
    public $visible = ['id', 'user_id', 'article_id', 'article_type', 'content_text', 'content_html', 'created_at', 'updated_at', 'comment_metas', 'user'];
    protected $with = ['reactions'];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class, 'user_id', 'id');
    }

    /**
     * @return HasMany<\App\Models\Comments\CommentMeta, $this>
     */
    public function comment_metas(): HasMany
    {
        return $this->hasMany(\App\Models\Comments\CommentMeta::class, 'comment_id', 'id');
    }

    /**
     * @return HasMany<\App\Models\Reactions\Reaction, $this>
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(\App\Models\Reactions\Reaction::class, 'entity_id')->withAttributes(['entity_type' => \App\Models\Reactions\Reaction::COMMENT]);
    }

    public function hasRating(): bool
    {
        return $this->getMeta(CommentMeta::RATING) != null;
    }

    public function getRating(): int
    {
        return intval($this->getMeta(CommentMeta::RATING));
    }

    public function hasTemplate(): bool
    {
        return $this->getMeta(CommentMeta::TEMPLATE) != null;
    }

    public function getTemplate(): string|null
    {
        return $this->getMeta(CommentMeta::TEMPLATE);
    }

    public function getTemplateArticleObject(): VaultItemReview|null
    {
        $d = $this->getMeta(CommentMeta::TEMPLATE_ARTICLE_ID);
        $t = $this->getMeta(CommentMeta::TEMPLATE_ARTICLE_TYPE);
        if ($d == null || $t == null) return null;

        $d = intval($d);
        switch ($t) {
            case 'VaultItemReview':
                return VaultItemReview::with(['user'])->find($d);
        }
        return null;
    }

    /**
     * @return list<string>
     */
    public function getRatingStars(): array
    {
        $score = $this->getRating();
        $rounded = ceil($score * 2) / 2; // Round up to closest 0.5

        $full = floor($rounded);
        $half = $rounded - $full > 0;
        $empty = 5 - ceil($rounded);

        $stars = [];

        for ($i = 0; $i < $full; $i++) $stars[] = 'full';
        if ($half) $stars[] = 'half';
        for ($i = 0; $i < $empty; $i++) $stars[] = 'empty';

        return $stars;
    }

    private function getMeta(string $type): string|null
    {
        foreach ($this->comment_metas as $meta) {
            if ($meta->key == $type) return $meta->value;
        }
        return null;
    }

    public function getArticle(): News|Journal|VaultItem|VaultItemReview|Poll|WikiObject
    {
        switch ($this->article_type) {
            case Comment::NEWS:
                return News::findOrFail($this->article_id);
            case Comment::JOURNAL:
                return Journal::findOrFail($this->article_id);
            case Comment::VAULT:
                return VaultItem::findOrFail($this->article_id);
            case Comment::REVIEW:
                return VaultItemReview::findOrFail($this->article_id);
            case Comment::POLL:
                return Poll::findOrFail($this->article_id);
            case Comment::WIKI:
                return WikiObject::findOrFail($this->article_id);
            default:
                throw new \Exception('Undefined comment type in getArticle: ' . $this->article_type);
        }
    }

    public function getArticleTypeDescription(): string
    {
        switch ($this->article_type) {
            case Comment::NEWS:
                return 'news';
            case Comment::JOURNAL:
                return 'journal';
            case Comment::VAULT;
                return 'vault item';
            case Comment::REVIEW:
                return 'review';
            case Comment::POLL:
                return 'poll';
            case Comment::WIKI:
                return 'wiki page';
            default:
                throw new \Exception('Undefined comment type in getArticle: ' . $this->article_type);
        }
    }

    public function getArticleUrl(): string
    {
        switch ($this->article_type) {
            case Comment::NEWS:
                return act('news', 'view', $this->article_id);
            case Comment::JOURNAL:
                return act('journal', 'view', $this->article_id);
            case Comment::VAULT:
                return act('vault', 'view', $this->article_id);
            case Comment::REVIEW:
                return act('review', 'view', $this->article_id);
            case Comment::POLL:
                return act('poll', 'view', $this->article_id);
            case Comment::WIKI:
                return act('wiki', 'view', $this->article_id);
            default:
                throw new \Exception('Undefined comment type in getArticle: ' . $this->article_type);
        }
    }

    public function getArticleTitle(News|Journal|VaultItem|VaultItemReview|Poll|WikiObject $article): string
    {
        $title = '';
        switch ($this->article_type) {
            case Comment::NEWS:
            case Comment::JOURNAL:
            case Comment::POLL:
                /** @var News|Journal|Poll $article */
                $title = $article->title;
                break;
            case Comment::VAULT:
                /** @var VaultItem $article */
                $title = $article->name;
                break;
            case Comment::REVIEW:
                /** @var VaultItemReview $article */
                $title = 'Review #' . $article->id;
                break;
            case Comment::WIKI:
                /** @var WikiObject $article */
                $title = $article->current_revision ? $article->current_revision->title : '';
                break;
            default:
                throw new \Exception('Undefined comment type in getArticleTitle: ' . $this->article_type);
        }
        if (strlen($title) == 0) $title = '#' . $this->article_id;
        return $title;
    }

    public static function canCreate(string $type): bool
    {
        // User must be logged in
        $user = Auth::user();
        if (!$user) return false;

        $permission = null;
        switch ($type) {
            case Comment::NEWS:
                $permission = 'News';
                break;
            case Comment::JOURNAL:
                $permission = 'Journal';
                break;
            case Comment::VAULT:
            case Comment::REVIEW:
                $permission = 'Vault';
                break;
            case Comment::POLL:
                $permission = 'Poll';
                break;
            case Comment::WIKI:
                $permission = 'Wiki';
                break;
            default:
                throw new \Exception('Undefined comment type in isEditable: ' . $permission);
        }

        // Admins of the section and global admins can do anything
        return permission($permission . 'Comment') || permission('Admin') || permission($permission . 'Admin');
    }

    /**
     * @param Collection<int, Comment>|null $comments All the comments in the article. If null, the list will be fetched from the database.
     * @throws \Exception
     * @return bool
     */
    public function isEditable(Collection|null $comments = null): bool
    {

        // Templated comments can't be changed by anybody else
        if ($this->hasTemplate()) return false;

        // User must be logged in
        $user = Auth::user();
        if (!$user) return false;

        $permission = null;
        switch ($this->article_type) {
            case Comment::NEWS:
                $permission = 'News';
                break;
            case Comment::JOURNAL:
                $permission = 'Journal';
                break;
            case Comment::VAULT:
            case Comment::REVIEW:
                $permission = 'Vault';
                break;
            case Comment::POLL:
                $permission = 'Poll';
                break;
            case Comment::WIKI:
                $permission = 'Wiki';
                break;
            default:
                throw new \Exception('Undefined comment type in isEditable: ' . $permission);
        }

        // Admins of the section and global admins can do anything
        if (permission('Admin') || permission($permission . 'Admin')) return true;

        // User must own the post and have the comment permission on the section
        if (Auth::id() != $this->user_id || !permission($permission . 'Comment')) return false;

        // Comments less than an hour old are always editable
        if ($this->created_at && $this->created_at->diffInMinutes() <= 60) return true;

        if ($comments == null) {
            $comments = Comment::whereArticleType($this->article_type)->whereArticleId($this->article_id)->get();
        }
        $last = $comments->last();

        // The last comment in a thread is always editable
        if ($last && $this->id == $last->id) return true;

        return false;
    }

    public function isDeletable(): bool
    {

        // Templated comments can't be changed by anybody else
        if ($this->hasTemplate()) return false;

        // User must be logged in
        $user = Auth::user();
        if (!$user) return false;

        $permission = null;
        switch ($this->article_type) {
            case Comment::NEWS:
                $permission = 'News';
                break;
            case Comment::JOURNAL:
                $permission = 'Journal';
                break;
            case Comment::VAULT:
            case Comment::REVIEW:
                $permission = 'Vault';
                break;
            case Comment::POLL:
                $permission = 'Poll';
                break;
            case Comment::WIKI:
                $permission = 'Wiki';
                break;
            default:
                throw new \Exception('Undefined comment type in isDeletable: ' . $permission);
        }

        return permission('Admin') || permission($permission . 'Admin');
    }
}
