<?php

namespace App\Models\Vault;

use App\Models\ModelWithExtraTypeInfo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaultInclude extends ModelWithExtraTypeInfo
{
    public $table = 'vault_includes';
    public $timestamps = false;
    public $fillable = ['type_id', 'name', 'description', 'orderindex'];
    public $visible = ['id', 'type_id', 'name', 'description', 'orderindex', 'vault_type'];
    protected $casts = [
        'orderindex' => 'integer'
    ];

    /**
     * @return BelongsTo<\App\Models\Vault\VaultType, $this>
     */
    public function vault_type(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vault\VaultType::class, 'type_id');
    }
}
