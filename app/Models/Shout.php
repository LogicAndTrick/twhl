<?php

namespace App\Models;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shout extends ModelWithExtraTypeInfo
{
    protected $table = 'shouts';
    protected $fillable = ['user_id', 'content'];
    public $visible = ['id', 'user_id', 'content', 'created_at', 'updated_at', 'user'];

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }
}
