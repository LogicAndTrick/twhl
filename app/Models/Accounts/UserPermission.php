<?php

namespace App\Models\Accounts;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPermission extends ModelWithExtraTypeInfo
{
    protected $table = 'user_permissions';
    protected $fillable = ['user_id', 'permission_id'];
    public $timestamps = false;

    /**
     * @return BelongsTo<\App\Models\Accounts\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\User::class);
    }

    /**
     * @return BelongsTo<\App\Models\Accounts\Permission, $this>
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Accounts\Permission::class);
    }
}
