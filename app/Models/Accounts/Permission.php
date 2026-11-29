<?php

namespace App\Models\Accounts;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends ModelWithExtraTypeInfo
{
    protected $table = 'permissions';
    protected $fillable = ['name', 'description', 'is_default'];
    public $visible = ['id', 'name', 'description', 'is_default'];
    public $timestamps = false;
    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * @return BelongsToMany<\App\Models\Accounts\User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\Accounts\User::class, 'user_permissions');
    }
}
