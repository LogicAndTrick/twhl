<?php

namespace App\Models;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends ModelWithExtraTypeInfo
{
    public $table = 'games';
    public $timestamps = false;
    public $fillable = ['engine_id', 'name', 'name_variants', 'abbreviation', 'orderindex'];
    public $visible = ['id', 'engine_id', 'name', 'name_variants', 'abbreviation', 'orderindex', 'engine'];
    protected $casts = [
        'orderindex' => 'integer',
    ];

    public function getIconUrl(): string
    {
        return asset('images/games/' . $this->abbreviation . '_32.svg');
    }

    /**
     * @return BelongsTo<\App\Models\Engine, $this>
     */
    public function engine(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Engine::class);
    }
}
