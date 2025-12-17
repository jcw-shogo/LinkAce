<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

trait ProvidesFullTextSearch
{
    public static function searchFullText(
        Builder $query,
        string $column,
        string $searchQuery,
        bool $or = false
    ): Builder {
        if (in_array(config('database.default'), ['mysql', 'mariadb', 'pgsql'])) {
            return $or
                ? $query->orWhereFullText($column, $searchQuery)
                : $query->whereFullText($column, $searchQuery);
        }

        return $or
            ? $query->orWhere($column, 'like', '%' . $searchQuery . '%')
            : $query->where($column, 'like', '%' . $searchQuery . '%');
    }
}
