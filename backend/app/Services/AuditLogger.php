<?php

namespace App\Services;

use App\Support\CompanyDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Writes the audit trail (§31, §89).
 *
 * Two destinations, deliberately:
 *
 *   `delpart`   — the legacy table. Written in exactly the format the existing reports
 *                 and the Update Log screen expect, so nothing downstream changes.
 *   `audit_log` — the structured table added by this migration, carrying old/new values.
 *
 * Auditing must never be able to fail a business operation: every write is wrapped, and
 * a failure is reported to the log rather than thrown. Callers therefore invoke this
 * *after* the business transaction has committed.
 */
class AuditLogger
{
    /** @var array<string, bool> */
    private static array $tableCache = [];

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    public function record(
        Request $request,
        string $module,
        string $action,
        ?string $table = null,
        ?string $recordKey = null,
        ?array $old = null,
        ?array $new = null,
        ?int $slno = null,
        ?string $documentNo = null,
        ?string $note = null,
        string $legacyUtype = 'E',
        string $legacyTtype = 'M',
    ): void {
        $this->writeStructured($request, $module, $action, $table, $recordKey, $old, $new, $slno, $documentNo, $note);
        $this->writeDelpart($request, $this->delpartSentence($module, $action, $recordKey ?? $documentNo, $note), $slno, $legacyUtype, $legacyTtype);
    }

    /** Only the fields that actually changed — keeps the audit rows small and readable. */
    public static function diff(?array $old, ?array $new): array
    {
        if ($old === null || $new === null) {
            return ['old' => $old, 'new' => $new];
        }

        $changedOld = [];
        $changedNew = [];
        foreach ($new as $k => $v) {
            $before = $old[$k] ?? null;
            if ((string) $before !== (string) $v) {
                $changedOld[$k] = $before;
                $changedNew[$k] = $v;
            }
        }

        return ['old' => $changedOld, 'new' => $changedNew];
    }

    private function writeStructured(
        Request $request,
        string $module,
        string $action,
        ?string $table,
        ?string $recordKey,
        ?array $old,
        ?array $new,
        ?int $slno,
        ?string $documentNo,
        ?string $note,
    ): void {
        if (!$this->hasTable('audit_log')) {
            return;
        }

        try {
            DB::table('audit_log')->insert([
                'module' => mb_substr($module, 0, 60),
                'action' => mb_substr($action, 0, 20),
                'table_name' => $table !== null ? mb_substr($table, 0, 64) : null,
                'record_key' => $recordKey !== null ? mb_substr($recordKey, 0, 64) : null,
                'slno' => $slno,
                'document_no' => $documentNo !== null ? mb_substr($documentNo, 0, 40) : null,
                'old_values' => $old !== null ? json_encode($old, JSON_UNESCAPED_UNICODE) : null,
                'new_values' => $new !== null ? json_encode($new, JSON_UNESCAPED_UNICODE) : null,
                'note' => $note,
                'user_code' => mb_substr((string) $request->session()->get('user_code', ''), 0, 32),
                'user_name' => mb_substr((string) $request->session()->get('user_name', ''), 0, 60),
                'company_db' => mb_substr(CompanyDatabase::current(), 0, 64),
                'control_level' => (int) $request->session()->get('gilevel', 1),
                'ip' => $request->ip(),
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Legacy `delpart` row, written with exactly the column filtering
     * {@see \App\Http\Controllers\Concerns\LogsDelpartAudit} uses.
     */
    private function writeDelpart(Request $request, string $part, ?int $slno, string $utype, string $ttype): void
    {
        if (!$this->hasTable('delpart') || trim($part) === '') {
            return;
        }

        $payload = [
            'tdate' => date('Y-m-d'),
            'part' => mb_substr($part, 0, 60),
            'control' => (int) $request->session()->get('gilevel', 1),
            'slno' => $slno,
            'utype' => strtoupper($utype),
            'ttype' => strtoupper($ttype),
            'updtdate' => date('Y-m-d'),
            'updttime' => date('H:i:s'),
            'uid' => trim((string) $request->session()->get('user_code', '')),
            'ic' => trim((string) $request->session()->get('user_code', '')),
        ];

        try {
            $columns = array_flip(array_map('strtolower', Schema::getColumnListing('delpart')));
            $filtered = array_filter(
                $payload,
                static fn ($v, $k) => $v !== null && isset($columns[strtolower((string) $k)]),
                ARRAY_FILTER_USE_BOTH
            );

            if ($filtered !== []) {
                DB::table('delpart')->insert($filtered);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function delpartSentence(string $module, string $action, ?string $key, ?string $note): string
    {
        // Wording matches the legacy logDelpart() sentences so the existing Update Log
        // report reads consistently across old and new entries.
        $verb = match (strtolower($action)) {
            'create' => 'Added',
            'update' => 'Updated',
            'delete' => 'Deleted',
            'cancel' => 'Cancelled',
            'approve' => 'Approved',
            'post' => 'Posted',
            default => ucfirst($action),
        };

        $subject = $key !== null && $key !== '' ? $module . '(' . $key . ')' : $module;

        return trim($subject . ' ' . $verb . ($note ? ' - ' . $note : ''));
    }

    private function hasTable(string $table): bool
    {
        $key = CompanyDatabase::current() . '.' . $table;

        if (!array_key_exists($key, self::$tableCache)) {
            try {
                self::$tableCache[$key] = Schema::hasTable($table);
            } catch (Throwable) {
                self::$tableCache[$key] = false;
            }
        }

        return self::$tableCache[$key];
    }
}
