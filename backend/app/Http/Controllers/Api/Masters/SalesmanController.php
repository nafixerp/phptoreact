<?php

namespace App\Http\Controllers\Api\Masters;

use Illuminate\Http\Request;

/**
 * Salesman master — `sman`.
 *
 * `accode` links the salesman to a ledger account in `accountm` (commission postings);
 * `comn` is the commission percentage, `cat` the salesman category used by the salesman
 * category report, and `totsale` a running total maintained by the sales posting code —
 * it is **not** editable here, matching the legacy screen.
 *
 * Permission: MDI_SALESMAN_MASTER.
 */
class SalesmanController extends LegacyMasterController
{
    protected function table(): string { return 'sman'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'Salesman'; }

    protected function listColumns(): array
    {
        return ['code', 'name', 'cat', 'comn', 'accode', 'active', 'totsale'];
    }

    protected function sortable(): array
    {
        return ['code' => 'code', 'name' => 'name', 'category' => 'cat', 'commission' => 'comn'];
    }

    protected function deleteGuards(): array
    {
        return [[
            'table' => 'salesm',
            'column' => 'smcode',
            'message' => 'Cannot delete: sales bills are attributed to this salesman.',
        ]];
    }

    protected function applyIndexFilters($query, Request $request): void
    {
        $active = $request->query('active');
        if ($active !== null && $active !== '') {
            $query->whereRaw("UPPER(TRIM(COALESCE(active, ''))) = ?", [$request->boolean('active') ? 'Y' : 'N']);
        }
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:8'],
            'name' => ['required', 'string', 'max:30'],
            'cat' => ['nullable', 'string', 'max:5'],
            'comn' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'accode' => ['nullable', 'string', 'max:10'],
            'active' => ['nullable', 'boolean'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        return [
            'name' => trim((string) $data['name']),
            'cat' => strtoupper(trim((string) ($data['cat'] ?? ''))),
            'comn' => round((float) ($data['comn'] ?? 0), 2),
            'accode' => strtoupper(trim((string) ($data['accode'] ?? ''))),
            // Blank is treated as active, as the legacy list does.
            'active' => $request->has('active') ? ($request->boolean('active') ? 'Y' : 'N') : 'Y',
        ];
    }

    protected function transform(object $row): array
    {
        return [
            'code' => trim((string) $row->code),
            'name' => trim((string) ($row->name ?? '')),
            'cat' => trim((string) ($row->cat ?? '')),
            'comn' => (float) ($row->comn ?? 0),
            'accode' => trim((string) ($row->accode ?? '')),
            'active' => trim((string) ($row->active ?? '')) !== 'N',
            'totsale' => (float) ($row->totsale ?? 0),
        ];
    }
}
