<?php

namespace App\Models\Vault;

use App\Models\ModelWithExtraTypeInfo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Motm extends ModelWithExtraTypeInfo
{
    protected $table = 'motms';
    protected $fillable = ['item_id', 'year', 'month'];
    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
    ];
    protected $formats = [
        'month' => 'uint32',
        'year' => 'uint32',
    ];
    protected $nullable = [
        'item_id',
    ];

    /**
     * @return BelongsTo<\App\Models\Vault\VaultItem, $this>
     */
    public function vault_item(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vault\VaultItem::class, 'item_id');
    }

    public function getDateString(): string
    {
        return Carbon::create($this->year, $this->month, 10)?->format('F Y') ?? '';
    }

    public function getShortDateString(): string
    {
        return Carbon::create($this->year, $this->month, 10)?->format('M Y') ?? '';
    }
}
