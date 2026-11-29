<?php

namespace App\Models\Accounts;

use App\Models\ModelWithExtraTypeInfo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ban extends ModelWithExtraTypeInfo
{
    protected $table = 'bans';
    protected $fillable = ['user_id', 'ip', 'ends_at', 'reason'];
    protected $casts = [
        'ends_at' => 'datetime',
    ];
    protected $nullable = [
        'ends_at',
        'user_id',
    ];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public function isActive(): bool
    {
        $now = Carbon::now();
        return $this->created_at <= $now && (!$this->ends_at || $this->ends_at >= $now);
    }
}
