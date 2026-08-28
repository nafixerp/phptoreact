<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;

/**
 * Server-side listing behaviour shared by every master and register endpoint:
 * search, sort, and pagination (§24, §26, §27).
 *
 * Pagination and sorting are done in SQL, never in the browser — some of these tables
 * hold tens of thousands of rows (`clients` 10,388; `barcode` 32,422 in the supplied dump).
 */
trait ListsLegacyRecords
{
    protected int $defaultPerPage = 25;
    protected int $maxPerPage = 200;

    protected function pageNumber(Request $request): int
    {
        return max(1, (int) $request->query('page', 1));
    }

    protected function perPage(Request $request): int
    {
        $n = (int) $request->query('per_page', $this->defaultPerPage);

        return max(1, min($this->maxPerPage, $n ?: $this->defaultPerPage));
    }

    /**
     * Apply a case-insensitive LIKE across the given columns.
     *
     * The `%term%` form cannot use an index; that is accepted here because the legacy
     * screens behave the same way and users rely on mid-string matching. Endpoints that
     * feed an autocomplete cap their result count instead (§97).
     *
     * @param  list<string>  $columns
     */
    protected function applySearch(Builder $query, string $term, array $columns): Builder
    {
        $term = trim($term);
        if ($term === '' || $columns === []) {
            return $query;
        }

        $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $term) . '%';

        return $query->where(function (Builder $q) use ($columns, $like): void {
            foreach ($columns as $col) {
                $q->orWhereRaw("COALESCE({$col}, '') LIKE ?", [$like]);
            }
        });
    }

    /**
     * Sort by a client-supplied column, restricted to an explicit allow-list so the
     * parameter can never reach SQL uninterpreted.
     *
     * @param  array<string, string>  $sortable  public name => SQL expression
     */
    protected function applySort(Builder $query, Request $request, array $sortable, string $default): Builder
    {
        $requested = (string) $request->query('sort', $default);
        $direction = strtolower((string) $request->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $expression = $sortable[$requested] ?? $sortable[$default] ?? null;
        if ($expression === null) {
            return $query;
        }

        return $query->orderByRaw($expression . ' ' . $direction);
    }

    /**
     * Count and fetch one page.
     *
     * @return array{rows: \Illuminate\Support\Collection<int, object>, total: int, page: int, per_page: int}
     */
    protected function fetchPage(Builder $query, Request $request): array
    {
        $page = $this->pageNumber($request);
        $perPage = $this->perPage($request);

        $total = (int) (clone $query)->getCountForPagination();
        $rows = $query->forPage($page, $perPage)->get();

        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage];
    }
}
