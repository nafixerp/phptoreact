<?php

namespace App\Support;

use DateTimeInterface;

/**
 * Helpers for the legacy schema's conventions.
 *
 * The tables came from a SQL Anywhere database whose keys are fixed-width `CHAR`
 * columns padded with trailing spaces, whose flags are single characters, and whose
 * money/weight columns are `DECIMAL`. Getting any of these wrong changes results
 * silently, so the conversions live in one place.
 */
final class Legacy
{
    /** Normalise a legacy key for comparison: trimmed and upper-cased. */
    public static function key(mixed $value): string
    {
        return strtoupper(trim((string) $value));
    }

    /** Trim a legacy `CHAR` value for display. */
    public static function text(mixed $value): string
    {
        return trim((string) $value);
    }

    /**
     * Single-character legacy flag → bool. `Y`/`1`/`T` are true; everything else false.
     * Blank and NULL are false, matching the controllers' `=== 'Y'` checks.
     */
    public static function flag(mixed $value): bool
    {
        return in_array(strtoupper(trim((string) $value)), ['Y', '1', 'T'], true);
    }

    /** bool → the `Y`/`N` the legacy columns store. */
    public static function yn(mixed $value): string
    {
        return self::truthy($value) ? 'Y' : 'N';
    }

    public static function truthy(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'y', 'yes', 'on', 't'], true);
    }

    /**
     * Parse a decimal for arithmetic.
     *
     * Money and weights are read as strings from MySQL. PHP floats are used only for
     * display; every figure that is stored or compared goes through {@see round()} at
     * the column's own scale so the result matches what MySQL will keep (§66).
     */
    public static function decimal(mixed $value, int $scale = 2): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }

        $clean = is_string($value) ? str_replace([',', ' '], '', $value) : $value;

        return round((float) $clean, $scale);
    }

    /** Money: 2 decimal places. */
    public static function money(mixed $value): float
    {
        return self::decimal($value, 2);
    }

    /** Weight: 3 decimal places, matching `DECIMAL(10,3)`. */
    public static function weight(mixed $value): float
    {
        return self::decimal($value, 3);
    }

    /**
     * Normalise any incoming date to `Y-m-d`.
     *
     * The UI sends ISO dates; the legacy screens send `d/m/Y`. `d/m/Y` is tried first
     * because `strtotime()` would read `03/04/2026` as March 4th (§65 — never let a
     * transaction date shift).
     */
    public static function date(mixed $value, ?string $default = null): ?string
    {
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $text = trim((string) $value);
        if ($text === '') {
            return $default;
        }

        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'd/m/y', 'Y/m/d'] as $format) {
            $d = \DateTime::createFromFormat('!' . $format, $text);
            if ($d !== false && $d->format($format) === $text) {
                return $d->format('Y-m-d');
            }
        }

        $ts = strtotime($text);

        return $ts === false ? $default : date('Y-m-d', $ts);
    }

    /**
     * SQL fragment comparing a legacy key column, tolerant of padding and case.
     * Mirrors the `whereRaw('UPPER(TRIM(col)) = ?')` used throughout the controllers.
     */
    public static function keyMatch(string $column): string
    {
        return "UPPER(TRIM(COALESCE({$column}, ''))) = ?";
    }

    /**
     * Party type codes on `clients.ctype`, with the permission each maps to.
     * Source: App\Enums\Permission::matchPermissionForRequest().
     *
     * @return array<string, array{label: string, plural: string, permission: string}>
     */
    public static function partyTypes(): array
    {
        return [
            'C' => ['label' => 'Customer',  'plural' => 'Customers',  'permission' => 'MDI_CUSTOMER'],
            'S' => ['label' => 'Supplier',  'plural' => 'Suppliers',  'permission' => 'MDI_SUPPLIER_MASTER'],
            'G' => ['label' => 'Goldsmith', 'plural' => 'Goldsmiths', 'permission' => 'MDI_GOLDSMITH_MASTER'],
            'R' => ['label' => 'Refiner',   'plural' => 'Refiners',   'permission' => 'MDI_REFINER_MASTER'],
            'J' => ['label' => 'Jewellery', 'plural' => 'Jewellery',  'permission' => 'MDI_JEWELLERY_MASTER'],
            'D' => ['label' => 'Depositor', 'plural' => 'Depositors', 'permission' => 'MDI_DEPOSITOR_MASTER'],
            'F' => ['label' => 'Staff',     'plural' => 'Staff',      'permission' => 'MDI_STAFF_MASTER'],
        ];
    }

    /**
     * `accountm.actype1` classes.
     *
     * @return array<string, string>
     */
    public static function accountClasses(): array
    {
        return ['R' => 'Revenue', 'E' => 'Expense', 'A' => 'Asset', 'L' => 'Liability'];
    }
}
