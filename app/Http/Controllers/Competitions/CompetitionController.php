<?php

namespace App\Http\Controllers\Competitions;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Competitions\Competition;
use App\Models\Competitions\CompetitionEntry;
use App\Models\Competitions\CompetitionEntryVote;
use App\Helpers\TypedRouting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

#[TypedRouting]
class CompetitionController extends Controller
{

    public function __construct()
    {
        $this->anonymous(['index', 'brief', 'vote', 'entryScreenshotGallery']);
        $this->permission(['addVote'], 'CompetitionEnter');
        $this->permission(['create', 'edit', 'delete', 'restore'], 'CompetitionAdmin');
    }

    public function getIndex(): View
    {
        $comps = Competition::with(['type', 'judge_type', 'results', 'entries', 'entries.user'])->get();
        return view('competitions/competition/index', [
            'comps' => $comps
        ]);
    }

    public function getBrief(int $id): View
    {
        $comp = Competition::with(['engines', 'judges', 'restrictions', 'restrictions.group', 'status', 'type', 'judge_type', 'results', 'entries', 'entries.user', 'entries.screenshots'])->findOrFail($id);
        $rule_groups = [];
        foreach ($comp->restrictions as $r) {
            $t = $r->group?->title;
            if ($t && !array_key_exists($t, $rule_groups)) $rule_groups[$t] = [];
            $d = $r->content_html;
            $d = str_ireplace('{competition_id}', (string) $comp->id, $d);
            $d = str_ireplace('{username}', Auth::user() ? Auth::user()->name : '[your_username]', $d);
            $rule_groups[$t][] = $d;
        }
        $user_entry = null;
        if (Auth::user()) {
            $user_entry = CompetitionEntry::with(['screenshots', 'user'])->whereUserId(Auth::id())->whereCompetitionId($id)->first();
        }
        return view('competitions/competition/brief', [
            'comp' => $comp,
            'rule_groups' => $rule_groups,
            'user_entry' => $user_entry
        ]);
    }

    public function getVote(int $id): View
    {
        $comp = Competition::with(['entries', 'entries.user', 'entries.screenshots'])->findOrFail($id);
        if (! $comp->canViewEntries()) {
            abort(404);
        }

        $user_votes = CompetitionEntryVote::whereUserId(Auth::check() ? Auth::id() : 0)->whereCompetitionId($id)->get();
        $voted_ids = $user_votes->map(function ($v) {
            return $v->entry_id;
        })->toBase();

        return view('competitions/competition/vote', [
            'comp' => $comp,
            'votes' => $voted_ids,
        ]);
    }

    public function getEntryScreenshotGallery(int $id): View
    {
        $entry = CompetitionEntry::with(['screenshots'])->findOrFail($id);
        $comp = Competition::findOrFail($entry->competition_id);

        $isOwnEntry = Auth::check() && $entry->user_id == Auth::id();
        if (! $comp->canViewEntries() && ! $isOwnEntry) {
            abort(404);
        }

        return view('competitions/entry/_gallery', [
            'entry' => $entry,
        ]);
    }

    public function postAddVote(int $id): JsonResponse
    {
        $entry = CompetitionEntry::findOrFail($id);
        $comp = Competition::findOrFail($entry->competition_id);
        if (!$comp->canVote()) abort(422);

        $user_votes = CompetitionEntryVote::whereUserId(Auth::id())->whereCompetitionId($comp->id);
        $voted_ids = $user_votes->get()->map(function ($v) {
            return $v->entry_id;
        })->toBase();

        $result = '';
        $is_voted_for = false;
        if ($voted_ids->contains($entry->id)) {
            $vote = $user_votes->whereEntryId($entry->id)->first();
            if ($vote) $vote->delete();
            $is_voted_for = false;
            $result = 'Vote for this entry';
        } else if ($voted_ids->count() >= 3) {
            $is_voted_for = false;
            $result = 'You can only vote for 3 entries';
        } else {
            $vote = CompetitionEntryVote::Create(['competition_id' => $comp->id, 'user_id' => Auth::id(), 'entry_id' => $entry->id]);
            $is_voted_for = true;
            $result = 'You voted for this entry!';
        }
        return response()->json([
            'is_voted_for' => $is_voted_for,
            'status' => $result,
            'voted_ids' => $user_votes->get()
        ]);
    }
}
