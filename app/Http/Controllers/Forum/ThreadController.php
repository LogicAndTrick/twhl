<?php

namespace App\Http\Controllers\Forum;

use App\Events\ForumThreadCreated;
use App\Events\UsersMentioned;
use App\Helpers\TypedRouting;
use App\Http\Controllers\Controller;
use App\Models\Accounts\User;
use App\Models\Accounts\UserSubscription;
use App\Models\Forums\Forum;
use App\Models\Forums\ForumPost;
use App\Models\Forums\ForumThread;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[TypedRouting]
class ThreadController extends Controller
{
    // TODO Forum Threads: view deleted threads, tracking (?)
    public function __construct()
    {
        $this->anonymous(['index', 'locatePost', 'view']);
        $this->permission(['subscribe', 'unsubscribe'], true);
        $this->permission(['create'], 'ForumCreate');
        $this->permission(['edit', 'delete', 'restore'], 'ForumAdmin');
    }

    public function getIndex(Request $request): View
    {
        $query = ForumThread::with(['last_post', 'last_post.user', 'forum'])
            ->orderBy('created_at', 'desc');

        $user = $request->integer('user');
        $user = $user > 0 ? User::find($user) : null;
        if ($user) $query = $query->whereUserId($user->id);

        $threads = $query->paginate(50);

        return view('forums/thread/index', [
            'threads' => $threads,
            'user' => $user
        ]);
    }

