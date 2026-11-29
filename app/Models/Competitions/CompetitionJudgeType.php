<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;

class CompetitionJudgeType extends ModelWithExtraTypeInfo
{
    const int JUDGED_SEPARATE = 1;
    const int JUDGED_TOGETHER = 2;
    const int COMMUNITY_VOTE = 3;
    //
    public $table = 'competition_judge_types';
    public $timestamps = false;
    public $fillable = ['name'];
    public $visible = ['id', 'name'];
}
