<?php

namespace App\Models\Accounts;

use App\Models\ModelWithExtraTypeInfo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiKey extends ModelWithExtraTypeInfo
{
    protected $table = 'api_keys';
    protected $fillable = ['user_id', 'key', 'app', 'ip'];
    public $visible = ['user_id', 'key', 'app', 'created_at'];
    protected $nullable = [
        'ip',
    ];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    public static function GenerateKey(int $user_id): string
    {
        $now = Carbon::now();
        $key = Str::random(60);
        return $now->getTimestamp() . '-' . $user_id . '-' . $key;
    }
}
