<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

final class WorkspaceTableSort
{
    public static function apply(Builder $query, Request $request, array $columns): bool
    {
        $key = $request->query('sort');
        $direction = $request->query('direction', 'asc');

        if (!is_string($key) || !isset($columns[$key]) || !is_string($direction) || !in_array($direction, ['asc', 'desc'], true)) {
            return false;
        }

        $query->orderBy($columns[$key], $direction)
            ->orderBy($query->getModel()->getQualifiedKeyName(), 'desc');

        return true;
    }
}
