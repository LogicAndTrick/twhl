<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;
use App\Models\Scopes\CompetitionScope;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

#[ScopedBy(CompetitionScope::class)]
class Competition extends ModelWithExtraTypeInfo
{
    use SoftDeletes;

    public $table = 'competitions';
    public $fillable = [
        'status_id',
        'type_id',
        'judge_type_id',
        'name',
        'brief_text',
        'brief_html',
        'brief_attachment',
        'open_date',
        'close_date',
        'voting_close_date',
        'results_intro_text',
        'results_intro_html',
        'results_outro_text',
        'results_outro_html'
    ];
    public $visible = [
        'id',
        'status_id',
        'type_id',
        'judge_type_id',
        'name',
        'brief_text',
        'brief_html',
        'brief_attachment',
        'open_date',
        'close_date',
        'voting_close_date',
        'results_intro_text',
        'results_intro_html',
        'results_outro_text',
        'results_outro_html',
        'created_at',
        'updated_at',
        'status',
        'type',
        'judge_type'
    ];
    protected $casts = [
        'close_date' => 'datetime',
        'open_date' => 'datetime',
        'voting_close_date' => 'datetime',
    ];
    protected $nullable = [
        'voting_close_date'
    ];

    public function engines(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Engine', 'competition_engines', 'competition_id', 'engine_id');
    }

    public function judges(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Accounts\User', 'competition_judges', 'competition_id', 'user_id');
    }

    public function restrictions(): BelongsToMany
    {
        return $this->belongsToMany('App\Models\Competitions\CompetitionRestriction', 'competition_rules', 'competition_id', 'restriction_id');
    }

