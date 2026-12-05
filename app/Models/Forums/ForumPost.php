<?php

namespace App\Models\Forums;

use App\Helpers\Date;
use App\Models\ModelWithExtraTypeInfo;
use App\Models\Scopes\ForumPostPermissionScope;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ScopedBy(ForumPostPermissionScope::class)]
class ForumPost extends ModelWithExtraTypeInfo
{
    use SoftDeletes;
    protected $fillable = ['forum_id', 'thread_id', 'user_id', 'content_text', 'content_html'];
    public $visible = ['id', 'forum_id', 'thread_id', 'user_id', 'content_text', 'content_html', 'created_at', 'updated_at', 'forum', 'thread', 'user'];
    protected $with = ['reactions'];

    protected $table = 'forum_posts';

    /**
     * @return BelongsTo<\App\Models\Forums\Forum, $this>
     */
    public function forum(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Forums\Forum::class);
    }

    /**
     * @return BelongsTo<\App\Models\Forums\ForumThread, $this>
     */
    public function thread(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Forums\ForumThread::class, 'thread_id');
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    /**
     * @return HasMany<\App\Models\Reactions\Reaction, $this>
     */
    public function reactions(): HasMany
    {
        return $this->hasMany(\App\Models\Reactions\Reaction::class, 'entity_id')->withAttributes(['entity_type' => \App\Models\Reactions\Reaction::FORUM_POST]);
    }

    /**
     * Returns true if this post is editable by the current user.
     * @param ForumThread|null $thread The thread the post belongs to. If null, the thread will be fetched.
     * @return bool
     */
    public function isEditable(ForumThread|null $thread = null): bool
    {
        // To edit a post:

        // 1. User must be logged in
        $user = Auth::user();
        if (!$user) return false;

        // 2. User must have ForumCreate permission
        if (!permission('ForumCreate')) return false;

        // 2a. ForumAdmin users can proceed from here
        if (permission('ForumAdmin')) return true;

        // 3. The user must own the post
        if (Auth::id() != $this->user_id) return false;

        if (!$thread) $thread = $this->thread;
        if (!$thread) return false;

        // 4. The post's thread must be postable
        if (!$thread->isPostable()) return false;

        // 5a. Posts less than an hour old are always editable
        if ($this->created_at && Date::DiffMinutes(Date::Now(), $this->created_at->toIso8601String()) <= 60) return true;

        // 5b. The last post in a thread is always editable
        if ($this->id == $thread->last_post_id) return true;

        // 5c. The first post in a thread is always editable
        $fp = $thread->getFirstPost();
        if ($fp && $fp->id == $this->id) return true;

        // Otherwise, the post isn't editable.
        return false;
    }
}
