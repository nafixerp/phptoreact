<?php

namespace App\Http\Controllers\Api\Masters;

use App\Support\ApiResponse;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Item Purity / Quality Type master — `itemsqtype`.
 *
 * `touch` is the purity value (e.g. 916 for 22K, 75 for 18K) and drives every metal
 * valuation. The legacy screen additionally **cascades a code rename** into the tables
 * that reference it, and refuses a delete while the code is in use — both are
 * reproduced here.
 *
 * Permission: MDI_PURITY_TYPE.
 */
class PurityTypeController extends LegacyMasterController
{
    /** Tables whose column holds an `itemsqtype.code`. Source: ItemPurityTypeController. */
    private const REFERENCING = [
        ['table' => 'items', 'column' => 'qtype'],
        ['table' => 'items', 'column' => 'defquality'],
        ['table' => 'barcode', 'column' => 'iqtype'],
        ['table' => 'mctable', 'column' => 'iqtype'],
        ['table' => 'wstgtable', 'column' => 'iqtype'],
        ['table' => 'pmctable', 'column' => 'iqtype'],
    ];

    protected function table(): string { return 'itemsqtype'; }
    protected function keyColumn(): string { return 'code'; }
    protected function label(): string { return 'Purity Type'; }

    protected function listColumns(): array
    {
        return ['code', 'touch', 'rate', 'convrate'];
    }

    protected function searchColumns(): array
    {
        return ['code'];
    }

    protected function sortable(): array
    {
        return ['code' => 'code', 'touch' => 'touch', 'rate' => 'rate'];
    }

    protected function defaultSort(): string
    {
        return 'code';
    }

    protected function rules(Request $request, ?string $code): array
    {
        return [
            'code' => [$code === null ? 'required' : 'nullable', 'string', 'max:10'],
            'touch' => ['required', 'numeric', 'min:0', 'max:99999.999'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'convrate' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected function payload(array $data, Request $request): array
    {
        return [
            'touch' => round((float) $data['touch'], 3),
            'rate' => $data['rate'] === null || $data['rate'] === '' ? null : round((float) $data['rate'], 3),
            'convrate' => $data['convrate'] === null || $data['convrate'] === '' ? null : round((float) $data['convrate'], 4),
        ];
    }

    protected function transform(object $row): array
    {
        return [
            'code' => trim((string) $row->code),
            'touch' => (float) ($row->touch ?? 0),
            'rate' => $row->rate === null ? null : (float) $row->rate,
            'convrate' => $row->convrate === null ? null : (float) $row->convrate,
        ];
    }

    /**
     * How many records reference a purity code. Exposed so the UI can warn before a
     * rename, and used by {@see destroy()} to block a delete.
     */
    public function usage(Request $request, string $code): JsonResponse
    {
        $code = Legacy::key($code);
        $breakdown = [];
        $total = 0;

        foreach (self::REFERENCING as $ref) {
            if (!$this->hasTable($ref['table']) || !in_array($ref['column'], $this->columnList($ref['table']), true)) {
                continue;
            }

            $n = (int) DB::table($ref['table'])
                ->whereRaw(Legacy::keyMatch($ref['column']), [$code])
                ->count();

            if ($n > 0) {
                $breakdown[] = ['table' => $ref['table'], 'column' => $ref['column'], 'count' => $n];
                $total += $n;
            }
        }

        return ApiResponse::ok(['code' => $code, 'total' => $total, 'breakdown' => $breakdown]);
    }

    public function destroy(Request $request, string $code): JsonResponse
    {
        $code = Legacy::key($code);
        $used = 0;

        foreach (self::REFERENCING as $ref) {
            if (!$this->hasTable($ref['table']) || !in_array($ref['column'], $this->columnList($ref['table']), true)) {
                continue;
            }
            $used += (int) DB::table($ref['table'])
                ->whereRaw(Legacy::keyMatch($ref['column']), [$code])
                ->count();
        }

        if ($used > 0) {
            return ApiResponse::error(
                'Cannot delete "' . $code . '" — code is in use in ' . number_format($used) . ' record(s).',
                409
            );
        }

        return parent::destroy($request, $code);
    }

    /**
     * Rename a purity code, cascading into every referencing table inside one
     * transaction so a partial rename can never be left behind (§30).
     */
    public function rename(Request $request, string $code): JsonResponse
    {
        $data = $request->validate(['new_code' => ['required', 'string', 'max:10']]);

        $old = Legacy::key($code);
        $new = Legacy::key($data['new_code']);

        if ($old === $new) {
            return ApiResponse::error('The new code is the same as the current one.', 422);
        }

        if ($this->findRow($old) === null) {
            return ApiResponse::notFound('Purity Type "' . $old . '" not found.');
        }

        if ($this->findRow($new) !== null) {
            return ApiResponse::error('Purity Type "' . $new . '" already exists.', 409);
        }

        $touched = [];

        DB::transaction(function () use ($old, $new, &$touched): void {
            DB::table('itemsqtype')
                ->whereRaw(Legacy::keyMatch('code'), [$old])
                ->update(['code' => $new]);

            foreach (self::REFERENCING as $ref) {
                if (!$this->hasTable($ref['table']) || !in_array($ref['column'], $this->columnList($ref['table']), true)) {
                    continue;
                }

                $n = DB::table($ref['table'])
                    ->whereRaw(Legacy::keyMatch($ref['column']), [$old])
                    ->update([$ref['column'] => $new]);

                if ($n > 0) {
                    $touched[$ref['table'] . '.' . $ref['column']] = $n;
                }
            }
        });

        $this->audit->record(
            request: $request,
            module: 'Purity Type',
            action: 'update',
            table: 'itemsqtype',
            recordKey: $new,
            old: ['code' => $old],
            new: ['code' => $new, 'cascaded' => $touched],
            note: 'Code renamed; references updated',
            legacyUtype: 'E',
            legacyTtype: 'R',
        );

        return ApiResponse::ok(
            ['code' => $new, 'cascaded' => $touched],
            'Purity type renamed and ' . array_sum($touched) . ' reference(s) updated.'
        );
    }
}