    public function entries(): HasMany
    {
        return $this->hasMany('App\Models\Competitions\CompetitionEntry', 'competition_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany('App\Models\Competitions\CompetitionResult', 'competition_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany('App\Models\Competitions\CompetitionEntryVote', 'competition_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo('App\Models\Competitions\CompetitionStatus', 'status_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo('App\Models\Competitions\CompetitionType', 'type_id');
    }

    public function judge_type(): BelongsTo
    {
        return $this->belongsTo('App\Models\Competitions\CompetitionJudgeType', 'judge_type_id');
    }

    /**
     * @return Carbon
     */
    public function getOpenTime(): Carbon
    {
        return $this->open_date;
    }

    /**
     * @return Carbon
     */
    public function getCloseTime(): Carbon
    {
        return $this->close_date->copy()->setTime(23, 59, 59);
    }

    /**
     * @return Carbon
     */
    public function getVotingOpenTime(): Carbon
    {
        return $this->getEntryCloseTime()->addMinute()->second(0);
    }

    /**
     * @return Carbon|null
     */
    public function getVotingCloseTime(): Carbon|null
    {
        if (!$this->voting_close_date) return null;
        return $this->voting_close_date->copy()->setTime(23, 59, 59);
    }

    /**
     * @return Carbon
     */
    public function getEntryCloseTime(): Carbon
    {
        // People uploading or typing or whatever have a grace period of 1 hour
        return $this->getCloseTime()->addMinutes(60);
    }

    public function getStatusText(): string
    {
        if ($this->isClosed()) return 'Closed';
        if ($this->isDraft()) return 'Draft';
        if ($this->isJudging()) return 'Judging in Progress';
        if ($this->isVoting()) {
            if ($this->isVotingOpen()) return 'Voting in Progress';
            return 'Pending Vote Results';
        }
        if ($this->isActive()) {
            if ($this->isOpen()) return 'Open';
            if ($this->isVoted()) return 'Pending Vote Start';
            return 'Pending Judging';
        }
        return '';
    }

    public function isDraft(): bool
    {
        return $this->status_id == CompetitionStatus::DRAFT;
    }

    public function isActive(): bool
    {
        return $this->status_id == CompetitionStatus::ACTIVE;
    }

    public function isVoting(): bool
    {
        return $this->status_id == CompetitionStatus::VOTING;
    }

    public function isJudging(): bool
    {
        return $this->status_id == CompetitionStatus::JUDGING;
    }

    public function isClosed(): bool
    {
        return $this->status_id == CompetitionStatus::CLOSED;
    }

    public function isJudged(): bool
    {
        return $this->judge_type_id != CompetitionJudgeType::COMMUNITY_VOTE;
    }

    public function isVoted(): bool
    {
        return $this->judge_type_id == CompetitionJudgeType::COMMUNITY_VOTE;
    }

    public function isOpen(): bool
    {
        $now = Carbon::now();
        $open = $this->open_date;
        $close = $this->getCloseTime();
        return $this->isActive() && $open <= $now && $close >= $now;
    }

    public function isVotingOpen(): bool
    {
        $now = Carbon::now();
        $open = $this->getVotingOpenTime();
        $close = $this->getVotingCloseTime();
        return $this->isVoting() && $open <= $now && $close >= $now;
    }

    public function canEnter(): bool
    {
        $now = Carbon::now();
        $open = $this->getOpenTime();
        $close = $this->getCloseTime();
        return permission('CompetitionEnter')
            && ($this->isActive() || $this->isVoting() || $this->isJudging())
            && $open <= $now
            && $close >= $now;
    }

    public function canVote(): bool
    {
        // User must be able to vote and voting must be open
        if (!permission('CompetitionEnter') || !$this->isVotingOpen()) return false;

        // Accounts created after competition start cannot vote
        if (Auth::user()->created_at > $this->getOpenTime()) return false;

        // Users who entered the competition cannot vote
        $uid = Auth::user()->id;
        foreach ($this->entries as $entry) {
            if ($entry->user_id == $uid) return false;
        }
        return true;
    }

    public function cantVoteReason(): string
    {
        if (!Auth::user()) return 'You are not logged in.';
        if (!permission('CompetitionEnter')) return 'You do not have permission to interact with competitions.';
        if (!$this->isVotingOpen()) return 'Voting has closed for this competition';
        if (Auth::user()->created_at > $this->getOpenTime()) return 'Your account was created after the competition started.';
        $uid = Auth::user()->id;
        foreach ($this->entries as $entry) {
            if ($entry->user_id == $uid) return 'You have entered this competition.';
        }
        return 'Unknown';
    }

    public function canJudge(): bool
    {
        if (permission('CompetitionAdmin')) return true;
        return $this->isJudging() && $this->judges->contains(Auth::user());
    }

    public function hasRestriction(int $id): bool
    {
        foreach ($this->restrictions as $r) {
            if ($r->id == $id) return true;
        }
        return false;
    }

    public function hasRestrictionInGroup(int $id): bool
    {
        foreach ($this->restrictions as $r) {
            if ($r->group_id == $id) return true;
        }
        return false;
    }

    /**
     * @return array<int, list<CompetitionEntry>>
     */
    public function getEntriesForResults(): array
    {
        $entries = [0 => [], 1 => [], 2 => [], 3 => []];
        foreach ($this->entries as $entry) {
            $result = $this->results->where('entry_id', $entry->id)->first();
            if ($result) {
                $entries[$result->rank][] = $entry;
            }
        }
        return array_merge($entries[1], $entries[2], $entries[3], $entries[0]);
    }

    /**
     * @return array<int, list<CompetitionEntry>>
     */
    public function getEntriesForWinners(): array
    {
        $entries = [1 => [], 2 => [], 3 => []];
        foreach ($this->entries as $entry) {
            $result = $this->results->where('entry_id', $entry->id)->first();
            if ($result && $result->rank > 0) {
                $entries[$result->rank][] = $entry;
            }
        }
        return array_merge($entries[1], $entries[2], $entries[3]);
    }

    /**
     * @return array<int, CompetitionEntry>
     */
    public function getEntriesForJudging(): array
    {
        $votes = $this->votes;
        return Arr::sort($this->entries, function ($e) use ($votes) {
            $count = 0;
            foreach ($votes as $v) {
                if ($v->entry_id == $e->id) $count++;
            }
            return -$count;
        });
    }

    public function countVotesFor(int $id): int
    {
        $count = 0;
        foreach ($this->votes as $v) {
            if ($v->entry_id == $id) $count++;
        }
        return $count;
    }
}
