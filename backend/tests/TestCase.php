<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

abstract class TestCase extends BaseTestCase
{
    /**
     * Refuse to run against anything that looks like a real company database.
     *
     * `RefreshDatabase` runs `migrate:fresh`, which drops every table. This application's
     * tests connect to whatever `.env` points at — there is no in-memory substitute for
     * a 125-table legacy MySQL schema — so a developer who runs the suite with production
     * credentials in `.env` would destroy the books.
     *
     * A database is accepted only when its name says it is disposable (`*_test`, `test_*`,
     * `*_testing`), or when TEST_DB_ALLOW is set deliberately for a sandbox.
     *
     * Read-only tests are unaffected: they call markTestSkipped() when the legacy tables
     * are missing and never reach this guard, which only fires for the destructive traits.
     */
    protected function setUpTraits(): array
    {
        $traits = parent::setUpTraits();

        $destructive = [
            \Illuminate\Foundation\Testing\RefreshDatabase::class,
            \Illuminate\Foundation\Testing\DatabaseMigrations::class,
            \Illuminate\Foundation\Testing\DatabaseTruncation::class,
        ];

        foreach ($destructive as $trait) {
            if (isset($traits[$trait])) {
                $this->assertDatabaseIsDisposable($trait);
                break;
            }
        }

        return $traits;
    }

    private function assertDatabaseIsDisposable(string $trait): void
    {
        if (filter_var(env('TEST_DB_ALLOW', false), FILTER_VALIDATE_BOOL)) {
            return;
        }

        try {
            $connection = DB::connection();
        } catch (Throwable) {
            return;   // no connection at all — nothing to protect
        }

        if ($connection->getDriverName() === 'sqlite') {
            return;   // in-memory or a throwaway file
        }

        $database = strtolower((string) $connection->getDatabaseName());

        $looksDisposable = str_ends_with($database, '_test')
            || str_ends_with($database, '_testing')
            || str_starts_with($database, 'test_')
            || $database === 'testing';

        if ($looksDisposable) {
            return;
        }

        throw new RuntimeException(sprintf(
            "Refusing to run %s against database \"%s\".\n\n"
            . "That trait drops every table. Point DB_DATABASE at a disposable copy whose name\n"
            . "ends in _test (or set TEST_DB_ALLOW=true if you are certain the database is\n"
            . "expendable). Read-only tests do not need this and will skip themselves when the\n"
            . "legacy schema is absent.",
            class_basename($trait),
            $database
        ));
    }
}
