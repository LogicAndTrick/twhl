<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class ModelWithExtraTypeInfo extends Model
{
    /**
     * OpenAPI property formats. Keys should be property names and
     * values from this table: https://spec.openapis.org/registry/format/index.html
     * @var array<string, string>
     */
    protected $formats = [];

    /**
     * Nullable properties
     * @var string[]
     */
    protected $nullable = [];

    /**
     * Returns the specified format for an attribute
     */
    public function getFormat(string $property): string|null
    {
        return $this->formats[$property] ?? ($this->isDateAttribute($property) ? 'date-time' : null);
    }

    /**
     * Checks if an attribute's value should be nullable
     */
    public function isNullable(string $property): bool
    {
        return in_array($property, $this->nullable, true)
            || $this->isDateColumn($property);
    }

    /**
     * Gets `SoftDeletes`'s `deleted_at` column name
     */
    private function getDeletedAt(): string|null
    {
        return self::isSoftDeletable() && method_exists($this, 'getDeletedAtColumn')
            ? $this->getDeletedAtColumn()
            : null;
    }

    /**
     * Is it one of the standard timestamps (usually `created_at` and `updated_at`) or
     * SoftDeletes's timestamp (usually `deleted_at`)? Those are nullable.
     */
    private function isDateColumn(string $property): bool
    {
        return in_array($property, $this->getDates(), true)
            || $property === $this->getDeletedAt();
    }
}
