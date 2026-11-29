<?php

namespace App\Models\Competitions;

use App\Models\ModelWithExtraTypeInfo;

class CompetitionStatus extends ModelWithExtraTypeInfo
{
    const int DRAFT = 1;
    const int ACTIVE = 2;
    const int VOTING = 3;
    const int JUDGING = 4;
    const int CLOSED = 5;
    //
    protected $table = 'competition_statuses';
    protected $fillable = ['name'];
    public $visible = ['id', 'name'];
    public $timestamps = false;
}
