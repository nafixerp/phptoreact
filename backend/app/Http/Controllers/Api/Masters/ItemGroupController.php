<?php

namespace App\Http\Controllers\Api\Masters;

use Illuminate\Http\Request;

/**
 * Item Group master — `itemgrp`.
 *
 * Rules taken verbatim from {@see \App\Http\Controllers\ItemGroupController}:
 *   • `code` is upper-cased and must be unique;
 *   • `name` is required;
 *   • `itype` is clamped to G|S|P|O, defaulting to G;
 *   • `orn` and `showinstkrep` are `Y`/`N` flags;
 *   • delete is refused while any `items.grpcode` references the group.
 *
 * Permission: MDI_GROUPS.
 */
class ItemGroupController extends LegacyMasterController
{
    protected function table(): string { return 'itemgrp'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'Item Group'; }

    protected function listColumns(): array
    {
        return ['code', 'name', 'mname', 'itype', 'orn', 'pos', 'showinstkrep'];
    }

    protected function searchColumns(): array
    {
        return ['code', 'name', 'mname'];
    }

    protected function sortable(): array
    {
        return ['code' => 'code', 'name' => 'name', 'position' => 'pos', 'type' => 'itype'];
    }

    protected function deleteGuards(): array
    {
        return [[
            'table' => 'items',
            'column' => 'grpcode',
            'message' => 'Cannot delete: items exist in this group.',
        ]];
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:30'],
            'mname' => ['nullable', 'string', 'max:30'],
            'itype' => ['nullable', 'string', 'in:G,S,P,O,g,s,p,o'],
            'ornament' => ['nullable', 'boolean'],
            'position' => ['nullable', 'integer', 'min:0'],
            'show_in_stock' => ['nullable', 'boolean'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        $type = strtoupper((string) ($data['itype'] ?? 'G'));
        if (!in_array($type, ['G', 'S', 'P', 'O'], true)) {
            $type = 'G';
        }

        return [
            'name' => trim((string) $data['name']),
            'mname' => trim((string) ($data['mname'] ?? '')),
            'itype' => $type,
            'orn' => $request->boolean('ornament') ? 'Y' : 'N',
            'pos' => (int) ($data['position'] ?? 0),
            'showinstkrep' => $request->boolean('show_in_stock') ? 'Y' : 'N',
        ];
    }

    protected function transform(object $row): array
    {
        return [
            'code' => trim((string) $row->code),
            'name' => trim((string) ($row->name ?? '')),
            'mname' => trim((string) ($row->mname ?? '')),
            'itype' => trim((string) ($row->itype ?? 'G')),
            'ornament' => trim((string) ($row->orn ?? '')) === 'Y',
            'position' => (int) ($row->pos ?? 0),
            'show_in_stock' => trim((string) ($row->showinstkrep ?? '')) === 'Y',
        ];
    }
}
