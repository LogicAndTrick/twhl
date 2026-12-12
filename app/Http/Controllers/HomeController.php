<?php

namespace App\Http\Controllers;

use App\Models\Accounts\User;
use App\Models\Competitions\Competition;
use App\Models\Competitions\CompetitionStatus;
use App\Models\Forums\ForumThread;
use App\Models\Journal;
use App\Models\News;
use App\Models\Polls\Poll;
use App\Models\Polls\PollItemVote;
use App\Models\Vault\VaultItem;
use App\Models\Wiki\WikiObject;
use App\Models\Wiki\WikiRevision;
use App\Models\Wiki\WikiRevisionMeta;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __construct()
    {
        // this controller is purposefully not using TypedRouting. it is routed directly from the web routes file.
    }

    public function index(): View
    {
        // Vault section
        $new_maps = VaultItem::with(['user', 'vault_screenshots'])
            ->orderBy('updated_at', 'desc')
            ->limit(4)
            ->get();

        // Competitions
        $comps = Competition::with(['type', 'judge_type'])
            ->whereIn('status_id', [CompetitionStatus::ACTIVE, CompetitionStatus::JUDGING, CompetitionStatus::VOTING])
            ->get();

        // Wiki section
        $wiki_articles = self::getWikiFeatureData();

        // Forums section
        $threads = ForumThread::with(['last_post', 'last_post.user'])
            ->orderBy('last_post_at', 'desc')
            ->take(5)
            ->get();

        // Journals section
        $journals = Journal::with(['user'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // News section
        $newses = News::with(['user', 'reactions'])
            ->orderBy('created_at', 'desc')
            ->take(1)
            ->get();

        // Poll section
        $polls = Poll::with(['items'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(1)
            ->get();

        // Onliners section
        $onliners = self::getOnlinersData();

        $user_votes = [];
        $user_polls = [];
        if (Auth::user()) {
            $pids = $polls->map(function ($x) {
                return $x->id;
            })->toArray();
            $uvotes = PollItemVote::whereIn('poll_id', $pids)->whereUserId(Auth::id())->get();
            $user_votes = $uvotes->map(function ($x) {
                return $x->item_id;
            })->toArray();
            $user_polls = $uvotes->map(function ($x) {
                return $x->poll_id;
            })->toArray();
        }

        return view('home/index', [
            'new_maps' => $new_maps,
            'competitions' => $comps,
            'wiki_articles' => $wiki_articles,
            'threads' => $threads,
            'journals' => $journals,
            'newses' => $newses,
            'polls' => $polls,
            'user_votes' => $user_votes,
            'user_polls' => $user_polls,
            'onliners' => $onliners,
        ]);
    }

    /**
     * @return array{
     *     'featured_tutorials': Collection<int, WikiRevision>,
     *     'recent_edits': Collection<int, WikiObject>
     * }
     */
    private static function getWikiFeatureData(): array
    {
        return [
            // Featured tutorial lasts 1 day
            'featured_tutorials' => Cache::remember('featured_tutorials', now()->addDay(), function () {
                return WikiRevision::whereIsActive(true)
                    ->whereRaw('id in (
                        select m.revision_id
                        from wiki_revision_metas as m
                        where m.key = ?
                        and m.value = ?
                        group by m.revision_id
                    )', [WikiRevisionMeta::CATEGORY, WikiRevision::CreateSlug('Tutorials')])
                    ->orderByRaw('RAND()')
                    ->limit(3)
                    ->get();
            }),
            // Recent edits lasts 1 minute
            'recent_edits' => Cache::remember('recent_edits', now()->addMinute(), function () {
                return WikiObject::with(['current_revision', 'current_revision.user'])
                    ->leftJoin('wiki_revisions as cr', 'cr.id', '=', 'wiki_objects.current_revision_id')
                    ->whereRaw("(cr.slug not like 'upload:%')")
                    ->select('wiki_objects.*')
                    ->orderBy('updated_at', 'desc')
                    ->limit(6)
                    ->get();
            }),
        ];
    }

    private static function getOnlinersData(): array
    {
        $onliners = Cache::remember('onliners', now()->addMinutes(1), function () {
            /** @var Collection<int, User> $users */
            $users = User::query()
                ->whereNotNull('last_access_time')
                ->orderBy('last_access_time', 'desc')
                ->take(7)
                ->get();

            return $users->map(fn ($x) => $x->toArray())->toArray();
        });
        $onliners = array_map(function (array $x) {
            $usr = new User($x);
            $usr->id = $x['id'];
            $usr->last_access_time = Carbon::parse($x['last_access_time']);

            return $usr;
        }, $onliners);

        // Correct the time and location in the list for the current user, so it looks better.
        // The time and location can be outdated because of the caching above
        $myId = Auth::id();
        $myUserObjectIndex = array_find_key($onliners, function (User $x) use ($myId) {
            return $x->id === $myId;
        });
        if ($myUserObjectIndex !== null) {
            // Move me to the top
            [$myUserObject] = array_splice($onliners, $myUserObjectIndex, 1);
            array_unshift($onliners, $myUserObject);
            // I'm accessing the site *now*
            $myUserObject->last_access_time = 'now';
        }

        return $onliners;
    }
}
