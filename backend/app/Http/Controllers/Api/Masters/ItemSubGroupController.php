<?php

namespace App\Http\Controllers\Api\Masters;

use Illuminate\Http\Request;

/**
 * Item Sub-Group master — `itemsubgrp`.
 *
 * Rules from {@see \App\Http\Controllers\ItemSubGroupController}. The delete guard is
 * unusual and is reproduced exactly rather than "corrected": the legacy code blocks the
 * delete when the code appears in **`barcode.counter`**, not in an items sub-group
 * column. That is what the running system does, so it is what this endpoint does (§59).
 *
 * Permission: MDI_SUB_GROUPS.
 */
class ItemSubGroupController extends LegacyMasterController
{
    protected function table(): string { return 'itemsubgrp'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'Item Sub Group'; }

    protected function listColumns(): array
    {
        return ['code', 'name'];
    }

    protected function deleteGuards(): array
    {
        return [[
            'table' => 'barcode',
            'column' => 'counter',
            'message' => 'Cannot delete: used in barcode table.',
        ]];
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:30'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        return ['name' => trim((string) $data['name'])];
    }
}
