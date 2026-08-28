<?php

namespace App\Support;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Multi-company support: one MySQL database per company.
 *
 * The legacy {@see \App\Http\Middleware\ApplySelectedDatabase} accepted the database name
 * from a query string, a Referer header or a cookie. This class keeps the same runtime
 * switching but always validates the name against `information_schema` and a strict
 * character allow-list before it reaches a connection.
 */
final class CompanyDatabase
{
    /** Point the `mysql` connection at $database. A blank name leaves the primary in place. */
    public static function use(string $database): void
    {
        $database = trim($database);
        if ($database === '' || !self::exists($database)) {
            return;
        }

        $current = (string) Config::get('database.connections.mysql.database', '');
        if (strcasecmp($database, $current) === 0) {
            return;
        }

        Config::set('database.connections.mysql.database', $database);
        DB::purge('mysql');
        DB::reconnect('mysql');
    }

    public static function primary(): string
    {
        return trim((string) Config::get('database.connections.mysql_primary.database', ''));
    }

    public static function current(): string
    {
        try {
            return (string) DB::connection('mysql')->getDatabaseName();
        } catch (Throwable) {
            return self::primary();
        }
    }

    public static function exists(string $database): bool
    {
        if (preg_match('/^[A-Za-z0-9_]{1,64}$/', $database) !== 1) {
            return false;
        }

        try {
            return DB::connection('mysql_primary')
                ->table('information_schema.SCHEMATA')
                ->where('SCHEMA_NAME', $database)
                ->exists();
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Databases the current MySQL user can see that look like company databases —
     * i.e. they contain the `userm` table. System schemas are excluded.
     *
     * @return list<array{database: string, name: string, is_primary: bool}>
     */
    public static function available(): array
    {
        $system = ['information_schema', 'mysql', 'performance_schema', 'sys'];

        try {
            $names = DB::connection('mysql_primary')
                ->table('information_schema.TABLES')
                ->select('TABLE_SCHEMA')
                ->whereIn('TABLE_NAME', ['userm'])
                ->whereNotIn('TABLE_SCHEMA', $system)
                ->distinct()
                ->pluck('TABLE_SCHEMA')
                ->map(fn ($v) => (string) $v)
                ->all();
        } catch (Throwable) {
            return [];
        }

        sort($names);
        $primary = self::primary();

        $out = [];
        foreach ($names as $db) {
            $out[] = [
                'database' => $db,
                'name' => self::companyName($db) ?: $db,
                'is_primary' => strcasecmp($db, $primary) === 0,
            ];
        }

        return $out;
    }

    /** Shop name stored in that database's own `generals` settings table. */
    public static function companyName(string $database): string
    {
        if (!self::exists($database)) {
            return '';
        }

        try {
            $row = DB::connection('mysql_primary')
                ->selectOne(
                    'SELECT cvalue FROM `' . $database . '`.`generals` WHERE TRIM(code) IN (?, ?, ?) '
                    . 'ORDER BY FIELD(TRIM(code), ?, ?, ?) LIMIT 1',
                    ['SHOPNM', 'SHOPNAME', 'COMPANY', 'SHOPNM', 'SHOPNAME', 'COMPANY']
                );

            return trim((string) ($row->cvalue ?? ''));
        } catch (Throwable) {
            return '';
        }
    }
}
