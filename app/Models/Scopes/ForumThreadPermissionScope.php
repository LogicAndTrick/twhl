<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * @implements Scope<\App\Models\Forums\ForumThread>
 */
class ForumThreadPermissionScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $builder->whereIn($model->qualifyColumn('forum_id'), ForumPermissionScope::CachedForumIdsForUser());
    }
}
