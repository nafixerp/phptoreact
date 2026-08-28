<?php

namespace App\Http\Controllers\Api\Masters;

use Illuminate\Http\Request;

/**
 * State master — `state`.
 *
 * The `code` doubles as the GST state code: `clients.state` is compared against the
 * shop's own state to decide intra-state (CGST + SGST) versus inter-state (IGST) tax
 * on every sale (§17). Changing a state code therefore changes tax behaviour, so the
 * code is immutable after creation, as it is in the legacy screen.
 *
 * Permission: MDI_STATES_ADDING.
 */
class StateController extends LegacyMasterController
{
    protected function table(): string { return 'state'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'State'; }

    protected function listColumns(): array
    {
        return ['code', 'name'];
    }

    protected function deleteGuards(): array
    {
        return [[
            'table' => 'clients',
            'column' => 'state',
            'message' => 'Cannot delete: parties are registered in this state.',
        ]];
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:20'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        return ['name' => trim((string) $data['name'])];
    }
}