    public function getLocatePost(int $id): RedirectResponse
    {
        $post = ForumPost::findOrFail($id);
        $thread = ForumThread::findOrFail($post->thread_id);
        $forum = Forum::findOrFail($thread->forum_id);
        $post_index_result = DB::selectOne("
            select count(*) as num
            from forum_posts
            where thread_id = ?
            and created_at < ?
            and deleted_at is null
        ", [$thread->id, $post->created_at]);
        $index = $post_index_result === null ? 0 : intval($post_index_result->num);
        $page = ceil(($index + 1) / 50);
        return redirect('thread/view/' . $thread->id . '?page=' . $page . '#post-' . $id);
    }

    public function getView(Request $request, int $id): View
    {
        $thread = ForumThread::with(['user'])->findOrFail($id);
        $forum = Forum::findOrFail($thread->forum_id);

        // Update stats
        $thread->markAsRead();
        ForumThread::withoutTimestamps(fn() => $thread->increment('stat_views'));

        $page = $request->integer('page', 1);
        $post_query = ForumPost::with('user')->where('thread_id', '=', $id)->whereNull('deleted_at')->orderBy('created_at');
        $count = $post_query->getQuery()->getCountForPagination();
        if ($request->input('page') == 'last') $page = (int) ceil($count / 50);
        $posts = $post_query->skip(($page - 1) * 50)->take(50)->get();
        foreach ($posts as $p) {
            if ($p->content_html == '' && $p->content_text != '') {
                $p->content_html = bbcode($p->content_text);
                $p->timestamps = false;
                $p->save();
            }
        }
        $pag = new LengthAwarePaginator($posts, $count, 50, $page, ['path' => Paginator::resolveCurrentPath()]);

        return view('forums/thread/view', [
            'forum' => $forum,
            'thread' => $thread,
            'posts' => $pag,
            'subscription' => UserSubscription::getSubscription(Auth::user(), UserSubscription::FORUM_THREAD, $id, true)
        ]);
    }

    public function postSubscribe(Request $request): RedirectResponse
    {
        $id = $request->input('id');
        ForumThread::findOrFail($id); // permission check
        $sub = UserSubscription::getSubscription(Auth::user(), UserSubscription::FORUM_THREAD, $id);
        if (!$sub) {
            $sub = UserSubscription::Create([
                'user_id' => Auth::id(),
                'article_type' => UserSubscription::FORUM_THREAD,
                'article_id' => intval($id, 10),
                'send_email' => true,
                'send_push_notification' => false
            ]);
        }
        return redirect('thread/view/' . $id);
    }

    public function postUnsubscribe(Request $request): RedirectResponse
    {
        $id = $request->input('id');
        $sub = UserSubscription::getSubscription(Auth::user(), UserSubscription::FORUM_THREAD, $id);
        if ($sub) {
            $sub->delete();
        }
        return redirect('thread/view/' . $id);
    }

    public function getCreate(int $id): View
    {
        $forum = Forum::where('id', '=', $id)->firstOrFail();
        return view('forums/thread/create', [
            'forum' => $forum
        ]);
    }

    public function postCreate(Request $request): RedirectResponse
    {
        $id = $request->integer('forum_id');
        /** @var Forum $forum */
        $forum = Forum::where('id', '=', $id)->firstOrFail();
        $this->validate($request, [
            'title' => 'required|max:200',
            'text' => 'required|max:10000'
        ]);
        $thread = ForumThread::Create([
            'forum_id' => $id,
            'user_id' => Auth::id(),
            'title' => $request->input('title'),
            'is_open' => true,
            'is_sticky' => false
        ]);
        $result = bbcode_result($request->input('text'));
        $post = ForumPost::Create([
            'thread_id' => $thread->id,
            'forum_id' => $id,
            'user_id' => Auth::id(),
            'content_text' => $request->input('text'),
            'content_html' => to_html($result),
        ]);
        $sub = UserSubscription::Create([
            'user_id' => Auth::id(),
            'article_type' => UserSubscription::FORUM_THREAD,
            'article_id' => $thread->id,
            'send_email' => true,
            'send_push_notification' => false,
            'is_own_article' => true
        ]);

        // set these for the events
        $thread->stat_views = 0;
        $thread->stat_posts = 0;
        $thread->last_post_id = $post->id;
        $thread->setRelation('last_post', $post);
        $thread->setRelation('forum', $forum);
        $thread->setRelation('user', Auth::user());
        event(new ForumThreadCreated($thread));
        if ($forum->permission_id == null) UsersMentioned::fire($result, $post); // only post mentions in public forums

        return redirect('thread/view/' . $thread->id . '?page=last');
    }

    // Administrative Tasks

    public function getEdit(int $id): View
    {
        $thread = ForumThread::findOrFail($id);
        $forum = Forum::findOrFail($thread->forum_id);
        return view('forums/thread/edit', [
            'forum' => $forum,
            'thread' => $thread
        ]);
    }

    public function postEdit(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        /** @var ForumThread */
        $thread = ForumThread::findOrFail($id);
        $forum = Forum::findOrFail($thread->forum_id);
        $this->validate($request, [
            'title' => 'required|max:200',
            'forum_id' => 'required|integer',
            'user_id' => 'required|integer'
        ]);
        $thread->update([
            'title' => $request->input('title'),
            'user_id' => $request->input('user_id'),
            'forum_id' => $request->input('forum_id'),
            'is_open' => !!$request->input('is_open'),
            'is_sticky' => !!$request->input('is_sticky')
        ]);
        if ($thread->wasChanged('forum_id')) {
            // permissions are scoped to forum_id, so if a thread
            // is moved to a different forum, make sure we update the
            // forum_id of all posts in the thread too
            ForumPost::withoutGlobalScopes()->withTrashed()
                ->where('thread_id', $thread->id)
                ->update(['forum_id' => $thread->forum_id]);
        }
        $thread->save();
        return redirect('thread/view/' . $thread->id);
    }

    public function getDelete(int $id): View
    {
        $thread = ForumThread::findOrFail($id);
        $forum = Forum::findorFail($thread->forum_id);
        return view('forums/thread/delete', [
            'forum' => $forum,
            'thread' => $thread
        ]);
    }

    public function postDelete(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $thread = ForumThread::findOrFail($id);
        $forum = Forum::findorFail($thread->forum_id);
        $thread->delete();
        return redirect('forum/view/' . $forum->slug);
    }

    public function getRestore(int $id): View
    {
        $thread = ForumThread::onlyTrashed()->findOrFail($id);
        $forum = Forum::findorFail($thread->forum_id);
        return view('forums/thread/restore', [
            'forum' => $forum,
            'thread' => $thread
        ]);
    }

    public function postRestore(Request $request): RedirectResponse
    {
        $id = $request->integer('id');
        $thread = ForumThread::onlyTrashed()->findOrFail($id);
        $forum = Forum::findorFail($thread->forum_id);
        $thread->restore();
        return redirect('thread/view/' . $thread->id);
    }
}
