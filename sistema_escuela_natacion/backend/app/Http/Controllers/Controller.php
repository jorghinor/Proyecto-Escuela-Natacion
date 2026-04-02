<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    protected function paginateAndSort(
        Request $request,
        $query,
        array $allowedSorts,
        string $defaultSort = 'id',
        string $defaultDir = 'desc',
        int $defaultPerPage = 20
    ) {
        $perPage = (int) $request->integer('per_page', $defaultPerPage);
        $perPage = max(1, min($perPage, 100));

        $sortBy = $request->string('sort_by', $defaultSort)->toString();
        if (!in_array($sortBy, $allowedSorts, true)) {
            $sortBy = $defaultSort;
        }

        $sortDir = strtolower($request->string('sort_dir', $defaultDir)->toString());
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }
}
