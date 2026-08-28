<?php

namespace App\Http\Controllers\Api\Masters;

use Illuminate\Http\Request;

/**
 * Sales Counter master — `counter`.
 *
 * `startbillno` is the counter's own bill-number seed, used by the sales numbering
 * sequence. Permission: MDI_COUNTERS.
 */
class CounterController extends LegacyMasterController
{
    protected function table(): string { return 'counter'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'Counter'; }

    protected function listColumns(): array
    {
        return ['code', 'name', 'startbillno'];
    }

    protected function deleteGuards(): array
    {
        return [
            ['table' => 'barcode', 'column' => 'counter', 'message' => 'Cannot delete: barcode records reference this counter.'],
            ['table' => 'itemsstk', 'column' => 'counter', 'message' => 'Cannot delete: stock balances exist for this counter.'],
        ];
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:5'],
            'name' => ['required', 'string', 'max:15'],
            'startbillno' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        return [
            'name' => trim((string) $data['name']),
            'startbillno' => (int) ($data['startbillno'] ?? 0),
        ];
    }

    protected function transform(object $row): array
    {
        return [
            'code' => trim((string) $row->code),
            'name' => trim((string) ($row->name ?? '')),
            'startbillno' => (int) ($row->startbillno ?? 0),
        ];
    }
}
