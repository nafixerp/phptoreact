<?php

namespace App\Http\Controllers\Api\Masters;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Stock Type master — `stktype`.
 *
 * `def` marks the default type and `compare` flags a type included in stock comparison
 * reports. Exactly one row may be the default; setting a new default clears the old one,
 * matching {@see \App\Http\Controllers\StockTypeController}.
 *
 * Permission: MDI_STOCK_TYPE.
 */
class StockTypeController extends LegacyMasterController
{
    protected function table(): string { return 'stktype'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'Stock Type'; }

    protected function listColumns(): array
    {
        return ['code', 'name', 'def', 'compare'];
    }

    protected function deleteGuards(): array
    {
        return [
            ['table' => 'barcode', 'column' => 'stktype', 'message' => 'Cannot delete: barcode records use this stock type.'],
            ['table' => 'items', 'column' => 'defstktype', 'message' => 'Cannot delete: items default to this stock type.'],
        ];
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:5'],
            'name' => ['required', 'string', 'max:20'],
            'is_default' => ['nullable', 'boolean'],
            'compare' => ['nullable', 'boolean'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        return [
            'name' => trim((string) $data['name']),
            'def' => $request->boolean('is_default') ? 1 : 0,
            'compare' => $request->boolean('compare') ? 1 : 0,
        ];
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        return $this->withSingleDefault($request, fn () => parent::store($request));
    }

    public function update(Request $request, string $code): \Illuminate\Http\JsonResponse
    {
        return $this->withSingleDefault($request, fn () => parent::update($request, $code));
    }

    /** Only one stock type may carry `def = 1`. */
    private function withSingleDefault(Request $request, callable $save): \Illuminate\Http\JsonResponse
    {
        $response = $save();

        if ($request->boolean('is_default') && $response->getStatusCode() < 300 && $this->hasTable('stktype')) {
            $code = strtoupper(trim((string) ($request->input('code') ?: $request->route('code'))));
            DB::table('stktype')
                ->whereRaw("UPPER(TRIM(code)) <> ?", [$code])
                ->where('def', 1)
                ->update(['def' => 0]);
        }

        return $response;
    }

    protected function transform(object $row): array
    {
        return [
            'code' => trim((string) $row->code),
            'name' => trim((string) ($row->name ?? '')),
            'is_default' => (int) ($row->def ?? 0) === 1,
            'compare' => (int) ($row->compare ?? 0) === 1,
        ];
    }
}
