<?php

namespace App\Models;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Engine extends ModelWithExtraTypeInfo
{
    public $table = 'engines';
    public $timestamps = false;
    public $fillable = ['name', 'orderindex'];
    public $visible = ['id', 'name', 'orderindex'];
    protected $casts = [
        'orderindex' => 'integer',
    ];

    /**
     * @return HasMany<\App\Models\Game, $this>
     */
    public function games(): HasMany
    {
        return $this->hasMany(\App\Models\Game::class);
    }
}
